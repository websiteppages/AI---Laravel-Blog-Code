<?php

namespace App\Enums;

enum UserRole: string
{
    case Owner     = 'owner';
    case Admin     = 'admin';
    case Developer = 'developer';
    case Editor    = 'editor';
    case Author    = 'author';
    case Moderator = 'moderator';
    case Reader    = 'reader';

    public function label(): string
    {
        return match($this) {
            self::Owner     => 'Owner',
            self::Admin     => 'Administrator',
            self::Developer => 'Developer',
            self::Editor    => 'Editor',
            self::Author    => 'Author',
            self::Moderator => 'Moderator',
            self::Reader    => 'Reader',
        };
    }

    public function canAccessDashboard(): bool
    {
        return in_array($this, [
            self::Owner, self::Admin, self::Developer,
            self::Editor, self::Author, self::Moderator,
        ]);
    }

    public function canManagePosts(): bool
    {
        return in_array($this, [
            self::Owner, self::Admin, self::Developer,
            self::Editor, self::Author,
        ]);
    }

    public function canManageAnyPost(): bool
    {
        return in_array($this, [
            self::Owner, self::Admin, self::Editor,
        ]);
    }

    public function canPublish(): bool
    {
        return in_array($this, [
            self::Owner, self::Admin, self::Editor,
        ]);
    }

    public function isProtected(): bool
    {
        return in_array($this, [self::Owner, self::Admin, self::Reader]);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($c) => [$c->value => $c->label()])
            ->toArray();
    }
}
