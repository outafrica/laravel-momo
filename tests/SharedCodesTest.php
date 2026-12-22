<?php

namespace Outafrica\Momo\Tests;

use libphonenumber\PhoneNumberUtil;
use Outafrica\Momo\Answer;
use Outafrica\Momo\Characters;
use Outafrica\Momo\Field;
use Outafrica\Momo\Journey;
use Outafrica\Momo\Kind;
use Outafrica\Momo\Lookup;
use Outafrica\Momo\Momo;
use Outafrica\Momo\PaymentOption;
use Outafrica\Momo\Reason;
use Outafrica\Momo\Scope;
use Outafrica\Momo\Source;
use Outafrica\Momo\Warning;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClassConstant;

/**
 * e2e/codes.json, which Rust and Go must match too.
 */
class SharedCodesTest extends TestCase
{
    /** @var array<string, list<string>> */
    private array $codes;

    protected function setUp(): void
    {
        parent::setUp();
        $this->codes = json_decode((string) file_get_contents(__DIR__.'/../e2e/codes.json'), true);
    }

    #[Test]
    public function it_knows_exactly_the_shared_codes(): void
    {
        $this->assertSame($this->codes['journeys'], array_column(Journey::cases(), 'value'));
        $this->assertSame($this->codes['scopes'], array_column(Scope::cases(), 'value'));
        $this->assertSame($this->codes['kinds'], array_column(Kind::cases(), 'value'));
        $this->assertSame($this->codes['characters'], array_column(Characters::cases(), 'value'));
        $this->assertSame($this->codes['lookups'], array_column(Lookup::cases(), 'value'));
        $this->assertSame($this->codes['reasons'], array_column(Reason::cases(), 'value'));
        $this->assertSame($this->codes['warnings'], array_column(Warning::cases(), 'value'));
    }

    #[Test]
    public function its_trunk_prefixes_are_googles(): void
    {
        $util = PhoneNumberUtil::getInstance();
        $google = [];
        foreach ($util->getSupportedRegions() as $region) {
            $prefix = (string) $util->getMetadataForRegion($region)?->getNationalPrefix();
            // The +1 countries' 1 is their calling code too.
            if ($prefix !== '' && $prefix !== '0' && $prefix !== (string) $util->getCountryCodeForRegion($region)) {
                $google[] = "{$region} {$prefix}";
            }
        }
        sort($google);
        /** @var array<string, string> $ours */
        $ours = (new ReflectionClassConstant(Momo::class, 'TRUNK_PREFIXES'))->getValue();

        $this->assertSame($google, $this->codes['trunk_prefixes']);
        $this->assertSame($google, array_map(fn (string $country, string $prefix) => "{$country} {$prefix}", array_keys($ours), $ours));
    }

    #[Test]
    public function an_option_has_exactly_the_shared_fields(): void
    {
        $option = new PaymentOption(
            service: 'ke.mpesa',
            serviceName: 'M-PESA',
            provider: 'Safaricom',
            country: 'KE',
            currency: 'KES',
            scope: Scope::Domestic,
            journey: Journey::PayBill,
            label: 'Lipa na M-PESA Pay Bill',
            fields: [new Field('business', Kind::BusinessNumber, true, 'Business number', 5, 7, Characters::Digits)],
            lookups: [Lookup::NameCheck],
            source: new Source('A page', 'https://example.com', '2026-12-18'),
        );

        $array = $option->toArray();

        $this->assertSame($this->codes['option'], array_keys($array));
        $this->assertSame($this->codes['field'], array_keys($array['fields'][0]));
        $this->assertSame($this->codes['source'], array_keys($array['source']));
        $this->assertSame('domestic', $array['scope']);
        $this->assertSame('pay_bill', $array['journey']);
        $this->assertSame('business_number', $array['fields'][0]['kind']);
        $this->assertSame('digits', $array['fields'][0]['characters']);
        $this->assertSame(['name_check'], $array['lookups']);
        $this->assertSame($array, json_decode((string) json_encode($option), true));
    }

    #[Test]
    public function an_answer_has_exactly_the_shared_fields(): void
    {
        $answer = new Answer(
            service: 'ke.mpesa',
            journey: Journey::SendMoney,
            field: 'phone',
            valid: true,
            complete: true,
            canComplete: true,
            formatted: '+254712345678',
            source: new Source('A page', 'https://example.com', '2026-12-18'),
            warnings: [Warning::OtherTelco],
        );

        $array = $answer->toArray();

        $this->assertSame($this->codes['answer'], array_keys($array));
        $this->assertSame($this->codes['source'], array_keys($array['source']));
        $this->assertSame('send_money', $array['journey']);
        $this->assertSame(['other_telco'], $array['warnings']);
        $this->assertNull($array['reason']);
        $this->assertSame($array, json_decode((string) json_encode($answer), true));
    }
}
