<?php

namespace App\Enums;

enum ThreadStatus: string
{
    case Visible = 'visible';
    case Hidden = 'masque';
    case Locked = 'verrouille';

    public function label(): string
    {
        return match ($this) {
            self::Visible => 'Visible',
            self::Hidden => 'Masqué',
            self::Locked => 'Verrouillé',
        };
    }

    /** @return array<int, self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Visible => [self::Hidden, self::Locked],
            self::Hidden => [self::Visible],
            self::Locked => [self::Visible, self::Hidden],
        };
    }

    public function canBecome(self $to): bool
    {
        return in_array($to, $this->allowedTransitions(), true);
    }
}
