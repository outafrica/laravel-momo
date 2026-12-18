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
}
