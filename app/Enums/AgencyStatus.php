<?php

namespace App\Enums;

enum AgencyStatus: string
{
    case PENDING = 'PENDING';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
    case SUSPENDED = 'SUSPENDED';
    case BLACKLISTED = 'BLACKLISTED';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending Verification',
            self::APPROVED => 'Approved & Verified',
            self::REJECTED => 'Rejected',
            self::SUSPENDED => 'Suspended',
            self::BLACKLISTED => 'Blacklisted',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-100 text-amber-800 border-amber-200',
            self::APPROVED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::REJECTED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::SUSPENDED => 'bg-orange-100 text-orange-800 border-orange-200',
            self::BLACKLISTED => 'bg-red-900 text-white border-red-950',
        };
    }
}
