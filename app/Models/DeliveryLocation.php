<?php

namespace App\Models;

use App\Models\Traits\SendsLocationNotifications;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class DeliveryLocation extends Model
{
    use HasFactory, SendsLocationNotifications;

    protected $fillable = [
        'delivery_id',
        'package_id',
        'latitude',
        'longitude',
        'speed',
        'heading',
        'accuracy',
        'altitude',
        'provider',
        'address',
        'metadata',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'speed' => 'decimal:2',
        'heading' => 'decimal:2',
        'accuracy' => 'decimal:2',
        'altitude' => 'decimal:2',
        'metadata' => 'json',
        'recorded_at' => 'datetime',
    ];

    // Relationships
    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    // Scopes
    public function scopeRecent($query)
    {
        return $query->orderBy('recorded_at', 'desc');
    }

    public function scopeForDelivery($query, $deliveryId)
    {
        return $query->where('delivery_id', $deliveryId);
    }

    public function scopeForPackage($query, $packageId)
    {
        return $query->where('package_id', $packageId);
    }

    public function scopeInTimeRange($query, $start, $end)
    {
        return $query->whereBetween('recorded_at', [$start, $end]);
    }

    public function scopeWithinRadius($query, $latitude, $longitude, $radius)
    {
        return $query->whereRaw(
            'ST_Distance_Sphere(
                point(longitude, latitude),
                point(?, ?)
            ) <= ?',
            [$longitude, $latitude, $radius]
        );
    }

    // Methods
    public function getDistanceTo($latitude, $longitude)
    {
        return DB::select(
            'SELECT ST_Distance_Sphere(
                point(?, ?),
                point(?, ?)
            ) as distance',
            [$this->longitude, $this->latitude, $longitude, $latitude]
        )[0]->distance;
    }

    public function reverseGeocode()
    {
        // Implementar servicio de geocodificación inversa
        // Por ejemplo, usando Google Maps, Mapbox, etc.
        return null;
    }

    public function toGeoJson()
    {
        return [
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [$this->longitude, $this->latitude],
            ],
            'properties' => [
                'delivery_id' => $this->delivery_id,
                'package_id' => $this->package_id,
                'speed' => $this->speed,
                'heading' => $this->heading,
                'accuracy' => $this->accuracy,
                'altitude' => $this->altitude,
                'recorded_at' => $this->recorded_at->toIso8601String(),
            ],
        ];
    }
}
