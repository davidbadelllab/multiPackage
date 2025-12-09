<?php

namespace App\Models\Traits;

use App\Notifications\DeliveryLocationNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait SendsLocationNotifications
{
    protected static function bootSendsLocationNotifications()
    {
        static::created(function (Model $model) {
            $model->notifyLocationUpdate();
        });
    }

    protected function notifyLocationUpdate()
    {
        if (!$this->shouldNotify()) {
            return;
        }

        // Get the delivery associated with this location
        $delivery = $this->delivery;
        if (!$delivery) {
            return;
        }

        // Notify the delivery person
        $delivery->notify(new DeliveryLocationNotification($delivery, $this));

        // Get active package if any
        $activePackage = $delivery->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->first();

        if ($activePackage) {
            // Notify the company
            if ($activePackage->company) {
                $activePackage->company->notify(
                    new DeliveryLocationNotification($delivery, $this)
                );
            }

            // Notify the branch
            if ($activePackage->branch) {
                $activePackage->branch->notify(
                    new DeliveryLocationNotification($delivery, $this)
                );
            }
        }
    }

    public function shouldNotify(): bool
    {
        if (!$this->delivery) {
            return false;
        }

        // Check if this is a significant location update
        // For example, minimum distance moved or time elapsed
        $lastLocation = $this->delivery->locations()
            ->where('id', '!=', $this->id)
            ->latest('recorded_at')
            ->first();

        if (!$lastLocation) {
            return true;
        }

        // Only notify if more than 5 minutes have passed
        if ($this->recorded_at->diffInMinutes($lastLocation->recorded_at) < 5) {
            return false;
        }

        // Only notify if moved more than 100 meters
        $distance = $this->getDistanceTo(
            $lastLocation->latitude,
            $lastLocation->longitude
        );

        return $distance > 100;
    }

    protected function getDistanceTo($latitude, $longitude): float
    {
        return DB::select(
            'SELECT ST_Distance_Sphere(
                point(?, ?),
                point(?, ?)
            ) as distance',
            [
                $this->longitude,
                $this->latitude,
                $longitude,
                $latitude
            ]
        )[0]->distance;
    }
}
