<?php

namespace App\Enums;

enum EscrowTradeStatus: string
{
    case Pending = 'pending';
    case Funded = 'funded';
    case Disputed = 'disputed';
    case Released = 'released';
    case Cancelled = 'cancelled';

    public function isTerminal(): bool
    {
        return in_array($this, [self::Released, self::Cancelled], true);
    }

    public static function allowedTransitions(): array
    {
        return [
            self::Pending->value => [self::Funded->value, self::Cancelled->value, self::Disputed->value],
            self::Funded->value => [self::Released->value, self::Disputed->value, self::Cancelled->value],
            self::Disputed->value => [self::Released->value, self::Cancelled->value],
            self::Released->value => [],
            self::Cancelled->value => [],
        ];
    }
}
