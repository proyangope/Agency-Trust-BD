<?php

namespace App\Enums;

enum UserRole: string
{
    case STUDENT = 'STUDENT';
    case WORKER = 'WORKER';
    case AGENCY = 'AGENCY';
    case ADMIN = 'ADMIN';

    public function label(): string
    {
        return match ($this) {
            self::STUDENT => 'Student (Study Abroad)',
            self::WORKER => 'Migrant Worker (Work Permit)',
            self::AGENCY => 'Agency',
            self::ADMIN => 'Administrator',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::STUDENT => 'Student',
            self::WORKER => 'Worker',
            self::AGENCY => 'Agency',
            self::ADMIN => 'Admin',
        };
    }

    public function isClient(): bool
    {
        return in_array($this, [self::STUDENT, self::WORKER], true);
    }

    /**
     * Roles allowed during public self-registration.
     *
     * @return list<self>
     */
    public static function registerable(): array
    {
        return [self::STUDENT, self::WORKER, self::AGENCY];
    }
}
