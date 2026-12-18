<?php

namespace Outafrica\Momo;

/**
 * Whether an option's currency is the country's own (domestic) or a foreign one a wallet there holds.
 */
enum Scope: string
{
    case Domestic = 'domestic';
    case International = 'international';
}
