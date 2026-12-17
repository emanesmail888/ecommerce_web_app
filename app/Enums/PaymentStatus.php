<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return __(ucfirst($this->value));
    }

    public function badge(): string
    {
        return match ($this) {
            self::Paid => 'success',
            self::Unpaid => 'secondary',
            self::Failed => 'danger',
            self::Refunded => 'dark',
        };
    }
}
