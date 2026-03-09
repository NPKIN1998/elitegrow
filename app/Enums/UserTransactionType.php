<?php

namespace App\Enums;

use InvalidArgumentException;

enum UserTransactionType: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAWAL = 'withdrawal';
    case UPLINE_BONUS = 'upline_bonus';
    case PROXMOX_PLAN = 'proxmox_plan';
    case WEALTH_FUND = 'wealth_fund';
    case TASK_REWARD = 'task_reward';
    case GIFT_REWARD = 'gift_reward';


    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function fromValue(string $value): self
    {
        return match ($value) {
            'deposit' => self::DEPOSIT,
            'withdrawal' => self::WITHDRAWAL,
            'upline_bonus' => self::UPLINE_BONUS,
            'proxmox_plan' => self::PROXMOX_PLAN,
            'wealth_fund' => self::WEALTH_FUND,
            'task_reward' => self::TASK_REWARD,
            'gift_reward' => self::GIFT_REWARD,
            default => throw new InvalidArgumentException("Invalid transaction type: $value"),
        };
    }

    public function prefix(): string
    {
        return match ($this) {
            self::DEPOSIT => 'D',
            self::WITHDRAWAL => 'W',
            self::UPLINE_BONUS => 'RB',
            self::PROXMOX_PLAN => 'PP',
            self::WEALTH_FUND => 'WF',
            self::TASK_REWARD => 'TR',
            self::GIFT_REWARD => 'GR',
        };
    }
    public static function tryFromPrefix(string $prefix): ?UserTransactionType
    {
        return match ($prefix) {
            'D' => self::DEPOSIT,
            'W' => self::WITHDRAWAL,
            'RB' => self::UPLINE_BONUS,
            'PP' => self::PROXMOX_PLAN,
            'WF' => self::WEALTH_FUND,
            'TR' => self::TASK_REWARD,
            'GR' => self::GIFT_REWARD,
            default => null,
        };
    }
    public function label(): string
    {
        return ucwords(str_replace('_', ' ', $this->value));
    }

    public function colorClass(): string
    {
        return match ($this) {
            self::DEPOSIT => 'text-green-600 border-green-600',
            self::WITHDRAWAL => 'text-red-600 border-red-600',
            self::UPLINE_BONUS => 'text-blue-600 border-blue-600',
            self::PROXMOX_PLAN => 'text-purple-600 border-purple-600',
            self::WEALTH_FUND => 'text-yellow-600 border-yellow-600',
            self::TASK_REWARD => 'text-teal-600 border-teal-600',
            self::GIFT_REWARD => 'text-emerald-600 border-emerald-600'
        };
    }
}
