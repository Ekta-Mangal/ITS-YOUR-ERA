<?php

namespace App\Services\Visitors;

use App\Enums\PropertyType;
use App\Models\Property;
use App\Services\CountryService;

class SearchService
{
    protected CountryService $countryService;

    public function __construct(CountryService $countryService)
    {
        $this->countryService = $countryService;
    }

    public function searchProperties($search, float $radius = 5)
    {
        $query = Property::with('country');

        // --- CASE: EMPTY OR STRING 'all' ---
        if (
            empty($search) || (is_string($search) && strtolower($search) === 'all')
            || (is_array($search) && count($search) === 1 && strtolower($search[0]['value'] ?? '') === 'all')
        ) {
            return $query->get();
        }

        // --- CASE A: ARRAY SEARCH ---
        if (is_array($search)) {
            $types = [];
            $countries = [];
            $city = [];
            $maxPrice = null;
            $minPrice = null;
            $minBedrooms = null;
            $maxBedrooms = null;
            $freeText = null;

            // Get country mapping from service
            $countryMap = $this->countryService->getCountriesForSelect();
            $countryMap = array_flip(array_map('strtolower', $countryMap));

            foreach ($search as $item) {
                if (! is_array($item) || ! isset($item['type'], $item['value'])) {
                    continue;
                }

                $type = strtolower($item['type']);
                $value = $item['value'];

                // --- SKIP 'all' BUTTONS ONLY FOR TYPE/COUNTRY/CITY ---
                if ($type === 'button' && strtolower($value) === 'all') {
                    continue;
                }

                if ($type === 'button') {
                    $matchedEnum = false;
                    foreach (PropertyType::cases() as $case) {
                        if (strtolower($value) === strtolower($case->name) || strtolower($value) === strtolower($case->toString())) {
                            $types[] = $case->value;
                            $matchedEnum = true;
                            break;
                        }
                    }

                    if (! $matchedEnum) {
                        $code = $countryMap[strtolower($value)] ?? null;
                        if ($code) {
                            $countries[] = $code;
                        } else {
                            $city[] = $value;
                        }
                    }
                }

                if ($type === 'maxprice') {
                    $maxPrice = (float) $value;
                }
                if ($type === 'minprice') {
                    $minPrice = (float) $value;
                }
                if ($type === 'minbedrooms') {
                    $minBedrooms = (int) $value;
                }
                if ($type === 'maxbedrooms') {
                    $maxBedrooms = (int) $value;
                }
                if ($type === 'stringsearch') {
                    $freeText = $value;
                }
            }

            // --- APPLY FILTERS SEQUENTIALLY ---
            $query->ofTypes($types ?? null)
                ->inCities($city ?? null)
                ->inCountries($countries ?? null)
                ->minRent($minPrice)
                ->maxRent($maxPrice)
                ->minBedrooms($minBedrooms)
                ->maxBedrooms($maxBedrooms)
                ->freeText($freeText);

            return $query->get();
        }

        // --- CASE B: STRING SEARCH ---
        $propertyTypeValue = null;
        foreach (PropertyType::cases() as $case) {
            if (strtolower($search) === strtolower($case->name) || strtolower($search) === strtolower($case->toString())) {
                $propertyTypeValue = $case->value;
                break;
            }
        }

        // Handle country code/name mapping for string search (before geocoding)
        $countryMap = $this->countryService->getCountriesForSelect();
        $searchString = is_string($search) ? trim($search) : '';
        $searchTerm = $searchString;

        $searchCountryCode = null;
        if ($searchString !== '') {
            $upper = strtoupper($searchString);
            if (isset($countryMap[$upper])) {
                $searchCountryCode = $upper;
                $searchTerm = $countryMap[$upper];
            } else {
                $countryNameToCode = [];
                foreach ($countryMap as $code => $name) {
                    $countryNameToCode[strtolower($name)] = $code;
                }
                $searchCountryCode = $countryNameToCode[strtolower($searchString)] ?? null;
            }
        }

        $isExactCountryQuery = $searchCountryCode
            && (
                strtoupper($searchString) === $searchCountryCode
                || strcasecmp($searchString, $countryMap[$searchCountryCode] ?? '') === 0
            );

        if ($isExactCountryQuery) {
            return $query->where('country_code', $searchCountryCode)->get();
        }

        // Geocode only for likely full addresses to limit API usage
        $coords = null;
        if (! $isExactCountryQuery && is_string($search)) {
            $trimmed = trim($search);
            $isLikelyPostcodeOrCity = (bool) preg_match('/^[\p{L}0-9\s-]{2,10}$/u', $trimmed);
            $looksLikeFullAddress = !$isLikelyPostcodeOrCity && str_contains($trimmed, ' ');

            if ($looksLikeFullAddress) {
                $geocoder = app(\App\Services\Geocoding\GeocodingService::class);

                // Prefer UK postcode extraction when present inside the string
                if (preg_match('/([A-Z]{1,2}[0-9][0-9A-Z]?)\s?([0-9][A-Z]{2})/i', $trimmed, $m)) {
                    $postcode = strtoupper($m[1] . ' ' . $m[2]);
                    $coords = $geocoder->geocode($postcode);
                }

                // Fallback to full-address geocoding if postcode flow failed
                if (!$coords) {
                    $coords = $geocoder->geocode($trimmed);
                }
            }
        }

        if ($coords) {
            $lat = (float) ($coords['latitude'] ?? null);
            $lng = (float) ($coords['longitude'] ?? null);

            // Use 5 miles radius when searching by geocoded address
            $query->nearby($lat, $lng, 5, 'miles');

            // IMPORTANT: When we geocode, we should not also apply the free-text filters
            // because the full-address string won't match city/postcode and would zero out results.
            return $query->get();
        }

        $query->where(function ($q) use ($search, $searchTerm, $propertyTypeValue) {
            $q->where('city', 'LIKE', "%$search%")
                ->orWhere('postcode', 'LIKE', "%$search%")
                ->orWhere('country_code', 'LIKE', "%$search%")
                ->orWhere('rent', 'LIKE', "%$search%")
                ->orWhere('bedrooms', 'LIKE', "%$search%");

            if ($propertyTypeValue !== null) {
                $q->orWhere('property_type', $propertyTypeValue);
            }
        });

        return $query->get();
    }

    /* private function tryGeocodeUkPostcode(?string $postcode): ?array
    {
        if (empty($postcode)) {
            return null;
        }
        $normalized = preg_replace('/\s+/', '', trim($postcode));
        // Basic UK postcode shape check to avoid unnecessary HTTP calls
        if (! preg_match('/^[A-Z]{1,2}[0-9][0-9A-Z]?\s?[0-9][A-Z]{2}$/i', $postcode)) {
            return null;
        }
        try {
            $client = \Illuminate\Support\Facades\Http::timeout(8);
            $res = $client->get("https://api.postcodes.io/postcodes/{$normalized}");
            if ($res->successful()) {
                $result = $res->json('result');
                if (is_array($result) && isset($result['latitude'], $result['longitude'])) {
                    return [
                        'latitude' => (float) $result['latitude'],
                        'longitude' => (float) $result['longitude'],
                    ];
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return null;
    } */
}
