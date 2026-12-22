<?php

namespace Outafrica\Momo;

use DateTimeImmutable;
use InvalidArgumentException;
use Outafrica\CountryUtils\Countries;
use Outafrica\CountryUtils\Phone;

/**
 * Mobile money options, and checks of what is typed into their fields. Go and Rust give the same
 * answers. See docs/answers.md.
 */
class Momo
{
    /** Spaces: Unicode's White_Space characters. */
    private const SPACES = '[\p{Z}\t\n\x0B\f\r\x{85}]';

    /** What a phone number may be written with, besides spaces. */
    private const PHONE_SEPARATORS = '\-.()\/';

    /** The longest national number in Google's phone data. */
    private const MAX_PHONE_DIGITS = 17;

    /**
     * The trunk prefixes that aren't 0, from Google's data: e2e/codes.json has the list. The +1
     * countries' 1 is their calling code too, so they are left out.
     */
    private const TRUNK_PREFIXES = ['BY' => '8', 'HU' => '06', 'KZ' => '8', 'MH' => '1', 'RU' => '8', 'TM' => '8'];

    private readonly Countries $countries;

    private readonly Phone $phone;

    public function __construct(?Countries $countries = null)
    {
        $this->countries = $countries ?? new Countries;
        $this->phone = new Phone($this->countries);
    }

    /**
     * Every option that can receive money in the currency, in the country, for the journey.
     *
     * @param  string  $country  an alpha-2 or alpha-3 code
     * @param  string  $currency  an ISO 4217 code
     * @return list<PaymentOption>
     *
     * @throws InvalidArgumentException for an unknown country, currency or journey
     */
    public function options(string $country, string $currency, Journey|string $journey): array
    {
        $found = $this->countries->find($country) ?? throw new InvalidArgumentException("There is no country with the code `{$country}`.");
        $code = strtoupper(trim($currency));
        if ($this->countries->decimalsOf($code) === null) {
            throw new InvalidArgumentException("There is no currency with the code `{$currency}`.");
        }
        $journey = self::journey($journey);

        $options = [];
        foreach (Data::files()[$found->iso2]['services'] ?? [] as $service) {
            /** @var array<string, array<string, mixed>> $journeys */
            $journeys = $service['journeys'];
            /** @var list<string> $currencies */
            $currencies = $service['currencies'];
            if (! isset($journeys[$journey->value]) || ! in_array($code, $currencies, true)) {
                continue;
            }
            $entry = $journeys[$journey->value];
            /** @var list<array<string, mixed>> $fields */
            $fields = $entry['fields'];
            /** @var list<string> $lookups */
            $lookups = $entry['lookups'];
            $options[] = new PaymentOption(
                (string) $service['service'],
                (string) $service['name'],
                (string) $service['provider'],
                $found->iso2,
                $code,
                $code === $found->currencyCode ? Scope::Domestic : Scope::International,
                $journey,
                (string) $entry['label'],
                array_map(Data::field(...), $fields),
                array_map(Lookup::from(...), $lookups),
                Data::source($entry),
            );
        }

        return $options;
    }

    /**
     * The alpha-2 codes of the countries with a service for the journey, in alphabetical order.
     *
     * @return list<string>
     *
     * @throws InvalidArgumentException for an unknown journey
     */
    public function countries(Journey|string $journey): array
    {
        $journey = self::journey($journey);
        $countries = [];
        foreach (Data::files() as $country => $file) {
            foreach ($file['services'] as $service) {
                if (isset($service['journeys'][$journey->value])) {
                    $countries[] = $country;
                    break;
                }
            }
        }

        return $countries;
    }

