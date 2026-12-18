<?php

namespace Outafrica\Momo\Tests;

use InvalidArgumentException;
use Outafrica\Momo\Momo;
use Outafrica\Momo\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * The cases in e2e/, which Go and Rust answer too.
 */
class SharedCasesTest extends TestCase
{
    /**
     * @return array<string, array{array<string, mixed>}>
     */
    private static function cases(string $file): array
    {
        /** @var list<array<string, mixed>> $cases */
        $cases = json_decode((string) file_get_contents(__DIR__."/../e2e/{$file}.json"), true);
        $named = [];
        foreach ($cases as $i => $case) {
            $named[sprintf('%s %d: %s', $file, $i, json_encode(array_diff_key($case, ['why' => 0, 'options' => 0])))] = [$case];
        }

        return $named;
    }

    public static function optionsCases(): array
    {
        return self::cases('options');
    }

    public static function countriesCases(): array
    {
        return self::cases('countries');
    }

    public static function staleCases(): array
    {
        return self::cases('stale');
    }

    public static function checksCases(): array
    {
        return self::cases('checks');
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('optionsCases')]
    public function options_list_the_shared_cases(array $case): void
    {
        $momo = new Momo;
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $options = $momo->options($case['country'], $case['currency'], $case['journey']);

        if (array_key_exists('options', $case)) {
            $this->assertSame($case['options'], json_decode((string) json_encode($options), true));
        } else {
            $this->assertSame($case['services'], array_map(fn (PaymentOption $option) => $option->service, $options));
        }
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('countriesCases')]
    public function countries_list_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $countries = (new Momo)->countries($case['journey']);
        $this->assertSame($case['countries'], $countries);
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('staleCases')]
    public function stale_lists_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $stale = (new Momo)->stale($case['today']);
        $this->assertSame($case['stale'], $stale);
    }

    /** @param array<string, mixed> $case */
    #[Test]
    #[DataProvider('checksCases')]
    public function checks_answer_the_shared_cases(array $case): void
    {
        if ($case['error'] ?? false) {
            $this->expectException(InvalidArgumentException::class);
        }
        $answer = (new Momo)->check($case['service'], $case['journey'], $case['field'], $case['value'])->toArray();

        $want = array_diff_key($case, ['value' => 0, 'why' => 0]) + ['reason' => null, 'warnings' => []];
        $got = array_intersect_key($answer, $want);
        ksort($want);
        ksort($got);
        $this->assertSame($want, $got);
    }
}
