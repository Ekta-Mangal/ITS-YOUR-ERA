<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\LandlordStatus;
use App\Enums\PropertyStatus;
use App\Enums\TenantStatus;
use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Landlord;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\VisitRequest;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class AdminDashController extends Controller
{
    public function show(Request $request)
    {
        try {
            $today = Carbon::today();
            $soon = Carbon::today()->addDays(30);

            // Tenants
            $totalTenants = Tenant::count();
            $activeTenants = Tenant::where('status', TenantStatus::Active->value)->count();
            // $inactiveTenants = Tenant::where('status', TenantStatus::Inactive->value)->count();

            // Landlords (Assuming same status enum as Tenant)
            $totalLandlords = Landlord::count();
            $activeLandlords = Landlord::where('status', LandlordStatus::Active->value)->count();
            // $inactiveLandlords = Landlord::where('status', LandlordStatus::Inactive->value)->count();

            // Properties
            $totalProperties = Property::count();
            $rentedProperties = Property::where('status', PropertyStatus::Rented->value)->count();
            // $availableProperties = Property::where('status', PropertyStatus::Available->value)->count();

            // Expiring soon
            $attachmentsExpiring = Attachment::whereNotNull('expiration_date')
                ->whereBetween('expiration_date', [$today, $soon])
                ->orderBy('expiration_date')
                ->limit(10)
                ->get();

            $leasesExpiring = Lease::with(['Tenant', 'Property'])
                ->whereNotNull('lease_end')
                ->whereBetween('lease_end', [$today, $soon])
                ->orderBy('lease_end')
                ->limit(10)
                ->get();

            // Visitors (visit requests)
            $visitors = VisitRequest::with('property')
                ->where('status', 'Approved') // Could make this an enum too!
                ->orderBy('preferred_date')
                ->orderBy('preferred_time')
                ->limit(15)
                ->get();

            return view('dashboard', [
                'totalTenants' => $totalTenants,
                'activeTenants' => $activeTenants,
                // 'inactiveTenants' => $inactiveTenants,
                'totalLandlords' => $totalLandlords,
                'activeLandlords' => $activeLandlords,
                // 'inactiveLandlords' => $inactiveLandlords,
                'totalProperties' => $totalProperties,
                'rentedProperties' => $rentedProperties,
                // 'availableProperties' => $availableProperties,
                'attachmentsExpiring' => $attachmentsExpiring,
                'leasesExpiring' => $leasesExpiring,
                'expiringWindowDays' => 30,
                'visitors' => $visitors,
            ]);
        } catch (Exception $e) {
            dd($e->getMessage());

            return back()->with('error', 'Something Went Wrong');
        }
    }
}
