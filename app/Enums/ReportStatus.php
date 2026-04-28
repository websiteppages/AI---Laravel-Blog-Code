<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Pending   = 'pending';
    case Reviewed  = 'reviewed';
    case Dismissed = 'dismissed';
    case Actioned  = 'actioned';

    public function label(): string
    {
        return match($this) {
            self::Pending   => 'Pending',
            self::Reviewed  => 'Reviewed',
            self::Dismissed => 'Dismissed',
            self::Actioned  => 'Actioned',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Pending   => 'bg-amber-pale text-amber',
            self::Reviewed  => 'bg-blue-50 text-blue-700',
            self::Dismissed => 'bg-gray-100 text-gray-500',
            self::Actioned  => 'bg-green-50 text-green-700',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
