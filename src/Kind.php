<?php

namespace Outafrica\Momo;

/**
 * What a field holds.
 */
enum Kind: string
{
    case Phone = 'phone';
    case BusinessNumber = 'business_number';
    case TillNumber = 'till_number';
    case AccountReference = 'account_reference';
    case Name = 'name';
    case Reason = 'reason';

    /**
     * Whether the field holds words, whose single spaces are kept, rather than a code or number.
     */
    public function hasWords(): bool
    {
        return $this === self::Name || $this === self::Reason;
    }
}
