<?php

namespace App\Enums;

enum LeadStatus: string
{
    case NEW = 'NEW';
    case VIEWED = 'VIEWED';
    case CONTACTED = 'CONTACTED';

    public function agencyLabel(): string
    {
        return match ($this) {
            self::NEW => 'New',
            self::VIEWED => 'Viewed',
            self::CONTACTED => 'Contacted',
        };
    }

    public function clientLabel(): string
    {
        return match ($this) {
            self::NEW => 'Sent',
            self::VIEWED => 'Viewed',
            self::CONTACTED => 'Contacted',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::NEW => 'bg-sky-100 text-sky-800 border-sky-200',
            self::VIEWED => 'bg-amber-100 text-amber-800 border-amber-200',
            self::CONTACTED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        };
    }
}
