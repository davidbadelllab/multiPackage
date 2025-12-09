<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Company;
use App\Models\Delivery;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic statistics
        $stats = [
            'total_packages' => Package::count(),
            'delivered_packages' => Package::where('status', 'delivered')->count(),
            'in_transit_packages' => Package::where('status', 'in_transit')->count(),
            'pending_packages' => Package::where('status', 'pending')->count(),
            'delivery_success_rate' => $this->calculateSuccessRate(),
            'average_delivery_time' => $this->calculateAverageDeliveryTime(),
            'total_companies' => Company::count(),
            'total_deliveries' => Delivery::count(),
            'total_branches' => DB::table('branches')->count(),
        ];

        // Delivery trends (last 7 days)
        // Get trends with forecasting
        $delivery_trends = $this->getDeliveryTrendsWithForecast();

        // Company performance
        $company_performance = $this->getCompanyPerformance();

        // Delivery by region
        $delivery_by_region = $this->getDeliveryByRegion();

        // Delivery times
        $delivery_times = $this->getDeliveryTimes();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'delivery_trends' => $delivery_trends,
            'company_performance' => $company_performance,
            'delivery_by_region' => $delivery_by_region,
            'delivery_times' => $delivery_times,
        ]);
    }

    private function calculateSuccessRate()
    {
        $total = Package::count();
        if ($total === 0) return 0;

        $delivered = Package::where('status', 'delivered')->count();
        return round(($delivered / $total) * 100, 2);
    }

    private function calculateAverageDeliveryTime()
    {
        $avgTime = Package::where('status', 'delivered')
            ->whereNotNull('delivered_at')
            ->select(DB::raw('AVG(CASE WHEN delivered_at IS NOT NULL AND created_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, created_at, delivered_at) ELSE NULL END) as avg_time'))
            ->first();

        $hours = round($avgTime->avg_time ?? 0);
        
        if ($hours < 24) {
            return $hours . ' hours';
        }
        
        $days = round($hours / 24, 1);
        return $days . ' days';
    }

    private function getDeliveryTrendsWithForecast()
    {
        // Get data for the last 30 days
        $dates = collect()->range(29, 0)->map(function ($days) {
            return Carbon::now()->subDays($days)->format('Y-m-d');
        });

        $deliveries = Package::whereIn(DB::raw('DATE(created_at)'), $dates)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered'),
                DB::raw('SUM(CASE WHEN status = "in_transit" THEN 1 ELSE 0 END) as in_transit')
            )
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $data = $dates->map(function ($date) use ($deliveries) {
            $record = $deliveries->get($date, (object)[
                'total' => 0,
                'delivered' => 0,
                'in_transit' => 0
            ]);

            return [
                'date' => Carbon::parse($date)->format('M d'),
                'total' => $record->total,
                'delivered' => $record->delivered,
                'in_transit' => $record->in_transit
            ];
        });

        // Calculate moving averages for smoother trends
        $movingAverages = collect($data)->map(function ($item, $key) use ($data) {
            if ($key < 6) return $item['total'];
            
            $window = collect($data)->slice($key - 6, 7);
            return round($window->sum('total') / 7, 2);
        })->values();

        // Simple forecast for next 7 days
        $lastWeekTrend = collect($data)->slice(-7)->avg('total');
        $previousWeekTrend = collect($data)->slice(-14, 7)->avg('total');
        
        // Handle division by zero: if previous week had no deliveries, assume no growth
        $growthRate = $previousWeekTrend > 0 ? $lastWeekTrend / $previousWeekTrend : 1.0;

        $forecast = collect()->range(1, 7)->map(function ($day) use ($lastWeekTrend, $growthRate) {
            return round($lastWeekTrend * pow($growthRate, $day / 7), 2);
        });

        // Combine actual dates with forecast dates
        $allDates = $dates->map(function ($date) {
            return Carbon::parse($date)->format('M d');
        })->merge(
            collect()->range(1, 7)->map(function ($day) {
                return Carbon::now()->addDays($day)->format('M d');
            })
        );

        $nullForecastData = collect()->pad(7, null);

        return [
            'labels' => $allDates,
            'datasets' => [
                [
                    'label' => 'Total Packages',
                    'data' => $data->pluck('total')->merge($forecast),
                    'borderColor' => 'rgb(var(--primary))',
                    'backgroundColor' => 'rgba(var(--primary), 0.1)',
                    'borderWidth' => 2,
                    'fill' => true
                ],
                [
                    'label' => 'Delivered',
                    'data' => $data->pluck('delivered')->merge($nullForecastData),
                    'borderColor' => 'rgb(var(--success))',
                    'backgroundColor' => 'rgba(var(--success), 0.1)',
                    'borderWidth' => 2,
                    'fill' => true
                ],
                [
                    'label' => 'In Transit',
                    'data' => $data->pluck('in_transit')->merge($nullForecastData),
                    'borderColor' => 'rgb(var(--warning))',
                    'backgroundColor' => 'rgba(var(--warning), 0.1)',
                    'borderWidth' => 2,
                    'fill' => true
                ],
                [
                    'label' => 'Trend (7-day MA)',
                    'data' => $movingAverages->merge($nullForecastData),
                    'borderColor' => 'rgb(var(--info))',
                    'borderWidth' => 2,
                    'borderDash' => [5, 5],
                    'fill' => false
                ]
            ]
        ];
    }

    private function getCompanyPerformance()
    {
        $companies = Company::withCount(['packages as total_packages', 'packages as delivered_packages' => function ($query) {
                $query->where('status', 'delivered');
            }])
            ->orderByDesc('total_packages')
            ->limit(5)
            ->get();

        return [
            'labels' => $companies->pluck('name'),
            'datasets' => [
                [
                    'label' => 'Total Packages',
                    'data' => $companies->pluck('total_packages'),
                    'backgroundColor' => 'rgba(var(--primary), 0.8)',
                ],
                [
                    'label' => 'Delivered',
                    'data' => $companies->pluck('delivered_packages'),
                    'backgroundColor' => 'rgba(var(--success), 0.8)',
                ]
            ]
        ];
    }

    private function getDeliveryByRegion()
    {
        $regions = DB::table('delivery_locations')
            ->select(
                DB::raw('SUBSTRING_INDEX(address, ",", 1) as region'),
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(DISTINCT packages.id) as unique_packages'),
                DB::raw('AVG(CASE WHEN packages.delivered_at IS NOT NULL AND packages.created_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, packages.created_at, packages.delivered_at) ELSE NULL END) as avg_delivery_time')
            )
            ->whereNotNull('address')
            ->join('packages', 'delivery_locations.package_id', '=', 'packages.id')
            ->groupBy(DB::raw('SUBSTRING_INDEX(address, ",", 1)'))
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        return [
            'labels' => $regions->pluck('region'),
            'data' => $regions->pluck('total'),
            'datasets' => [
                [
                    'data' => $regions->pluck('total'),
                    'backgroundColor' => [
                        'rgba(var(--primary), 0.8)',
                        'rgba(var(--success), 0.8)',
                        'rgba(var(--warning), 0.8)',
                        'rgba(var(--info), 0.8)'
                    ],
                    'borderColor' => [
                        'rgb(var(--primary))',
                        'rgb(var(--success))',
                        'rgb(var(--warning))',
                        'rgb(var(--info))'
                    ],
                    'borderWidth' => 1,
                    'hoverOffset' => 4
                ]
            ],
            'metadata' => $regions->map(function ($region) {
                return [
                    'unique_packages' => $region->unique_packages,
                    'avg_delivery_time' => round($region->avg_delivery_time ?? 0) . ' hours'
                ];
            })
        ];
    }

    private function getDeliveryTimes()
    {
        $times = Package::where('status', 'delivered')
            ->whereNotNull('delivered_at')
            ->select(
                DB::raw("HOUR(delivered_at) as hour"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->map(function ($record) {
                return [
                    'hour' => sprintf('%02d:00', $record->hour),
                    'total' => $record->total
                ];
            });

        return [
            'labels' => $times->pluck('hour'),
            'datasets' => [
                [
                    'label' => 'Deliveries',
                    'data' => $times->pluck('total'),
                    'backgroundColor' => 'rgba(var(--primary), 0.8)',
                ]
            ]
        ];
    }
}
