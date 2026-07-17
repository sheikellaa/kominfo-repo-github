<?php

namespace App\Models;

// Laravel Packages
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Local Models
use App\Models\ConnectedAccount;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ========================================
    // CONNECTED ACCOUNTS RELATIONSHIPS
    // ========================================

    /**
     * Get all connected accounts for the user.
     */
    public function connectedAccounts()
    {
        return $this->hasMany(ConnectedAccount::class);
    }

    /**
     * Check if the user has a connected account for a specific provider.
     */
    public function hasConnectedAccount(string $provider): bool
    {
        return $this->connectedAccounts()->where('provider', $provider)->exists();
    }
}