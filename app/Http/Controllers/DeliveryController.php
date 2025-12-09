<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Delivery;
use App\Models\Package;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DeliveryController extends Controller
{
    public function index(Company $company)
    {
        $deliveries = $company->deliveries()
            ->withCount(['packages'])
            ->paginate(10);

        return Inertia::render('Deliveries/Index', [
            'company' => $company,
            'deliveries' => $deliveries
        ]);
    }

    public function create(Company $company)
    {
        return Inertia::render('Deliveries/Create', [
            'company' => $company
        ]);
    }

    public function store(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:deliveries,email',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'vehicle_type' => 'required|string|in:bike,motorcycle,car,van',
            'vehicle_plate' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
            'license_expiry' => 'required|date|after:today',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('deliveries', 'public');
        }

        $delivery = $company->deliveries()->create($validated);

        return redirect()->route('companies.deliveries.show', [$company, $delivery])
            ->with('success', 'Delivery created successfully.');
    }

    public function show(Company $company, Delivery $delivery)
    {
        $delivery->load(['packages'])
            ->loadCount([
                'packages as active_packages_count' => fn($q) => $q->whereIn('status', ['assigned', 'in_transit']),
                'packages as delivered_packages_count' => fn($q) => $q->where('status', 'delivered'),
                'packages as failed_packages_count' => fn($q) => $q->where('status', 'failed'),
            ]);

        $recentLocations = $delivery->locations()
            ->with('package')
            ->latest('recorded_at')
            ->take(50)
            ->get()
            ->map(function ($location) {
                return [
                    'id' => $location->id,
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'recorded_at' => $location->recorded_at,
                    'package' => $location->package ? [
                        'id' => $location->package->id,
                        'tracking_number' => $location->package->tracking_number,
                    ] : null,
                ];
            });

        return Inertia::render('Deliveries/Show', [
            'company' => $company,
            'delivery' => $delivery,
            'statistics' => [
                'active_packages' => $delivery->active_packages_count,
                'delivered_packages' => $delivery->delivered_packages_count,
                'failed_packages' => $delivery->failed_packages_count,
            ],
            'recent_locations' => $recentLocations,
        ]);
    }

    public function edit(Company $company, Delivery $delivery)
    {
        return Inertia::render('Deliveries/Edit', [
            'company' => $company,
            'delivery' => $delivery
        ]);
    }

    public function update(Request $request, Company $company, Delivery $delivery)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:deliveries,email,' . $delivery->id,
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'vehicle_type' => 'required|string|in:bike,motorcycle,car,van',
            'vehicle_plate' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
            'license_expiry' => 'required|date|after:today',
            'active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('deliveries', 'public');
        }

        $delivery->update($validated);

        return redirect()->route('companies.deliveries.show', [$company, $delivery])
            ->with('success', 'Delivery updated successfully.');
    }

    public function destroy(Company $company, Delivery $delivery)
    {
        $delivery->delete();

        return redirect()->route('companies.deliveries.index', $company)
            ->with('success', 'Delivery deleted successfully.');
    }

    public function updateLocation(Request $request, Company $company, Delivery $delivery)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'package_id' => 'nullable|exists:packages,id',
            'metadata' => 'nullable|array',
        ]);

        $delivery->updateLocation(
            $validated['latitude'],
            $validated['longitude'],
            $validated['metadata'] ?? []
        );

        return response()->json(['message' => 'Location updated successfully']);
    }

    public function packages(Company $company, Delivery $delivery)
    {
        $packages = $delivery->packages()
            ->with(['branch'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Deliveries/Packages', [
            'company' => $company,
            'delivery' => $delivery,
            'packages' => $packages
        ]);
    }

    public function markPackageAsDelivered(Request $request, Company $company, Delivery $delivery, Package $package)
    {
        $validated = $request->validate([
            'photo' => 'required|image|max:2048',
            'signature' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('deliveries/proof', 'public');
        }

        $package->markAsDelivered(
            $validated['photo'],
            $validated['signature'],
            $validated['notes']
        );

        return back()->with('success', 'Package marked as delivered successfully.');
    }

    public function markPackageAsFailed(Request $request, Company $company, Delivery $delivery, Package $package)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        $package->markAsFailed($validated['reason']);

        return back()->with('success', 'Package marked as failed successfully.');
    }

    public function dashboard(Company $company, Delivery $delivery)
    {
        $delivery->load(['packages' => function ($query) {
            $query->whereIn('status', ['assigned', 'in_transit'])
                ->with('branch');
        }]);

        $recentLocations = $delivery->locations()
            ->with('package')
            ->latest('recorded_at')
            ->take(50)
            ->get()
            ->map(function ($location) {
                return [
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'recorded_at' => $location->recorded_at,
                    'package' => $location->package ? [
                        'tracking_number' => $location->package->tracking_number,
                    ] : null,
                ];
            });

        return Inertia::render('Deliveries/Dashboard', [
            'company' => $company,
            'delivery' => $delivery,
            'active_packages' => $delivery->packages->map(fn($package) => [
                'id' => $package->id,
                'tracking_number' => $package->tracking_number,
                'recipient_name' => $package->recipient_name,
                'delivery_address' => $package->delivery_address,
                'branch' => [
                    'name' => $package->branch->name,
                    'address' => $package->branch->address,
                ],
                'estimated_delivery' => $package->getEstimatedDeliveryTime(),
            ]),
            'route' => $recentLocations,
        ]);
    }
}
