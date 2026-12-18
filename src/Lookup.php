<?php

namespace Outafrica\Momo;

/**
 * A check the provider offers for a journey. Laravel Momo never calls it.
 */
enum Lookup: string
{
    case NameCheck = 'name_check';
}
