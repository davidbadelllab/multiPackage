<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Delivery;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Remove the call to RolesAndPermissionsSeeder since it's already being run
        // by the DatabaseSeeder or directly by the artisan command
        
        // Create super admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super-admin');

        // Create demo companies with admins
        $companies = [];
        for ($i = 1; $i <= 3; $i++) {
            // Create company admin
            $companyAdmin = User::firstOrCreate(
                ['email' => "company{$i}@example.com"],
                [
                    'name' => "Company {$i} Admin",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $companyAdmin->assignRole('company-admin');

            // Create company
            $company = Company::firstOrCreate(
                ['email' => "info@company{$i}.example.com"],
                [
                    'name' => "Demo Company {$i}",
                    'phone' => "+1555000{$i}000",
                    'address' => "123 Company {$i} St, Demo City",
                    'tax_id' => "TAX{$i}00000000",
                    'active' => true,
                ]
            );
            $companies[] = $company;

            // Create branches for each company
            for ($j = 1; $j <= 2; $j++) {
                // Create branch manager
                $branchManager = User::firstOrCreate(
                    ['email' => "branch{$j}@company{$i}.example.com"],
                    [
                        'name' => "Branch {$j} Manager (Company {$i})",
                        'password' => Hash::make('password'),
                        'email_verified_at' => now(),
                    ]
                );
                $branchManager->assignRole('branch-manager');

                // Create branch
                $branch = Branch::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'email' => "branch{$j}@company{$i}.example.com"
                    ],
                    [
                        'name' => "Branch {$j}",
                        'address' => "456 Branch {$j} Ave, Demo City",
                        'phone' => "+1555000{$i}{$j}00",
                        'latitude' => 40.7128 + (rand(-100, 100) / 1000),
                        'longitude' => -74.0060 + (rand(-100, 100) / 1000),
                        'manager_name' => $branchManager->name,
                        'manager_phone' => "+1555000{$i}{$j}01",
                        'opening_time' => '09:00',
                        'closing_time' => '18:00',
                        'active' => true,
                    ]
                );

                // Create delivery persons for each branch
                for ($k = 1; $k <= 3; $k++) {
                    $deliveryPerson = User::create([
                        'name' => "Delivery {$k} (Branch {$j}, Company {$i})",
                        'email' => "delivery{$k}@branch{$j}.company{$i}.example.com",
                        'password' => Hash::make('password'),
                        'email_verified_at' => now(),
                    ]);
                    $deliveryPerson->assignRole('delivery-person');

                    $delivery = Delivery::create([
                        'company_id' => $company->id,
                        'name' => $deliveryPerson->name,
                        'email' => $deliveryPerson->email,
                        'phone' => "+1555000{$i}{$j}{$k}",
                        'vehicle_type' => ['bike', 'motorcycle', 'car', 'van'][rand(0, 3)],
                        'vehicle_plate' => "DEL{$i}{$j}{$k}",
                        'license_number' => "LIC{$i}{$j}{$k}",
                        'license_expiry' => now()->addYear(),
                        'status' => 'available',
                        'current_latitude' => $branch->latitude + (rand(-10, 10) / 1000),
                        'current_longitude' => $branch->longitude + (rand(-10, 10) / 1000),
                        'last_location_update' => now(),
                        'active' => true,
                    ]);

                    // Create packages for each delivery person
                    for ($l = 1; $l <= 5; $l++) {
                        $status = ['pending', 'assigned', 'in_transit', 'delivered', 'failed'][rand(0, 4)];
                        
                        $package = Package::create([
                            'company_id' => $company->id,
                            'branch_id' => $branch->id,
                            'delivery_id' => $status === 'pending' ? null : $delivery->id,
                            'tracking_number' => strtoupper(uniqid("PKG{$i}{$j}{$k}{$l}")),
                            'recipient_name' => "Customer {$l}",
                            'recipient_phone' => "+1555111{$i}{$j}{$k}{$l}",
                            'recipient_email' => "customer{$l}_c{$i}b{$j}d{$k}@example.com",
                            'delivery_address' => "789 Customer {$l} Rd, Demo City",
                            'delivery_latitude' => $branch->latitude + (rand(-50, 50) / 1000),
                            'delivery_longitude' => $branch->longitude + (rand(-50, 50) / 1000),
                            'weight' => rand(1, 20),
                            'status' => $status,
                            'assigned_at' => $status !== 'pending' ? now()->subHours(rand(1, 24)) : null,
                            'picked_up_at' => in_array($status, ['in_transit', 'delivered', 'failed']) ? now()->subHours(rand(1, 12)) : null,
                            'delivered_at' => $status === 'delivered' ? now()->subHours(rand(1, 6)) : null,
                        ]);

                        // Create a customer account for some packages
                        if (rand(0, 1)) {
                            $customer = User::create([
                                'name' => $package->recipient_name,
                                'email' => "user_{$package->tracking_number}@example.com",
                                'password' => Hash::make('password'),
                                'email_verified_at' => now(),
                            ]);
                            $customer->assignRole('customer');
                        }
                    }
                }
            }
        }
    }
}