    /**
     * Checks what was typed into one field of one option.
     *
     * @throws InvalidArgumentException for an unknown service, a journey it hasn't or a field the journey hasn't
     */
    public function check(string $service, Journey|string $journey, string $field, string $value): Answer
    {
        [$country, $entry, $rules, $found] = $this->find($service, $journey, $field);
        $journey = self::journey($journey);
        /** @var list<string> $telcos */
        $telcos = $entry['telcos'];

        $answer = new Answer($service, $journey, $field, false, false, true, '', Data::source($rules));

        $spaces = $found->kind->isPhone() ? '/['.substr(self::SPACES, 1, -1).self::PHONE_SEPARATORS.']+/u' : '/'.self::SPACES.'+/u';
        // Words keep one space between them; codes and numbers lose every space.
        $cleaned = $found->kind->hasWords()
            ? preg_replace($spaces, ' ', $value)
            : preg_replace($spaces, '', $value);
        $cleaned = $cleaned === null ? null : trim($cleaned, ' ');
        if ($cleaned === null) {
            return self::answer($answer, false, false, false, '', Reason::BadCharacters);
        }
        if ($cleaned === '') {
            return $found->required ? self::answer($answer, false, false, true, '', Reason::Empty) : self::answer($answer, true, true, true, '');
        }

        return match ($found->kind) {
            Kind::Phone => $this->phone($answer, $country, $telcos, $cleaned),
            Kind::PhoneCheckDigit => $this->phoneCheckDigit($answer, $country, $telcos, $cleaned),
            Kind::PhoneOrEmail => $this->phoneOrEmail($answer, $country, $telcos, $cleaned),
            default => $this->other($answer, $found, $cleaned),
        };
    }

    /**
     * The journeys whose source was last checked more than a year before the day, in the order of
     * the data files.
     *
     * @param  string|null  $today  YYYY-MM-DD; today if null
     * @return list<array{service: string, journey: string, date: string}>
     *
     * @throws InvalidArgumentException if today isn't a date
     */
    public function stale(?string $today = null): array
    {
        $today ??= date('Y-m-d');
        $day = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $today) === 1 ? DateTimeImmutable::createFromFormat('!Y-m-d', $today) : false;
        if ($day === false || $day->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException("`{$today}` isn't a date written YYYY-MM-DD.");
        }
        // A year before, with 29 February going back to the 28th.
        [$year, $month, $date] = array_map('intval', explode('-', $today));
        $cutoff = sprintf('%04d-%02d-%02d', $year - 1, $month, $month === 2 && $date === 29 ? 28 : $date);

        $stale = [];
        foreach (Data::files() as $file) {
            foreach ($file['services'] as $service) {
                /** @var array<string, array{source: array{date: string}}> $journeys */
                $journeys = $service['journeys'];
                foreach ($journeys as $name => $journey) {
                    if ($journey['source']['date'] < $cutoff) {
                        $stale[] = ['service' => (string) $service['service'], 'journey' => $name, 'date' => $journey['source']['date']];
                    }
                }
            }
        }

