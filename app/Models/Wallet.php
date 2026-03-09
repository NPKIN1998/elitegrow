<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'usercode',
        'balance',
        'cashouts',
        'deposits',
        'wealthfund',
        'investments',
        'referal_earnings'
    ];
}
