<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Package;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BranchController extends Controller
{
    public function index(Company $company)
    {
        $branches = $company->branches()
            ->withCount(['packages'])
            ->paginate(10);

        return Inertia::render('Branches/Index', [
            'company' => $company,
            'branches' => $branches
        ]);
    }

    public function create(Company $company)
    {
        return Inertia::render('Branches/Create', [
            'company' => $company
        ]);
    }

    public function store(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:branches,email',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'manager_name' => 'required|string|max:255',
            'manager_phone' => 'required|string|max:20',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
        ]);

        $branch = $company->branches()->create($validated);

        return redirect()->route('companies.branches.show', [$company, $branch])
            ->with('success', 'Branch created successfully.');
    }

    public function show(Company $company, Branch $branch)
    {
        $branch->load(['packages'])
            ->loadCount([
                'packages as pending_packages_count' => fn($q) => $q->where('status', 'pending'),
                'packages as in_transit_packages_count' => fn($q) => $q->where('status', 'in_transit'),
                'packages as delivered_packages_count' => fn($q) => $q->where('status', 'delivered'),
                'packages as failed_packages_count' => fn($q) => $q->where('status', 'failed'),
                'packages as returned_packages_count' => fn($q) => $q->where('status', 'returned'),
            ]);

        $nearbyDeliveries = $company->deliveries()
            ->available()
            ->nearby($branch->latitude, $branch->longitude, 10)
            ->get()
            ->map(function ($delivery) use ($branch) {
                return [
                    'id' => $delivery->id,
                    'name' => $delivery->name,
                    'distance' => $delivery->getDistanceTo($branch->latitude, $branch->longitude),
                    'current_location' => [
                        'lat' => $delivery->current_latitude,
                        'lng' => $delivery->current_longitude,
                        'updated_at' => $delivery->last_location_update,
                    ],
                ];
            });

        return Inertia::render('Branches/Show', [
            'company' => $company,
            'branch' => $branch,
            'statistics' => [
                'total_packages' => $branch->packages_count,
                'pending_packages' => $branch->pending_packages_count,
                'in_transit_packages' => $branch->in_transit_packages_count,
                'delivered_packages' => $branch->delivered_packages_count,
                'failed_packages' => $branch->failed_packages_count,
                'returned_packages' => $branch->returned_packages_count,
            ],
            'nearby_deliveries' => $nearbyDeliveries,
        ]);
    }

    public function edit(Company $company, Branch $branch)
    {
        return Inertia::render('Branches/Edit', [
            'company' => $company,
            'branch' => $branch
        ]);
    }

    public function update(Request $request, Company $company, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:branches,email,' . $branch->id,
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'manager_name' => 'required|string|max:255',
            'manager_phone' => 'required|string|max:20',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'active' => 'boolean',
        ]);

        $branch->update($validated);

        return redirect()->route('companies.branches.show', [$company, $branch])
            ->with('success', 'Branch updated successfully.');
    }

    public function destroy(Company $company, Branch $branch)
    {
        $branch->delete();

        return redirect()->route('companies.branches.index', $company)
            ->with('success', 'Branch deleted successfully.');
    }

    public function packages(Company $company, Branch $branch)
    {
        $packages = $branch->packages()
            ->with(['delivery'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Branches/Packages', [
            'company' => $company,
            'branch' => $branch,
            'packages' => $packages
        ]);
    }

    public function assignDelivery(Request $request, Company $company, Branch $branch, Package $package)
    {
        $validated = $request->validate([
            'delivery_id' => 'required|exists:deliveries,id'
        ]);

        $delivery = $company->deliveries()->findOrFail($validated['delivery_id']);

        if (!$delivery->isAvailable()) {
            return back()->with('error', 'Selected delivery is not available.');
        }

        $package->assignDelivery($delivery);

        return back()->with('success', 'Delivery assigned successfully.');
    }

    public function dashboard(Company $company, Branch $branch)
    {
        $branch->load(['packages'])
            ->loadCount([
                'packages as pending_packages_count' => fn($q) => $q->where('status', 'pending'),
                'packages as in_transit_packages_count' => fn($q) => $q->where('status', 'in_transit'),
                'packages as delivered_packages_count' => fn($q) => $q->where('status', 'delivered'),
            ]);

        $activeDeliveries = $company->deliveries()
            ->with(['packages' => fn($q) => $q->where('status', 'in_transit')->where('branch_id', $branch->id)])
            ->where('status', 'busy')
            ->get()
            ->map(function ($delivery) {
                return [
                    'id' => $delivery->id,
                    'name' => $delivery->name,
                    'current_location' => [
                        'lat' => $delivery->current_latitude,
                        'lng' => $delivery->current_longitude,
                        'updated_at' => $delivery->last_location_update,
                    ],
                    'active_packages' => $delivery->packages->map(fn($package) => [
                        'id' => $package->id,
                        'tracking_number' => $package->tracking_number,
                        'recipient_name' => $package->recipient_name,
                        'delivery_address' => $package->delivery_address,
                        'estimated_delivery' => $package->getEstimatedDeliveryTime(),
                    ]),
                ];
            });

        return Inertia::render('Branches/Dashboard', [
            'company' => $company,
            'branch' => $branch,
            'statistics' => [
                'total_packages' => $branch->packages_count,
                'pending_packages' => $branch->pending_packages_count,
                'in_transit_packages' => $branch->in_transit_packages_count,
                'delivered_packages' => $branch->delivered_packages_count,
            ],
            'active_deliveries' => $activeDeliveries,
        ]);
    }
}
