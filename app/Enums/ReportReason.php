<?php

namespace App\Enums;

enum ReportReason: string
{
    case Spam           = 'spam';
    case Inappropriate  = 'inappropriate';
    case Copyright      = 'copyright';
    case Misinformation = 'misinformation';
    case Harassment     = 'harassment';
    case Other          = 'other';

    public function label(): string
    {
        return match($this) {
            self::Spam           => 'Spam or advertising',
            self::Inappropriate  => 'Inappropriate content',
            self::Copyright      => 'Copyright violation',
            self::Misinformation => 'False or misleading information',
            self::Harassment     => 'Harassment or hate speech',
            self::Other          => 'Other',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Spam           => '📢',
            self::Inappropriate  => '🔞',
            self::Copyright      => '©',
            self::Misinformation => '❌',
            self::Harassment     => '⚠️',
            self::Other          => '🚩',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($c) => [$c->value => $c->label()])
            ->toArray();
    }
}
