<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProxmoxPackage extends Model
{
    protected $fillable = [
        'promox_package_name',
        'promox_package_capital',
        'promox_daily_income',
        'promox_total_returns',
        'promox_upline_bonus',
        'daily_task'
    ];
}
