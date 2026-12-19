<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password']; // role is intentionally not mass assignable
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function profile(): HasOne { return $this->hasOne(UserProfile::class); }
    public function applications(): HasMany { return $this->hasMany(Application::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isEmployer(): bool { return $this->role === 'employer'; }
}
