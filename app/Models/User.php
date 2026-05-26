<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute; // Untuk fitur casting modern jika perlu

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'name', 
        'email', 
        'username', 
        'hp', 
        'password', 
        'role', 
        'is_active'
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
            'is_active' => 'boolean',
        ];
    }

    // Relationship ke model Notification
    public function notifications() {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }

    // Helper Methods untuk Role
    public function isSuperadmin() {
        return $this->role === 'superadmin';
    }

    public function isOperator() {
        return $this->role === 'operator';
    }

    public function isUser() {
        return $this->role === 'user';
    }
}