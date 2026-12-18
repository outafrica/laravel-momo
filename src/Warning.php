<?php

namespace Outafrica\Momo;

/**
 * Something to tell the user without stopping them.
 */
enum Warning: string
{
    case OtherTelco = 'other_telco';
    case UnknownPrefix = 'unknown_prefix';
}
