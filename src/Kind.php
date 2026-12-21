<?php

namespace Outafrica\Momo;

/**
 * What a field holds.
 */
enum Kind: string
{
    case Phone = 'phone';
    /** A mobile number that may end with one more digit, the account's check digit. */
    case PhoneCheckDigit = 'phone_check_digit';
    /** A mobile number or an email address, whichever the account is under. */
    case PhoneOrEmail = 'phone_or_email';
    case BusinessNumber = 'business_number';
    case TillNumber = 'till_number';
    case AccountReference = 'account_reference';
    case Name = 'name';
    case Reason = 'reason';

    /**
     * Whether the field holds a mobile number, with or without a check digit after it.
     */
    public function isPhone(): bool
    {
        return $this === self::Phone || $this === self::PhoneCheckDigit;
    }

    /**
     * Whether the field holds words, whose single spaces are kept, rather than a code or number.
     */
    public function hasWords(): bool
    {
        return $this === self::Name || $this === self::Reason;
    }
}
