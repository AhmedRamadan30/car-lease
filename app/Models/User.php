<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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

    /**
     * Summary of offers
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<LeaseOffer, User>
     */
    public function offers()
    {
        return $this->hasMany(LeaseOffer::class);
    }

    /**
     * Summary of quotes
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<LeaseQuote, User>
     */
    public function quotes()
    {
        return $this->hasMany(LeaseQuote::class);
    }

    /**
     * Summary of contracts
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<LeaseContract, User>
     */
    public function contracts()
    {
        return $this->hasMany(LeaseContract::class);
    }
}
