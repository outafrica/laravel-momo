<?php

namespace Outafrica\Momo\Tests;

use ErrorException;
use InvalidArgumentException;
use Outafrica\Momo\Answer;
use Outafrica\Momo\Momo;
use Outafrica\Momo\Reason;
use PHPUnit\Framework\Attributes\Test;
use Random\Engine\Xoshiro256StarStar;
use Random\Randomizer;
use Throwable;

/**
 * Damages inputs at random: what users type, and the codes an app passes. Whatever comes in,
 * nothing fails or warns, answers keep the promises of docs/answers.md, and a code is either
 * answered or refused as a programming mistake. Go and Rust run the same tests.
 *
 * Set FUZZ_SECONDS to run for longer (each test runs that long), and FUZZ_SEED to repeat a run.
 */
class RandomInputTest extends TestCase
{
    private Randomizer $random;

    private int $seed;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed = (int) (getenv('FUZZ_SEED') ?: random_int(1, PHP_INT_MAX));
        $this->random = new Randomizer(new Xoshiro256StarStar($this->seed));
        // Laravel turns every warning into an exception, so a warning here is a failed request there.
        set_error_handler(fn ($level, $message, $file, $line) => (error_reporting() & $level) === 0 ? false : throw new ErrorException($message, 0, $level, $file, $line));
    }

    protected function tearDown(): void
    {
        restore_error_handler();
        parent::tearDown();
    }

    #[Test]
    public function typed_input_never_fails_and_answers_keep_their_promises(): void
    {
        /** @var list<array<string, mixed>> $cases */
        $cases = json_decode((string) file_get_contents(__DIR__.'/../e2e/checks.json'), true);
        $samples = array_values(array_filter($cases, fn (array $case) => ! ($case['error'] ?? false)));
        $momo = new Momo;

        $valid = $this->repeat(function () use ($samples) {
            $case = $this->pick($samples);

            return [$case['service'], $case['journey'], $case['field'], $this->damageText((string) $case['value'])];
        }, function (array $try) use ($momo): bool {
            [$service, $journey, $field, $value] = $try;
            $answer = $momo->check($service, $journey, $field, $value);
            $this->assertPromises($momo->kind($service, $journey, $field)->value, $answer);

            return $answer->valid;
        });
        $this->assertGreaterThan(0, $valid, 'some damaged input is still valid');
    }

    #[Test]
    public function any_code_is_answered_or_refused(): void
    {
        $momo = new Momo;
        $codes = ['KE', 'KEN', 'ke', ' KE ', 'TZ', 'XX', 'KES', 'USD', 'kes', 'send_money', 'pay_bill', 'top_up', 'ke.mpesa', 'ke.tkash', 'phone', 'business', 'account', 'till', '2027-12-19', '2028-02-29', ''];

        $runs = $this->repeat(fn () => array_map(fn () => $this->damageText($this->pick($codes)), range(1, 4)), function (array $try) use ($momo): bool {
            [$a, $b, $c, $d] = $try;
            foreach ([
                fn () => $momo->options($a, $b, $c),
                fn () => $momo->countries($a),
                fn () => $momo->check($a, $b, $c, $d),
                fn () => $momo->stale($a),
            ] as $call) {
                try {
                    $call();
                } catch (InvalidArgumentException) {
                    // A programming mistake, refused as the contract says.
                }
            }

            return true;
        });
        $this->assertGreaterThan(0, $runs);
    }

    /**
     * The promises of docs/answers.md that every answer keeps.
     */
    private function assertPromises(string $kind, Answer $answer): void
    {
        $this->assertTrue(mb_check_encoding($answer->formatted, 'UTF-8'), 'formatted is UTF-8');
        if (in_array($kind, ['name', 'reason'], true)) {
            // Words keep single spaces between them, and none at either end.
            $words = $answer->formatted === '' ? [] : explode(' ', $answer->formatted);
            $this->assertNotContains('', $words, 'words have single spaces between them');
            $this->assertSame(0, preg_match('/[\p{Z}\t\n\x0B\f\r\x{85}]/u', implode('', $words)), 'words have no other spaces');
        } else {
            $this->assertSame(0, preg_match('/[\p{Z}\t\n\x0B\f\r\x{85}]/u', $answer->formatted), 'formatted has no spaces');
        }
        if ($answer->valid) {
            $this->assertTrue($answer->complete && $answer->canComplete, 'valid is complete');
            $this->assertNull($answer->reason, 'valid has no reason');
        } elseif ($answer->reason === null) {
            $this->assertTrue($answer->canComplete && ! $answer->complete, 'no reason only while it can still complete');
        }
        if (! $answer->canComplete) {
            $this->assertNotNull($answer->reason, 'what can\'t complete says why');
        }
        if ($answer->reason === Reason::Empty) {
            $this->assertSame('', $answer->formatted);
        }
        $phone = in_array($kind, ['phone', 'phone_check_digit'], true) || ($kind === 'phone_or_email' && ! str_contains($answer->formatted, '@'));
        $this->assertLessThanOrEqual(1, count($answer->warnings), 'one warning at most');
        if ($answer->warnings !== []) {
            $this->assertTrue($answer->valid && $phone, 'warnings only on valid phone numbers');
        }
        if ($answer->valid && $phone) {
            $this->assertMatchesRegularExpression('/^\+[1-9][0-9]{6,19}\z/', $answer->formatted, 'a valid number is in E.164');
        }
    }

    /**
     * Runs $try on what $make gives, for FUZZ_SECONDS (1 by default), and counts the true answers.
     * A failure prints the input and the seed that repeats the run.
     */
    private function repeat(callable $make, callable $try): int
    {
        $end = microtime(true) + (float) (getenv('FUZZ_SECONDS') ?: 1);
        $runs = $good = 0;
        while (microtime(true) < $end) {
            $input = $make();
            try {
                $good += (int) $try($input);
            } catch (Throwable $e) {
                $this->fail("{$e->getMessage()} at {$e->getFile()}:{$e->getLine()}\nFUZZ_SEED={$this->seed}, input {$runs}: ".substr(var_export($input, true), 0, 400));
            }
            $runs++;
        }
        if (getenv('FUZZ_SECONDS')) {
            fwrite(STDERR, "\n{$this->name()}: ".number_format($runs).' inputs, '.number_format($good)." good, FUZZ_SEED={$this->seed}\n");
        }

        return $good;
    }

    /**
     * Text a user might type: a few characters changed, added or taken out, some of them bytes
     * that aren't UTF-8.
     */
    private function damageText(string $text): string
    {
        $pieces = [' ', '-', '+', '(', ')', '.', '/', "\u{a0}", "\u{2028}", "\t", "\n", "\r\n", '0', '9', '254', '+254', '255', '+255', '256', '+256', '07', 'A', 'z', 'é', 'ß', 'İ', '€', "\u{ff10}", '٣', "\0", "\u{7}", "\u{200b}", '"', "'", '<', '%', '  ', '9999999999'];
        for ($i = $this->random->getInt(0, 4); $i > 0; $i--) {
            $at = $text === '' ? 0 : $this->random->getInt(0, strlen($text));
            $text = match ($this->random->getInt(0, 5)) {
                0 => substr($text, 0, $at),
                1 => substr_replace($text, $this->pick($pieces), $at, 0),
                2 => substr_replace($text, $this->pick($pieces), $at, 1),
                3 => substr_replace($text, '', $at, $this->random->getInt(1, 6)),
                4 => substr_replace($text, $this->random->getBytes(1), $at, 1),
                5 => substr_replace($text, (string) $this->random->getInt(0, 9), $at, 1),
            };
        }

        return $text;
    }

    /**
     * @template T
     *
     * @param  list<T>  $choices
     * @return T
     */
    private function pick(array $choices): mixed
    {
        return $choices[$this->random->getInt(0, count($choices) - 1)];
    }
}
