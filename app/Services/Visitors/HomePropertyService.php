<?php

namespace App\Services\Visitors;

use App\Models\Property;

class HomePropertyService
{
    /**
     * Get properties for a given country
     */
    public function getPropertiesByCountry(string $countryCode)
    {
        // Get the total count of matching properties
        $totalCount = Property::where('country_code', $countryCode)
            ->count();

        // Decide limit based on total count
        $limit = $totalCount >= 6 ? 6 : 3;

        // Return the limited properties
        return Property::with('country')
            ->where('country_code', $countryCode)
            ->limit($limit)
            ->get();
    }

    public function getPropertiesByBranch(string $branchCity)
    {
        // Get the total count of matching properties
        $totalCount = Property::where('city', $branchCity)
            ->count();

        // Decide limit based on total count
        $limit = $totalCount >= 6 ? 6 : 3;

        // Return the limited properties
        return Property::with('country')
            ->where('city', $branchCity)
            ->limit($limit)
            ->get();
    }
}
