<?php

namespace App\Models;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Company extends Model
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'tax_id',
        'logo',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Relationships
    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    // Methods
    public function getTotalDeliveriesCount()
    {
        return $this->deliveries()->count();
    }

    public function getTotalPackagesCount()
    {
        return $this->packages()->count();
    }

    public function getActiveBranchesCount()
    {
        return $this->branches()->active()->count();
    }

    public function getActiveDeliveriesCount()
    {
        return $this->deliveries()->active()->count();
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
}
