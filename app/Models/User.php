<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'notification_settings',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'notification_settings' => 'array',
    ];

    protected $attributes = [
        'notification_settings' => '{
            "email_notifications": true,
            "push_notifications": true,
            "sms_notifications": false,
            "notification_types": [
                "package_status",
                "delivery_status",
                "delivery_location",
                "system_alert"
            ]
        }',
    ];

    // Relationships
    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    // Methods
    public function getNotificationPreference($type)
    {
        $settings = $this->notification_settings;
        
        if (!$settings) {
            return true; // Default to enabled if no settings
        }

        if (!isset($settings['notification_types'])) {
            return true;
        }

        return in_array($type, $settings['notification_types']);
    }

    public function wantsEmailNotifications()
    {
        return $this->notification_settings['email_notifications'] ?? true;
    }

    public function wantsPushNotifications()
    {
        return $this->notification_settings['push_notifications'] ?? true;
    }

    public function wantsSmsNotifications()
    {
        return $this->notification_settings['sms_notifications'] ?? false;
    }

    public function routeNotificationForMail()
    {
        return $this->email;
    }

    public function routeNotificationForVonage()
    {
        return $this->phone;
    }
}
