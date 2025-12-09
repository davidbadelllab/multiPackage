<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Branch extends Model
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'company_id',
        'name',
        'address',
        'phone',
        'email',
        'latitude',
        'longitude',
        'manager_name',
        'manager_phone',
        'active',
        'opening_time',
        'closing_time',
    ];

    protected $casts = [
        'active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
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

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeNearby($query, $latitude, $longitude, $radius = 10)
    {
        return $query->whereRaw(
            'ST_Distance_Sphere(
                point(longitude, latitude),
                point(?, ?)
            ) <= ?',
            [$longitude, $latitude, $radius * 1000]
        );
    }

    // Methods
    public function isOpen()
    {
        $now = now()->format('H:i');
        return $now >= $this->opening_time && $now <= $this->closing_time;
    }

    public function getTotalPackagesCount()
    {
        return $this->packages()->count();
    }

    public function getPendingPackagesCount()
    {
        return $this->packages()->where('status', 'pending')->count();
    }

    public function getInTransitPackagesCount()
    {
        return $this->packages()->where('status', 'in_transit')->count();
    }

    public function getDeliveredPackagesCount()
    {
        return $this->packages()->where('status', 'delivered')->count();
    }

    public function getFailedPackagesCount()
    {
        return $this->packages()->where('status', 'failed')->count();
    }

    public function getReturnedPackagesCount()
    {
        return $this->packages()->where('status', 'returned')->count();
    }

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
}
