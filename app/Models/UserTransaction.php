<?php

namespace App\Models;

use App\Enums\UserTransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTransaction extends Model
{
    protected $fillable = [
        'shortcode',
        'type',
        'amount',
        'user_id',
        'status',
    ];

    protected $casts = [
        'type' => UserTransactionType::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
