<?php

namespace Outafrica\Momo\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;
use Outafrica\Momo\Journey;
use Outafrica\Momo\Momo;

/**
 * One field of one mobile money option, such as `new Field('ke.mpesa', 'pay_bill', 'business')`.
 * Fails only when the check says the value isn't valid; warnings never fail. Unfinished input
 * isn't valid.
 */
class Field implements ValidationRule
{
    private readonly string $message;

    /**
     * @throws InvalidArgumentException for an unknown service, a journey it hasn't or a field the journey hasn't
     */
    public function __construct(
        private readonly string $service,
        private readonly Journey|string $journey,
        private readonly string $field,
    ) {
        $kind = app(Momo::class)->kind($service, $journey, $field);
        $this->message = 'momo::validation.'.$kind->value;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! app(Momo::class)->check($this->service, $this->journey, $this->field, $value)->valid) {
            $fail($this->message)->translate();
        }
    }
}
