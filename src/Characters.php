<?php

namespace Outafrica\Momo;

/**
 * Which characters a field allows.
 */
enum Characters: string
{
    case Digits = 'digits';
    case LettersDigits = 'letters_digits';
    case Any = 'any';
}
