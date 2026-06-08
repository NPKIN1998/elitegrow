<?php

namespace App\Models;

use Database\Factories\InvestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proxmox extends Model
{
    /** @use HasFactory<InvestFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', // Add this line
        'proxmox_package_id',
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
        'amount' => 'float',
        'earnings' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProxmoxPackage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
