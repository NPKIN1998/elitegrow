<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    protected $fillable = [
        'method',
        'amount',
        'username',
        'country',
        'phone',
        'transaction',
        'status',
        'image',
        'image_hash',
    ];
}
