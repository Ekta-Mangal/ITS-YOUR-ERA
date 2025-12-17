<?php

namespace App\Http\Controllers\Visitors;

use App\Http\Controllers\Controller;
use App\Http\Requests\Visitors\SearchRequest;
use App\Models\Property;
use App\Services\CountryService;
use App\Services\Visitors\SearchService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SearchController extends Controller
{
    protected $searchService;

    protected $countryService;

    public function __construct(SearchService $searchService, CountryService $countryService)
    {
        $this->searchService = $searchService;
        $this->countryService = $countryService;
    }

    /**
     * @param  \App\Http\Requests\SearchRequest  $request
     */
    public function show(SearchRequest $request)
    {
        try {
            $search = $request->input('search');
            $radiusKm = (float) ($request->input('radius_km') ?? 10);

            if (is_string($search)) {
                $decoded = json_decode($search, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $search = $decoded;
                }
            }
            $properties = $this->searchService->searchProperties($search, $radiusKm);

            // dd($search, $properties);
            // Check if AJAX request
            if ($request->ajax()) {
                foreach ($properties as $property) {
                    $images = [];
                    if (! empty($property->image_url) && File::exists(public_path($property->image_url))) {
                        $images = File::files(public_path($property->image_url));
                    }

                    if (count($images) > 0) {
                        $property->image_url = asset($property->image_url . '/' . $images[0]->getFilename());
                    } else {
                        $property->image_url = asset('images/no-image.png');
                    }
                }

                return response()->json([
                    'properties' => $properties,
                ]);
            }

            // Show supported countries in search filters
            $countries = [
                'GB' => 'United Kingdom',
                'IN' => 'India',
            ];

            return view('visitors.search', compact('properties', 'search', 'countries'));
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }

    public function details(Request $request)
    {
        try {
            $propertyid = $request->input('id');
            $propertydetails = Property::findOrFail($propertyid);

            return view('visitors.propertydetails', compact('propertydetails'));
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }
}
