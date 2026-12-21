<?php

namespace Outafrica\Momo\Tests;

use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use Outafrica\Momo\Facades\Momo;
use Outafrica\Momo\Journey;
use Outafrica\Momo\Rules\Field;
use PHPUnit\Framework\Attributes\Test;

class LaravelTest extends TestCase
{
    #[Test]
    public function the_facade_answers(): void
    {
        $this->assertSame(['ke.mpesa', 'ke.tkash'], array_map(fn ($option) => $option->service, Momo::options('KE', 'KES', Journey::PayBill)));
        $this->assertSame(['KE'], Momo::countries('top_up'));
        $this->assertTrue(Momo::check('ke.mpesa', 'send_money', 'phone', '0712 345678')->valid);
    }

    #[Test]
    public function the_rule_fails_only_when_not_valid(): void
    {
        $rules = ['phone' => 'momo:ke.mpesa,send_money,phone', 'business' => 'momo:ke.mpesa,pay_bill,business'];

        $this->assertTrue(Validator::make(['phone' => '0733 123456', 'business' => '888880'], $rules)->passes(), 'a warning never fails');
        $this->assertTrue(Validator::make(['phone' => '0190 123456', 'business' => '888 880'], $rules)->passes(), 'an unknown range never fails');

        $validator = Validator::make(['phone' => '020 2012345', 'business' => '88888O'], $rules);
        $this->assertFalse($validator->passes());
        $this->assertSame([
            'phone' => ['The phone must be a valid mobile number.'],
            'business' => ['The business must be a valid business number.'],
        ], $validator->errors()->toArray());

        $this->assertFalse(Validator::make(['phone' => '0712'], ['phone' => 'momo:ke.mpesa,send_money,phone'])->passes(), 'unfinished');
        $this->assertFalse(Validator::make(['phone' => ['0712345678']], ['phone' => 'momo:ke.mpesa,send_money,phone'])->passes(), 'not text');
    }

    #[Test]
    public function the_rule_object_works_the_same(): void
    {
        $rule = ['till' => [new Field('ke.mpesa', Journey::BuyGoods, 'till')]];

        $this->assertTrue(Validator::make(['till' => '123456'], $rule)->passes());
        $validator = Validator::make(['till' => '12-34'], $rule);
        $this->assertFalse($validator->passes());
        $this->assertSame(['till' => ['The till must be a valid till number.']], $validator->errors()->toArray());
    }

    #[Test]
    public function a_rule_for_a_field_that_doesnt_exist_is_a_mistake(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Field('ke.airtel_money', 'pay_bill', 'business');
    }

    #[Test]
    public function a_string_rule_for_a_field_that_doesnt_exist_is_a_mistake(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Validator::make(['x' => '1'], ['x' => 'momo:ke.mpesa,pay_bill'])->passes();
    }

    #[Test]
    public function the_report_lists_stale_entries_and_never_fails(): void
    {
        $this->artisan('momo:report', ['--today' => '2026-12-18'])
            ->expectsOutputToContain('Every entry was checked against its source within the last year.')
            ->assertSuccessful();
        $this->artisan('momo:report', ['--today' => '2028-01-01'])
            ->expectsOutputToContain('238 entries were last checked over a year ago.')
            ->assertSuccessful();
    }
}
