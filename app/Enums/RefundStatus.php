<?php

namespace App\Enums;

enum RefundStatus: string
{
    case Requested = 'requested';
    case Processing = 'processing';
    case Processed = 'processed';
    case Failed = 'failed';
    case Rejected = 'rejected';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /**
     * Whether this refund still counts against the amount that can be refunded.
     */
    public function isOpen(): bool
    {
        return in_array($this, [self::Requested, self::Processing], true);
    }
}
