<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WealthFund extends Model
{
    protected $fillable = [
        'user_id',
        'wealth_fund_package_id',
        'status',
        'capital',
        'days_paid',
        'next_payment',
        'date',
        'end_date',
        'return',
    ];


    protected $casts = [
        'next_payment' => 'datetime',
        'date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Relationship: The user who owns this investment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: The wealth fund package selected for this investment.
     */
    public function wealthFundPackage(): BelongsTo
    {
        return $this->belongsTo(WealthFundPackage::class);
    }
}
