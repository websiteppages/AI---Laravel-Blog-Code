<?php

namespace App\Enums;

enum PostStatus: string
{
    case Draft     = 'draft';
    case Published = 'published';
    case Scheduled = 'scheduled';
    case Archived  = 'archived';

    public function label(): string
    {
        return match($this) {
            self::Draft     => 'Draft',
            self::Published => 'Published',
            self::Scheduled => 'Scheduled',
            self::Archived  => 'Archived',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Draft     => 'gray',
            self::Published => 'green',
            self::Scheduled => 'blue',
            self::Archived  => 'red',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Draft     => 'status-draft',
            self::Published => 'status-published',
            self::Scheduled => 'status-scheduled',
            self::Archived  => 'status-archived',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::Published;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}
