<?php

namespace Outafrica\Momo;

/**
 * Why a value isn't valid, or can't become valid.
 */
enum Reason: string
{
    case Empty = 'empty';
    case BadCharacters = 'bad_characters';
    case BadLength = 'bad_length';
    case BadFormat = 'bad_format';
    case BadCheckDigits = 'bad_check_digits';
    case InvalidNumber = 'invalid_number';
}
