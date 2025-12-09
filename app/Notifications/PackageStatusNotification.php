<?php

namespace App\Notifications;

use App\Models\Package;
use Illuminate\Support\Str;

class PackageStatusNotification extends DeliverySystemNotification
{
    protected $package;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Package $package, string $oldStatus, string $newStatus)
    {
        $this->package = $package;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;

        $title = $this->generateTitle();
        $message = $this->generateMessage();
        $data = $this->generateData();

        parent::__construct($title, $message, 'package_status', $data);
    }

    protected function generateTitle(): string
    {
        $status = Str::title(str_replace('_', ' ', $this->newStatus));
        return "Package {$this->package->tracking_number} is now {$status}";
    }

    protected function generateMessage(): string
    {
        $message = match ($this->newStatus) {
            'assigned' => "Your package has been assigned to {$this->package->delivery->name} for delivery.",
            'in_transit' => "Your package is now in transit with {$this->package->delivery->name}.",
            'delivered' => "Your package has been successfully delivered.",
            'failed' => "Delivery attempt failed: {$this->package->failure_reason}",
            'returned' => "Package has been returned to {$this->package->branch->name}.",
            default => "Package status has been updated to " . Str::title(str_replace('_', ' ', $this->newStatus)),
        };

        return $message;
    }

    protected function generateData(): array
    {
        $data = [
            'package_id' => $this->package->id,
            'tracking_number' => $this->package->tracking_number,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'company' => [
                'id' => $this->package->company_id,
                'name' => $this->package->company->name,
            ],
            'branch' => [
                'id' => $this->package->branch_id,
                'name' => $this->package->branch->name,
            ],
            'action_url' => route('companies.branches.packages.show', [
                'company' => $this->package->company_id,
                'branch' => $this->package->branch_id,
                'package' => $this->package->id,
            ]),
            'action_text' => 'View Package Details',
        ];

        if ($this->package->delivery) {
            $data['delivery'] = [
                'id' => $this->package->delivery_id,
                'name' => $this->package->delivery->name,
            ];
        }

        if ($this->newStatus === 'delivered' && $this->package->delivery_photo) {
            $data['delivery_photo'] = $this->package->delivery_photo;
        }

        if ($this->newStatus === 'failed' || $this->newStatus === 'returned') {
            $data['reason'] = $this->package->failure_reason;
        }

        return $data;
    }

    protected function shouldSendEmail($notifiable): bool
    {
        // Always send email for final statuses
        if (in_array($this->newStatus, ['delivered', 'failed', 'returned'])) {
            return true;
        }

        // Check if user wants notifications for this type
        return $notifiable->getNotificationPreference('package_status');
    }

    protected function shouldSendPush($notifiable): bool
    {
        // Send push notifications for all status changes except 'pending'
        return $this->newStatus !== 'pending' && 
            $notifiable->getNotificationPreference('package_status');
    }

    protected function shouldSendSms($notifiable): bool
    {
        // Only send SMS for final statuses if user has opted in
        return in_array($this->newStatus, ['delivered', 'failed']) && 
            $notifiable->getNotificationPreference('package_status');
    }
}
