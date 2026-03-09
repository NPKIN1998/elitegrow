<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'usercode',
        'phone',
        'referredBy',
        'level',
        'type',
        'email',
        'country',
        'password',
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
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['referralLink'];

    public function upline(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referredBy', 'username');
    }

    public function downlines(): HasMany
    {
        return $this->hasMany(User::class, 'referredBy', 'username');
    }

    /**
     * Get the user's referral link.
     *
     * @return string
     */
    public function getReferralLinkAttribute()
    {
        return $this->referralLink = route('register', ['referredBy' => $this->username]);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'user_id', 'id');
    }

    protected static function booted()
    {
        static::created(function ($user) {
            $user->wallet()->create([
                'usercode' => $user->usercode,
                'balance' => 0,
                'cashouts' => 0,
                'deposits' => 0,
                'investments' => 0,
                'wealthfund' => 0,
                'referal_earnings' => 0,
            ]);
        });
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(UserTransaction::class);
    }
}
