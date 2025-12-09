<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Traits\SendsLocationNotifications;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Delivery extends Model
{
    use HasFactory, SoftDeletes, Notifiable, SendsLocationNotifications;

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'photo',
        'vehicle_type',
        'vehicle_plate',
        'license_number',
        'license_expiry',
        'status',
        'current_latitude',
        'current_longitude',
        'last_location_update',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'license_expiry' => 'date',
        'last_location_update' => 'datetime',
        'current_latitude' => 'decimal:8',
        'current_longitude' => 'decimal:8',
    ];

    // Relationships
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(DeliveryLocation::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeNearby($query, $latitude, $longitude, $radius = 5)
    {
        return $query->whereRaw(
            'ST_Distance_Sphere(
                point(current_longitude, current_latitude),
                point(?, ?)
            ) <= ?',
            [$longitude, $latitude, $radius * 1000]
        );
    }

    // Methods
    public function updateLocation($latitude, $longitude, $metadata = [])
    {
        $this->update([
            'current_latitude' => $latitude,
            'current_longitude' => $longitude,
            'last_location_update' => now(),
        ]);

        return $this->locations()->create([
            'latitude' => $latitude,
            'longitude' => $longitude,
            'recorded_at' => now(),
            'metadata' => $metadata,
        ]);
    }

    public function isAvailable()
    {
        return $this->status === 'available' && $this->active;
    }

    public function getActivePackagesCount()
    {
        return $this->packages()
            ->whereIn('status', ['assigned', 'in_transit'])
            ->count();
    }

    public function getTotalDeliveredCount()
    {
        return $this->packages()
            ->where('status', 'delivered')
            ->count();
    }

    public function getFailedDeliveriesCount()
    {
        return $this->packages()
            ->where('status', 'failed')
            ->count();
    }

    public function getLastKnownLocation()
    {
        return $this->locations()
            ->latest('recorded_at')
            ->first();
    }

    public function getDistanceTo($latitude, $longitude)
    {
        if (!$this->current_latitude || !$this->current_longitude) {
            return null;
        }

        return DB::select(
            'SELECT ST_Distance_Sphere(
                point(?, ?),
                point(?, ?)
            ) as distance',
            [$this->current_longitude, $this->current_latitude, $longitude, $latitude]
        )[0]->distance;
    }

    public function markAsOffline()
    {
        $this->update(['status' => 'offline']);
    }

    public function markAsAvailable()
    {
        $this->update(['status' => 'available']);
    }

    public function markAsBusy()
    {
        $this->update(['status' => 'busy']);
    }

    public function startLocationTracking()
    {
        $this->update(['tracking_enabled' => true]);
        
        // Create initial location record
        if ($this->current_latitude && $this->current_longitude) {
            $this->locations()->create([
                'latitude' => $this->current_latitude,
                'longitude' => $this->current_longitude,
                'recorded_at' => now(),
                'metadata' => ['event' => 'tracking_started']
            ]);
        }
    }

    public function stopLocationTracking()
    {
        $this->update(['tracking_enabled' => false]);
        
        // Create final location record
        if ($this->current_latitude && $this->current_longitude) {
            $this->locations()->create([
                'latitude' => $this->current_latitude,
                'longitude' => $this->current_longitude,
                'recorded_at' => now(),
                'metadata' => ['event' => 'tracking_stopped']
            ]);
        }
    }

    public function isTrackingEnabled()
    {
        return $this->tracking_enabled;
    }
}
