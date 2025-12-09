<?php

namespace App\Notifications;

use App\Models\Delivery;
use App\Models\DeliveryLocation;

class DeliveryLocationNotification extends DeliverySystemNotification
{
    protected $delivery;
    protected $location;
    protected $estimatedTime;

    public function __construct(Delivery $delivery, DeliveryLocation $location)
    {
        $this->delivery = $delivery;
        $this->location = $location;
        
        // Get active package if any
        $activePackage = $delivery->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->first();

        if ($activePackage) {
            $this->estimatedTime = $activePackage->getEstimatedDeliveryTime();
        }

        $title = $this->generateTitle();
        $message = $this->generateMessage();
        $data = $this->generateData();

        parent::__construct($title, $message, 'delivery_location', $data);
    }

    protected function generateTitle(): string
    {
        $activePackage = $this->delivery->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->first();

        if ($activePackage) {
            return "Package {$activePackage->tracking_number} Location Update";
        }

        return "Delivery {$this->delivery->name} Location Update";
    }

    protected function generateMessage(): string
    {
        $activePackage = $this->delivery->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->first();

        if ($activePackage && $this->estimatedTime) {
            return "Your package is on the way. Estimated delivery time: {$this->estimatedTime->format('H:i')}";
        }

        if ($activePackage) {
            return "Your package is on the way with {$this->delivery->name}";
        }

        return "Location updated for delivery {$this->delivery->name}";
    }

    protected function generateData(): array
    {
        $data = [
            'delivery' => [
                'id' => $this->delivery->id,
                'name' => $this->delivery->name,
            ],
            'location' => [
                'latitude' => $this->location->latitude,
                'longitude' => $this->location->longitude,
                'recorded_at' => $this->location->recorded_at->toIso8601String(),
                'address' => $this->location->address,
            ],
        ];

        if ($this->location->speed) {
            $data['location']['speed'] = $this->location->speed;
        }

        if ($this->location->heading) {
            $data['location']['heading'] = $this->location->heading;
        }

        $activePackage = $this->delivery->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->first();

        if ($activePackage) {
            $data['package'] = [
                'id' => $activePackage->id,
                'tracking_number' => $activePackage->tracking_number,
                'status' => $activePackage->status,
                'estimated_delivery' => $this->estimatedTime?->toIso8601String(),
            ];

            $data['action_url'] = route('companies.branches.packages.show', [
                'company' => $activePackage->company_id,
                'branch' => $activePackage->branch_id,
                'package' => $activePackage->id,
            ]);
            $data['action_text'] = 'Track Package';
        }

        return $data;
    }

    protected function shouldSendEmail($notifiable): bool
    {
        // Don't send email updates for location changes
        return false;
    }

    protected function shouldSendPush($notifiable): bool
    {
        // Only send push notifications if there's an active package
        $hasActivePackage = $this->delivery->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->exists();

        return $hasActivePackage && 
            $notifiable->getNotificationPreference('delivery_location');
    }

    protected function shouldSendSms($notifiable): bool
    {
        // Don't send SMS for location updates
        return false;
    }
}
