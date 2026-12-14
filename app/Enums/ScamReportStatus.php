<?php

namespace App\Enums;

enum ScamReportStatus: string
{
    case PENDING = 'PENDING';
    case REVIEWED = 'REVIEWED';
    case ACTION_TAKEN = 'ACTION_TAKEN';
    case DISMISSED = 'DISMISSED';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending Review',
            self::REVIEWED => 'Under Investigation',
            self::ACTION_TAKEN => 'Action Taken',
            self::DISMISSED => 'Dismissed',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-100 text-amber-800 border-amber-200',
            self::REVIEWED => 'bg-sky-100 text-sky-800 border-sky-200',
            self::ACTION_TAKEN => 'bg-rose-100 text-rose-800 border-rose-200',
            self::DISMISSED => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
