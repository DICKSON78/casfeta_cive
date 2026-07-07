<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'password_changed',
        'role_id',
        'department_id',
        'is_active',
        'last_login_at',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_changed' => 'boolean',
            'last_login_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function isOnline()
    {
        return $this->last_seen_at && $this->last_seen_at->diffInMinutes(now()) < 5;
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function createdEvents()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }

    public function hasPermission($permission)
    {
        return $this->role && $this->role->hasPermission($permission);
    }

    public function isMwenyekiti()
    {
        return $this->hasRole('Mwenyekiti');
    }

    public function isKatibu()
    {
        return $this->hasRole('Katibu');
    }

    public function isMwanafunzi()
    {
        return $this->hasRole('Mwanafunzi');
    }

    // Keep old method names as aliases for backward compatibility during transition
    public function isMchungaji()
    {
        return $this->isMwenyekiti();
    }

    public function isMhasibu()
    {
        return $this->isKatibu();
    }

    public function isMwanachama()
    {
        return $this->isMwanafunzi();
    }

    public function needsPasswordChange()
    {
        return !$this->password_changed;
    }
}
