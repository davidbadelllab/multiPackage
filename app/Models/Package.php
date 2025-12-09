<?php

namespace App\Models;

use App\Models\Traits\SendsPackageNotifications;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Package extends Model
{
    use HasFactory, SoftDeletes, SendsPackageNotifications;

    protected $fillable = [
        'company_id',
        'branch_id',
        'delivery_id',
        'tracking_number',
        'recipient_name',
        'recipient_phone',
        'recipient_email',
        'delivery_address',
        'delivery_latitude',
        'delivery_longitude',
        'delivery_instructions',
        'weight',
        'width',
        'height',
        'length',
        'is_fragile',
        'status',
        'assigned_at',
        'picked_up_at',
        'delivered_at',
        'delivery_photo',
        'signature',
        'delivery_notes',
        'failure_reason',
    ];

    protected $casts = [
        'delivery_latitude' => 'decimal:8',
        'delivery_longitude' => 'decimal:8',
        'weight' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'length' => 'decimal:2',
        'is_fragile' => 'boolean',
        'assigned_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // Relationships
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(DeliveryLocation::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    public function scopeForDelivery($query, $deliveryId)
    {
        return $query->where('delivery_id', $deliveryId);
    }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    // Methods
    public function assignDelivery(Delivery $delivery)
    {
        $this->update([
            'delivery_id' => $delivery->id,
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);

        $delivery->markAsBusy();
    }

    public function markAsPickedUp()
    {
        $this->update([
            'status' => 'in_transit',
            'picked_up_at' => now(),
        ]);
    }

    public function markAsDelivered($photo = null, $signature = null, $notes = null)
    {
        $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
            'delivery_photo' => $photo,
            'signature' => $signature,
            'delivery_notes' => $notes,
        ]);

        if ($this->delivery && $this->delivery->getActivePackagesCount() === 0) {
            $this->delivery->markAsAvailable();
        }
    }

    public function markAsFailed($reason)
    {
        $this->update([
            'status' => 'failed',
            'failure_reason' => $reason,
        ]);
    }

    public function markAsReturned($reason)
    {
        $this->update([
            'status' => 'returned',
            'failure_reason' => $reason,
        ]);
    }

    public function getVolume()
    {
        if (!$this->width || !$this->height || !$this->length) {
            return null;
        }
        return $this->width * $this->height * $this->length;
    }

    public function getDistanceToDelivery()
    {
        if (!$this->delivery || !$this->delivery->current_latitude) {
            return null;
        }

        return DB::select(
            'SELECT ST_Distance_Sphere(
                point(?, ?),
                point(?, ?)
            ) as distance',
            [
                $this->delivery->current_longitude,
                $this->delivery->current_latitude,
                $this->delivery_longitude,
                $this->delivery_latitude
            ]
        )[0]->distance;
    }

    public function getEstimatedDeliveryTime()
    {
        $distance = $this->getDistanceToDelivery();
        if (!$distance) {
            return null;
        }

        // Assuming average speed of 30 km/h in urban areas
        $averageSpeed = 30;
        $timeInHours = ($distance / 1000) / $averageSpeed;
        
        return now()->addHours($timeInHours);
    }
}
