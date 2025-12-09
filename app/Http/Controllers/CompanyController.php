<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::query()
            ->withCount(['branches', 'deliveries', 'packages'])
            ->paginate(10);

        return Inertia::render('Companies/Index', [
            'companies' => $companies
        ]);
    }

    public function create()
    {
        return Inertia::render('Companies/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'tax_id' => 'required|string|unique:companies,tax_id',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $company = Company::create($validated);

        return redirect()->route('companies.show', $company)
            ->with('success', 'Company created successfully.');
    }

    public function show(Company $company)
    {
        $company->load(['branches', 'deliveries'])
            ->loadCount([
                'packages',
                'packages as pending_packages_count' => fn($q) => $q->where('status', 'pending'),
                'packages as in_transit_packages_count' => fn($q) => $q->where('status', 'in_transit'),
                'packages as delivered_packages_count' => fn($q) => $q->where('status', 'delivered'),
            ]);

        return Inertia::render('Companies/Show', [
            'company' => $company,
            'statistics' => [
                'total_branches' => $company->branches_count,
                'active_branches' => $company->getActiveBranchesCount(),
                'total_deliveries' => $company->deliveries_count,
                'active_deliveries' => $company->getActiveDeliveriesCount(),
                'total_packages' => $company->packages_count,
                'pending_packages' => $company->pending_packages_count,
                'in_transit_packages' => $company->in_transit_packages_count,
                'delivered_packages' => $company->delivered_packages_count,
            ]
        ]);
    }

    public function edit(Company $company)
    {
        return Inertia::render('Companies/Edit', [
            'company' => $company
        ]);
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email,' . $company->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'tax_id' => 'required|string|unique:companies,tax_id,' . $company->id,
            'logo' => 'nullable|image|max:2048',
            'active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $company->update($validated);

        return redirect()->route('companies.show', $company)
            ->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully.');
    }

    public function dashboard(Company $company)
    {
        $company->load(['branches', 'deliveries'])
            ->loadCount([
                'packages',
                'packages as pending_packages_count' => fn($q) => $q->where('status', 'pending'),
                'packages as in_transit_packages_count' => fn($q) => $q->where('status', 'in_transit'),
                'packages as delivered_packages_count' => fn($q) => $q->where('status', 'delivered'),
            ]);

        $activeDeliveries = $company->deliveries()
            ->with(['packages' => fn($q) => $q->where('status', 'in_transit')])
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

        return Inertia::render('Companies/Dashboard', [
            'company' => $company,
            'statistics' => [
                'total_branches' => $company->branches_count,
                'active_branches' => $company->getActiveBranchesCount(),
                'total_deliveries' => $company->deliveries_count,
                'active_deliveries' => $company->getActiveDeliveriesCount(),
                'total_packages' => $company->packages_count,
                'pending_packages' => $company->pending_packages_count,
                'in_transit_packages' => $company->in_transit_packages_count,
                'delivered_packages' => $company->delivered_packages_count,
            ],
            'active_deliveries' => $activeDeliveries,
        ]);
    }
}
