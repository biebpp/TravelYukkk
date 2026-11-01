<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'theme',
    ];
    protected $hidden = [
        'password',
        'remember_token'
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

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin'], true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    public function adminProfile(): HasOne
    {
        return $this->hasOne(Admin::class, 'email', 'email');
    }

    public function clientProfile(): HasOne
    {
        return $this->hasOne(Client::class, 'email', 'email');
    }

    /**
     * Get or create the profile record from admins or clients table based on role.
     */
    public function getProfileRecord(): Admin|Client
    {
        if ($this->isAdmin()) {
            return Admin::firstOrCreate(
                ['email' => $this->email],
                ['name' => $this->name ?? 'Admin User']
            );
        }

        return Client::firstOrCreate(
            ['email' => $this->email],
            ['name' => $this->name ?? 'Client User']
        );
    }

    /**
     * Accessor for avatar URL.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        $profile = $this->isAdmin() ? $this->adminProfile : $this->clientProfile;
        if ($profile && !empty($profile->profile)) {
            if (str_starts_with($profile->profile, 'http://') || str_starts_with($profile->profile, 'https://')) {
                return $profile->profile;
            }
            return asset('storage/' . $profile->profile);
        }
        return null;
    }
}
