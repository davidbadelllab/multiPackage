<?php

namespace App\Models\Traits;

use App\Notifications\PackageStatusNotification;
use Illuminate\Database\Eloquent\Model;

trait SendsPackageNotifications
{
    protected static function bootSendsPackageNotifications()
    {
        static::updating(function (Model $model) {
            // Store the original status before the update
            $model->setAttribute('original_status', $model->getOriginal('status'));
        });

        static::updated(function (Model $model) {
            if ($model->wasChanged('status')) {
                $model->notifyStatusChange(
                    $model->getAttribute('original_status'),
                    $model->status
                );
            }
        });
    }

    protected function notifyStatusChange(string $oldStatus, string $newStatus)
    {
        // Notify the company
        if ($this->company) {
            $this->company->notify(new PackageStatusNotification(
                $this,
                $oldStatus,
                $newStatus
            ));
        }

        // Notify the branch
        if ($this->branch) {
            $this->branch->notify(new PackageStatusNotification(
                $this,
                $oldStatus,
                $newStatus
            ));
        }

        // Notify the delivery person if assigned
        if ($this->delivery) {
            $this->delivery->notify(new PackageStatusNotification(
                $this,
                $oldStatus,
                $newStatus
            ));
        }

        // Additional notifications based on status
        switch ($newStatus) {
            case 'assigned':
                // Notify when a delivery person is assigned
                $this->notifyAssignment();
                break;

            case 'in_transit':
                // Notify when package is picked up
                $this->notifyInTransit();
                break;

            case 'delivered':
                // Notify successful delivery
                $this->notifyDelivered();
                break;

            case 'failed':
                // Notify delivery failure
                $this->notifyFailed();
                break;

            case 'returned':
                // Notify package return
                $this->notifyReturned();
                break;
        }
    }

    protected function notifyAssignment()
    {
        if ($this->delivery && $this->delivery->phone) {
            // Send SMS to delivery person
            $this->delivery->notify(new PackageStatusNotification(
                $this,
                'pending',
                'assigned'
            ));
        }

        if ($this->recipient_email) {
            // Notify recipient that package is assigned
            \Illuminate\Support\Facades\Notification::route('mail', $this->recipient_email)
                ->notify(new PackageStatusNotification(
                    $this,
                    'pending',
                    'assigned'
                ));
        }
    }

    protected function notifyInTransit()
    {
        if ($this->recipient_email) {
            // Notify recipient that package is in transit
            \Illuminate\Support\Facades\Notification::route('mail', $this->recipient_email)
                ->notify(new PackageStatusNotification(
                    $this,
                    'assigned',
                    'in_transit'
                ));
        }

        // Start location tracking
        if ($this->delivery) {
            $this->delivery->startLocationTracking();
        }
    }

    protected function notifyDelivered()
    {
        if ($this->recipient_email) {
            // Notify recipient of successful delivery
            \Illuminate\Support\Facades\Notification::route('mail', $this->recipient_email)
                ->notify(new PackageStatusNotification(
                    $this,
                    'in_transit',
                    'delivered'
                ));
        }

        if ($this->recipient_phone) {
            // Send SMS confirmation
            \Illuminate\Support\Facades\Notification::route('vonage', $this->recipient_phone)
                ->notify(new PackageStatusNotification(
                    $this,
                    'in_transit',
                    'delivered'
                ));
        }

        // Stop location tracking
        if ($this->delivery) {
            $this->delivery->stopLocationTracking();
        }
    }

    protected function notifyFailed()
    {
        // Notify branch manager
        if ($this->branch && $this->branch->manager) {
            $this->branch->manager->notify(new PackageStatusNotification(
                $this,
                'in_transit',
                'failed'
            ));
        }

        if ($this->recipient_email) {
            // Notify recipient of delivery failure
            \Illuminate\Support\Facades\Notification::route('mail', $this->recipient_email)
                ->notify(new PackageStatusNotification(
                    $this,
                    'in_transit',
                    'failed'
                ));
        }
    }

    protected function notifyReturned()
    {
        // Notify branch manager
        if ($this->branch && $this->branch->manager) {
            $this->branch->manager->notify(new PackageStatusNotification(
                $this,
                'failed',
                'returned'
            ));
        }

        if ($this->recipient_email) {
            // Notify recipient of package return
            \Illuminate\Support\Facades\Notification::route('mail', $this->recipient_email)
                ->notify(new PackageStatusNotification(
                    $this,
                    'failed',
                    'returned'
                ));
        }

        // Update branch inventory if needed
        if ($this->branch) {
            $this->branch->handleReturnedPackage($this);
        }
    }

    public function shouldNotify(): bool
    {
        // Add any conditions that might prevent notifications
        // For example, test packages or specific conditions
        return true;
    }
}
