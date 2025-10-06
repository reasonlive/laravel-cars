<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    // Реализация методов интерфейса JWTSubject
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function unreadMessagesCount()
    {
        return $this->messages()
            ->where('type', 'user')
            ->where('is_active', 0)
            ->count();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'middle_name',
        'otchestvo',
        'phone',
        'gender',
        'birthdate',
        'role',
        'email',
        'discountUser',
        'discountNumber',
        'discountMoney',
        'password',
        'country',
        'email_verification_code',
        'email_verified_at',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthdate' => 'datetime',
        'password' => 'hashed',
    ];

    public function getFullName()
    {
        return $this->first_name . ' ' . $this->middle_name . ' ' . $this->name;
    }

    public function whishlists()
    {
        return $this->hasMany(Whishlist::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    function validatePhoneNumber($phoneNumber)
    {
        $pattern = '/^\+375\s\((29|25|33|44)\)\s\d{3}-\d{2}-\d{2}$/';

        if (preg_match($pattern, $phoneNumber)) {
            return true;
        } else {
            return false;
        }
    }

    public function cars(): HasMany
    {
        return $this->hasMany(UserAuto::class);
    }
}