        return $stale;
    }

    /**
     * @param  list<Warning>  $warnings
     */
    private static function answer(Answer $base, bool $valid, bool $complete, bool $canComplete, string $formatted, ?Reason $reason = null, array $warnings = []): Answer
    {
        return new Answer($base->service, $base->journey, $base->field, $valid, $complete, $canComplete, $formatted, $base->source, $reason, $warnings);
    }

    /**
     * The kind of a field, for the validation rule's message.
     *
     * @internal
     *
     * @throws InvalidArgumentException for an unknown service, a journey it hasn't or a field the journey hasn't
     */
    public function kind(string $service, Journey|string $journey, string $field): Kind
    {
        return $this->find($service, $journey, $field)[3]->kind;
    }

    /**
     * A service's country and entry, the journey's rules and the field.
     *
     * @return array{0: string, 1: array<string, mixed>, 2: array<string, mixed>, 3: Field}
     *
     * @throws InvalidArgumentException for an unknown service, a journey it hasn't or a field the journey hasn't
     */
    private function find(string $service, Journey|string $journey, string $field): array
    {
        [$country, $entry] = Data::service($service) ?? throw new InvalidArgumentException("There is no mobile money service `{$service}`.");
        $journey = self::journey($journey);
        /** @var array<string, array<string, mixed>> $journeys */
        $journeys = $entry['journeys'];
        $rules = $journeys[$journey->value] ?? throw new InvalidArgumentException("`{$service}` has no `{$journey->value}` journey.");
        /** @var list<array<string, mixed>> $fields */
        $fields = $rules['fields'];
        $found = null;
        foreach ($fields as $candidate) {
            if ($candidate['name'] === $field) {
                $found = Data::field($candidate);
            }
        }
        if ($found === null) {
            throw new InvalidArgumentException("`{$service}` {$journey->value} has no field `{$field}`.");
        }

        return [$country, $entry, $rules, $found];
    }

    private static function journey(Journey|string $journey): Journey
    {
        return $journey instanceof Journey
            ? $journey
            : Journey::tryFrom($journey) ?? throw new InvalidArgumentException("There is no journey `{$journey}`.");
    }

    /**
     * @param  Answer  $answer  the service, journey, field and source to answer for
     * @param  list<string>  $telcos
     */
    private function phone(Answer $answer, string $country, array $telcos, string $cleaned): Answer
    {
        if (preg_match('/^\+?[0-9]*\z/', $cleaned) !== 1) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadCharacters);
        }
        $code = ltrim($this->countries->get($country)->callingCode, '+');
        if ($cleaned[0] === '+') {
            $digits = substr($cleaned, 1);
            if (strlen($digits) < strlen($code)) {
                return str_starts_with($code, $digits)
                    ? self::answer($answer, false, false, true, $cleaned)
                    : self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
            }
            if (! str_starts_with($digits, $code)) {
                return self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
            }
        }

        if (! $this->hasMobileLength($cleaned, $country)) {
            return $this->canGrow($cleaned, $country)
                ? self::answer($answer, false, false, true, $cleaned)
                : self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
        }
        if ($this->phone->isMobile($cleaned, $country)) {
            $carrier = $this->phone->carrier($cleaned, $country, 'en');
            // A service with no telcos, such as AzamPesa, takes numbers of every network.
            $warnings = $telcos !== [] && $carrier !== null && ! in_array($carrier, $telcos, true) ? [Warning::OtherTelco] : [];

            return self::answer($answer, true, true, true, (string) $this->phone->format($cleaned, $country, 'E164'), null, $warnings);
        }
        if ($this->phone->isValid($cleaned, $country)) {
            return self::answer($answer, false, true, $this->canGrow($cleaned, $country), $cleaned, Reason::InvalidNumber);
        }

        $formatted = $this->e164($cleaned, $code, $country);
        if ($formatted === null) {
            return self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
        }
        // Some countries have mobile numbers of several lengths, so an unknown number of a shorter
        // one is more likely half-typed than new.
        if ($this->canGrow($formatted, $country)) {
            return self::answer($answer, false, false, true, $cleaned);
        }
        // Countries can share a calling code, as Kazakhstan and Russia share +7: a number Google
        // gives to the other one is not a new range of this one. A half-typed one stays half-typed.
        $owner = $this->phone->countryOf($formatted);
        if ($owner !== null && $owner !== $country) {
            return self::answer($answer, false, false, false, $cleaned, Reason::InvalidNumber);
        }

        return self::answer($answer, true, true, true, $formatted, null, [Warning::UnknownPrefix]);
    }

    /**
     * A phone number, or one with a check digit after it. Nothing says how the digit is worked out,
     * so any digit is right.
     *
     * @param  Answer  $answer  the service, journey, field and source to answer for
     * @param  list<string>  $telcos
     */
    private function phoneCheckDigit(Answer $answer, string $country, array $telcos, string $cleaned): Answer
    {
        $whole = $this->phone($answer, $country, $telcos, $cleaned);
        if ($whole->valid || preg_match('/[0-9]\z/', $cleaned) !== 1) {
            return $whole;
        }
        $rest = substr($cleaned, 0, -1);
        $phone = $rest === '' ? $whole : $this->phone($answer, $country, $telcos, $rest);

        return $phone->valid
            ? self::answer($answer, true, true, true, $phone->formatted.substr($cleaned, -1), null, $phone->warnings)
            : $whole;
    }

    /**
     * A phone number, or an email address. Without an @ it can still be either: what a phone number
     * can't hold is the start of an email address.
     *
     * @param  Answer  $answer  the service, journey, field and source to answer for
     * @param  list<string>  $telcos
     */
    private function phoneOrEmail(Answer $answer, string $country, array $telcos, string $cleaned): Answer
    {
        $email = $this->email($answer, $cleaned);
        $number = (string) preg_replace('/['.self::PHONE_SEPARATORS.']+/', '', $cleaned);
        if ($number === '' || str_contains($cleaned, '@')) {
            return $email;
        }
        $phone = $this->phone($answer, $country, $telcos, $number);
        if ($phone->reason === Reason::BadCharacters) {
            return $email;
        }

        return self::answer($answer, $phone->valid, $phone->complete, $phone->canComplete || $email->canComplete, $phone->formatted, $phone->reason, $phone->warnings);
    }

    /**
     * An email address as people have them: plain letters, digits and a few signs, an @, and a
     * domain with a dot. See docs/answers.md.
     *
     * @param  Answer  $answer  the service, journey, field and source to answer for
     */
    private function email(Answer $answer, string $cleaned): Answer
    {
        $halves = explode('@', $cleaned, 2);
        $local = $halves[0];
        $domain = $halves[1] ?? null;
        if (preg_match('/^[A-Za-z0-9.!#$%&\'*+\/=?^_`{|}~-]*\z/', $local) !== 1 || preg_match('/^[A-Za-z0-9.-]*\z/', $domain ?? '') !== 1) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadCharacters);
        }
        $parts = explode('.', $domain ?? '');
        if (strlen($cleaned) > 254 || strlen($local) > 64 || max(array_map('strlen', $parts)) > 63) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadLength);
        }
        $last = array_pop($parts);
        $badLocal = str_starts_with($local, '.') || str_contains($local, '..') || ($domain !== null && ($local === '' || str_ends_with($local, '.')));
        $badParts = array_filter($parts, fn (string $part) => $part === '' || $part[0] === '-' || str_ends_with($part, '-'));
        if ($badLocal || $badParts !== [] || str_starts_with($last, '-')) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadFormat);
        }
        $done = $parts !== [] && strlen($last) > 1 && ! str_ends_with($last, '-') && ! ctype_digit($last);

        return self::answer($answer, $done, $done, true, $cleaned);
    }

    /**
     * Whether the number has the length of the country's mobile numbers. Google's data allows short
     * South African ones, but ICASA, the regulator, gives every number 10 digits, counting the
     * trunk 0: see docs/data-sources.md.
     */
    private function hasMobileLength(string $cleaned, string $country): bool
    {
        return $this->phone->hasMobileLength($cleaned, $country)
            && ($country !== 'ZA' || preg_match('/^(0|\+?270?)?[1-9][0-9]{8}\z/', $cleaned) === 1);
    }

    /**
     * Whether more digits could give the length of the country's mobile numbers. It tries 1s:
     * the Rust port reads a number of 0s differently from PHP's and Go's.
     */
    private function canGrow(string $cleaned, string $country): bool
    {
        for ($more = 1; strlen($cleaned) + $more <= self::MAX_PHONE_DIGITS + 4; $more++) {
            if ($this->hasMobileLength($cleaned.str_repeat('1', $more), $country)) {
                return true;
            }
        }

        return false;
    }

    /**
     * A number of mobile length that Google's data doesn't know, in E.164: the national number is
     * what follows the calling code or the trunk prefix, mostly 0 but 8 in Kazakhstan. In countries
     * such as Côte d'Ivoire the leading 0 is part of the number: without it, what is left hasn't the
     * length of a mobile number. Null when no way of writing it has that length, as when Google's
     * data read an international prefix such as 00 that this doesn't.
     */
    private function e164(string $cleaned, string $code, string $country): ?string
    {
        if ($cleaned[0] === '+') {
            return $cleaned;
        }
        $trunk = self::TRUNK_PREFIXES[$country] ?? '0';
        $national = substr($cleaned, strlen($trunk));
        if (str_starts_with($cleaned, $trunk) && $this->hasMobileLength('+'.$code.$national, $country)) {
            return '+'.$code.$national;
        }
        $rest = substr($cleaned, strlen($code));
        if (str_starts_with($cleaned, $code) && $rest !== '' && $this->hasMobileLength('+'.$code.$rest, $country)) {
            return '+'.$cleaned;
        }

        return $this->hasMobileLength('+'.$code.$cleaned, $country) ? '+'.$code.$cleaned : null;
    }

    /**
     * @param  Answer  $answer  the service, journey, field and source to answer for
     */
    private function other(Answer $answer, Field $field, string $cleaned): Answer
    {
        $allowed = match ($field->characters) {
            Characters::Digits => preg_match('/^[0-9]*\z/', $cleaned) === 1,
            Characters::LettersDigits => preg_match('/^[A-Za-z0-9]*\z/', $cleaned) === 1,
            Characters::Any => preg_match('/\p{Cc}/u', $cleaned) === 0,
        };
        if (! $allowed) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadCharacters);
        }
        $length = mb_strlen($cleaned, 'UTF-8');
        if ($field->maxLength !== null && $length > $field->maxLength) {
            return self::answer($answer, false, false, false, $cleaned, Reason::BadLength);
        }
        if ($field->minLength !== null && $length < $field->minLength) {
            return self::answer($answer, false, false, true, $cleaned);
        }

        return self::answer($answer, true, true, true, $cleaned);
    }
}
