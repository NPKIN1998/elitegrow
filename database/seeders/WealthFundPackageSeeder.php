<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WealthFundPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('wealth_fund_packages')->insert([
            [
                'name' => 'Wealth F1',
                'capital' => 1200,
                'daily_income' => 100,
                'total_returns' => 2_100,
                'days' => 21,
                'upline_bonus' => 120,
            ],
            [
                'name' => 'Wealth F2',
                'capital' => 2_000,
                'daily_income' => 175,
                'total_returns' => 4_375,
                'days' => 25,
                'upline_bonus' => 200,
            ],
            [
                'name' => 'Wealth F3',
                'capital' => 3_500,
                'daily_income' => 210,
                'total_returns' => 6_300,
                'days' => 30,
                'upline_bonus' => 350,
            ],
            [
                'name' => 'Wealth F4',
                'capital' => 5_500,
                'daily_income' => 275,
                'total_returns' => 9_625,
                'days' => 35,
                'upline_bonus' => 2_800,
            ],
            [
                'name' => 'Wealth F5',
                'capital' => 11_000,
                'daily_income' => 440,
                'total_returns' => 16_280,
                'days' => 37,
                'upline_bonus' => 1_100,
            ],
            [
                'name' => 'Wealth F6',
                'capital' => 16_000,
                'daily_income' => 640,
                'total_returns' => 25_600,
                'days' => 40,
                'upline_bonus' => 1_600,
            ],
            [
                'name' => 'Wealth F7',
                'capital' => 24_000,
                'daily_income' => 720,
                'total_returns' => 30_240,
                'days' => 42,
                'upline_bonus' => 2_400,
            ],
            [
                'name' => 'Wealth F8',
                'capital' => 35_000,
                'daily_income' => 1_050,
                'total_returns' => 47_250,
                'days' => 45,
                'upline_bonus' => 3_500,
            ],
            [
                'name' => 'Wealth F9',
                'capital' => 50_000,
                'daily_income' => 1_500,
                'total_returns' => 73_500,
                'days' => 49,
                'upline_bonus' => 5_000,
            ],
            [
                'name' => 'Wealth FX',
                'capital' => 75_000,
                'daily_income' => 2_250,
                'total_returns' => 114_750,
                'days' => 51,
                'upline_bonus' => 7_500,
            ],
            [
                'name' => 'Wealth FX1',
                'capital' => 100_000,
                'daily_income' => 3_000,
                'total_returns' => 165_000,
                'days' => 55,
                'upline_bonus' => 10_000,
            ],
            [
                'name' => 'Wealth FX2',
                'capital' => 150_000,
                'daily_income' => 4_500,
                'total_returns' => 270_000,
                'days' => 60,
                'upline_bonus' => 15_000,
            ],
            [
                'name' => 'Wealth FX3',
                'capital' => 250_000,
                'daily_income' => 7_500,
                'total_returns' => 487_500,
                'days' => 65,
                'upline_bonus' => 25_000,
            ],
        ]);
    }
}
