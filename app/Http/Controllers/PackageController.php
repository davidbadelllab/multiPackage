<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PackageController extends Controller
{
    public function index(Company $company, Branch $branch)
    {
        $packages = $branch->packages()
            ->with(['delivery'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Packages/Index', [
            'company' => $company,
            'branch' => $branch,
            'packages' => $packages
        ]);
    }

    public function create(Company $company, Branch $branch)
    {
        return Inertia::render('Packages/Create', [
            'company' => $company,
            'branch' => $branch
        ]);
    }

    public function store(Request $request, Company $company, Branch $branch)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_email' => 'nullable|email',
            'delivery_address' => 'required|string',
            'delivery_latitude' => 'required|numeric|between:-90,90',
            'delivery_longitude' => 'required|numeric|between:-180,180',
            'delivery_instructions' => 'nullable|string',
            'weight' => 'required|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'is_fragile' => 'boolean',
        ]);

        // Generate unique tracking number
        $validated['tracking_number'] = strtoupper(Str::random(12));
        $validated['company_id'] = $company->id;

        $package = $branch->packages()->create($validated);

        return redirect()->route('companies.branches.packages.show', [$company, $branch, $package])
            ->with('success', 'Package created successfully.');
    }

    public function show(Company $company, Branch $branch, Package $package)
    {
        $package->load(['delivery', 'locations' => function ($query) {
            $query->latest('recorded_at')->with('package');
        }]);

        $locationHistory = $package->locations->map(function ($location) {
            return [
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'recorded_at' => $location->recorded_at,
                'address' => $location->address,
            ];
        });

        $nearbyDeliveries = null;
        if ($package->status === 'pending') {
            $nearbyDeliveries = $company->deliveries()
                ->available()
                ->nearby($package->delivery_latitude, $package->delivery_longitude, 10)
                ->get()
                ->map(function ($delivery) use ($package) {
                    return [
                        'id' => $delivery->id,
                        'name' => $delivery->name,
                        'distance' => $delivery->getDistanceTo(
                            $package->delivery_latitude,
                            $package->delivery_longitude
                        ),
                        'current_location' => [
                            'lat' => $delivery->current_latitude,
                            'lng' => $delivery->current_longitude,
                            'updated_at' => $delivery->last_location_update,
                        ],
                    ];
                });
        }

        return Inertia::render('Packages/Show', [
            'company' => $company,
            'branch' => $branch,
            'package' => $package,
            'location_history' => $locationHistory,
            'nearby_deliveries' => $nearbyDeliveries,
            'estimated_delivery' => $package->getEstimatedDeliveryTime(),
        ]);
    }

    public function edit(Company $company, Branch $branch, Package $package)
    {
        if (!in_array($package->status, ['pending', 'assigned'])) {
            return back()->with('error', 'Package cannot be edited in its current status.');
        }

        return Inertia::render('Packages/Edit', [
            'company' => $company,
            'branch' => $branch,
            'package' => $package
        ]);
    }

    public function update(Request $request, Company $company, Branch $branch, Package $package)
    {
        if (!in_array($package->status, ['pending', 'assigned'])) {
            return back()->with('error', 'Package cannot be updated in its current status.');
        }

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_email' => 'nullable|email',
            'delivery_address' => 'required|string',
            'delivery_latitude' => 'required|numeric|between:-90,90',
            'delivery_longitude' => 'required|numeric|between:-180,180',
            'delivery_instructions' => 'nullable|string',
            'weight' => 'required|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'is_fragile' => 'boolean',
        ]);

        $package->update($validated);

        return redirect()->route('companies.branches.packages.show', [$company, $branch, $package])
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Company $company, Branch $branch, Package $package)
    {
        if (!in_array($package->status, ['pending', 'failed', 'returned'])) {
            return back()->with('error', 'Package cannot be deleted in its current status.');
        }

        $package->delete();

        return redirect()->route('companies.branches.packages.index', [$company, $branch])
            ->with('success', 'Package deleted successfully.');
    }

    public function track(Request $request)
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|exists:packages,tracking_number'
        ]);

        $package = Package::where('tracking_number', $validated['tracking_number'])
            ->with(['company', 'branch', 'delivery', 'locations' => function ($query) {
                $query->latest('recorded_at');
            }])
            ->firstOrFail();

        $locationHistory = $package->locations->map(function ($location) {
            return [
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'recorded_at' => $location->recorded_at,
                'address' => $location->address,
            ];
        });

        return Inertia::render('Packages/Track', [
            'package' => $package,
            'location_history' => $locationHistory,
            'estimated_delivery' => $package->getEstimatedDeliveryTime(),
        ]);
    }

    public function markAsReturned(Request $request, Company $company, Branch $branch, Package $package)
    {
        if (!in_array($package->status, ['failed'])) {
            return back()->with('error', 'Package cannot be returned in its current status.');
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        $package->markAsReturned($validated['reason']);

        return back()->with('success', 'Package marked as returned successfully.');
    }
}
