<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProxmoxPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('proxmox_packages')->insert([
            [
                'promox_package_name' => 'Lite',
                'promox_package_capital' => 800,
                'promox_daily_income' => 75,
                'promox_total_returns' => 1_575,
                'days' => 21,
                'promox_upline_bonus' => 80,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Basic',
                'promox_package_capital' => 1_500,
                'promox_daily_income' => 138,
                'promox_total_returns' => 3_450,
                'days' => 25,
                'promox_upline_bonus' => 150,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Core',
                'promox_package_capital' => 2_000,
                'promox_daily_income' => 180,
                'promox_total_returns' => 5_040,
                'days' => 28,
                'promox_upline_bonus' => 200,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Core2',
                'promox_package_capital' => 3_500,
                'promox_daily_income' => 280,
                'promox_total_returns' => 8_400,
                'days' => 30,
                'promox_upline_bonus' => 350,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Inter',
                'promox_package_capital' => 5_000,
                'promox_daily_income' => 325,
                'promox_total_returns' => 11_375,
                'days' => 35,
                'promox_upline_bonus' => 500,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Emerald',
                'promox_package_capital' => 10_000,
                'promox_daily_income' => 650,
                'promox_total_returns' => 24_050,
                'days' => 37,
                'promox_upline_bonus' => 1_000,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Platinum',
                'promox_package_capital' => 15_000,
                'promox_daily_income' => 825,
                'promox_total_returns' => 33_000,
                'days' => 40,
                'promox_upline_bonus' => 1_500,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Diamond',
                'promox_package_capital' => 20_000,
                'promox_daily_income' => 1_100,
                'promox_total_returns' => 46_200,
                'days' => 42,
                'promox_upline_bonus' => 2_000,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Sapphire',
                'promox_package_capital' => 50_000,
                'promox_daily_income' => 2_000,
                'promox_total_returns' => 90_000,
                'days' => 45,
                'promox_upline_bonus' => 5_000,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Obsidian',
                'promox_package_capital' => 100_000,
                'promox_daily_income' => 4_000,
                'promox_total_returns' => 196_000,
                'days' => 49,
                'promox_upline_bonus' => 10_000,
                'daily_task' => 1,
            ],
            [
                'promox_package_name' => 'Titanium',
                'promox_package_capital' => 150_000,
                'promox_daily_income' => 6_000,
                'promox_total_returns' => 360_000,
                'days' => 51,
                'promox_upline_bonus' => 15_000,
                'daily_task' => 1,
            ],
        ]);
    }
}
