<?php

namespace Outafrica\Momo\Tests;

use Outafrica\CountryUtils\Countries;
use PHPUnit\Framework\Attributes\Test;

/**
 * The checks of docs/data-file.md, on every file in data/. Go and Rust make the same checks on
 * their copies.
 */
class DataFilesTest extends TestCase
{
    private const SERVICE_KEYS = ['service', 'name', 'provider', 'telcos', 'currencies', 'journeys'];

    private const JOURNEY_KEYS = ['label', 'fields', 'lookups', 'source'];

    private const FIELD_KEYS = ['name', 'kind', 'required', 'label', 'min_length', 'max_length', 'characters'];

    private const PHONE_ONLY = ['top_up', 'pay_business_phone'];

    /** @var array<string, list<string>> */
    private array $codes;

    protected function setUp(): void
    {
        parent::setUp();
        $this->codes = json_decode((string) file_get_contents(__DIR__.'/../e2e/codes.json'), true);
    }

    #[Test]
    public function every_data_file_is_well_formed_and_sourced(): void
    {
        $files = glob(__DIR__.'/../data/*.json') ?: [];
        $this->assertNotEmpty($files);
        $services = [];

        foreach ($files as $path) {
            $data = json_decode((string) file_get_contents($path), true);
            $this->assertIsArray($data, basename($path));
            $this->assertSame([], $this->problems($data, basename($path), $services), basename($path));
        }
    }

    #[Test]
    public function a_broken_file_gives_the_shared_problems(): void
    {
        $data = json_decode((string) file_get_contents(__DIR__.'/../e2e/bad-data/ke.json'), true);
        $want = json_decode((string) file_get_contents(__DIR__.'/../e2e/bad-data/problems.json'), true);
        $services = [];

        $this->assertSame($want, $this->problems($data, 'ke.json', $services));
    }

    /**
     * What's wrong with a data file, as one line per problem.
     *
     * @param  array<mixed>  $data
     * @param  array<string, true>  $services  service codes seen in earlier files
     * @return list<string>
     */
    private function problems(array $data, string $file, array &$services): array
    {
        $problems = [];
        $country = is_string($data['country'] ?? null) ? $data['country'] : '';
        $countries = new Countries;

        if (array_keys($data) !== ['country', 'services']) {
            $problems[] = 'keys '.implode(', ', array_keys($data)).', want country, services';
        }
        if ($countries->find($country)?->iso2 !== $country) {
            $problems[] = "unknown country {$country}";
        }
        if ($file !== strtolower($country).'.json') {
            $problems[] = "the file for {$country} is {$file}";
        }

        foreach ((array) ($data['services'] ?? []) as $service) {
            $code = (string) ($service['service'] ?? '');
            if (array_keys($service) !== self::SERVICE_KEYS) {
                $problems[] = "{$code}: keys ".implode(', ', array_keys($service));
            }
            if (! preg_match('/^'.preg_quote(strtolower($country), '/').'\.[a-z0-9_]+$/', $code)) {
                $problems[] = "{$code}: a service code is the country, a dot and a name";
            }
            if (isset($services[$code])) {
                $problems[] = "{$code}: repeated";
            }
            $services[$code] = true;
            foreach (['name', 'provider'] as $key) {
                if (! is_string($service[$key] ?? null) || $service[$key] === '') {
                    $problems[] = "{$code}: no {$key}";
                }
            }
            foreach ((array) ($service['telcos'] ?? []) as $telco) {
                if (! is_string($telco) || $telco === '') {
                    $problems[] = "{$code}: a telco isn't a name";
                }
            }
            if (($service['currencies'] ?? []) === []) {
                $problems[] = "{$code}: no currency";
            }
            foreach ((array) ($service['currencies'] ?? []) as $currency) {
                if (! is_string($currency) || $countries->decimalsOf($currency) === null || $currency !== strtoupper($currency)) {
                    $problems[] = "{$code}: unknown currency {$currency}";
                }
            }
            if (($service['journeys'] ?? []) === []) {
                $problems[] = "{$code}: no journey";
            }
            foreach ((array) ($service['journeys'] ?? []) as $name => $journey) {
                array_push($problems, ...$this->journeyProblems("{$code} {$name}", (string) $name, (array) $journey));
            }
        }

        return $problems;
    }

    /**
     * @param  array<mixed>  $journey
     * @return list<string>
     */
    private function journeyProblems(string $at, string $name, array $journey): array
    {
        $problems = [];
        if (! in_array($name, $this->codes['journeys'], true)) {
            $problems[] = "{$at}: unknown journey";
        }
        if (array_keys($journey) !== self::JOURNEY_KEYS) {
            $problems[] = "{$at}: keys ".implode(', ', array_keys($journey));
        }
        if (! is_string($journey['label'] ?? null) || $journey['label'] === '') {
            $problems[] = "{$at}: no label";
        }
        foreach ((array) ($journey['lookups'] ?? []) as $lookup) {
            if (! in_array($lookup, $this->codes['lookups'], true)) {
                $problems[] = "{$at}: unknown lookup {$lookup}";
            }
        }

        $fields = (array) ($journey['fields'] ?? []);
        if ($fields === []) {
            $problems[] = "{$at}: no field";
        }
        if (in_array($name, self::PHONE_ONLY, true) && (count($fields) !== 1 || ($fields[0]['kind'] ?? null) !== 'phone')) {
            $problems[] = "{$at}: {$name} has one phone field";
        }
        if ($name === 'buy_goods' && ($journey['label'] ?? null) !== 'Buy Goods') {
            $problems[] = "{$at}: buy_goods is labelled Buy Goods";
        }
        $names = [];
        foreach ($fields as $field) {
            $field = (array) $field;
            $fieldName = (string) ($field['name'] ?? '');
            if (isset($names[$fieldName])) {
                $problems[] = "{$at}: field {$fieldName} twice";
            }
            $names[$fieldName] = true;
            array_push($problems, ...$this->fieldProblems("{$at} {$fieldName}", $field));
        }

        $source = (array) ($journey['source'] ?? []);
        if (array_keys($source) !== ['name', 'url', 'date']) {
            $problems[] = "{$at}: source keys ".implode(', ', array_keys($source)).', want name, url, date';
        }
        if (! is_string($source['name'] ?? null) || $source['name'] === '') {
            $problems[] = "{$at}: source has no name";
        }
        if (! is_string($source['url'] ?? null) || ! str_starts_with($source['url'], 'https://')) {
            $problems[] = "{$at}: source url must be https";
        }
        $date = is_string($source['date'] ?? null) ? $source['date'] : '';
        $day = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($day === false || $day->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
            $problems[] = "{$at}: source date \"{$date}\" is not a real day in the past";
        }

        return $problems;
    }

    /**
     * @param  array<mixed>  $field
     * @return list<string>
     */
    private function fieldProblems(string $at, array $field): array
    {
        $problems = [];
        $keys = array_keys($field);
        if (array_slice($keys, 0, 4) !== ['name', 'kind', 'required', 'label'] || array_diff($keys, self::FIELD_KEYS) !== []) {
            $problems[] = "{$at}: keys ".implode(', ', $keys);
        }
        if (! is_string($field['name'] ?? null) || ! preg_match('/^[a-z][a-z0-9_]*$/', $field['name'])) {
            $problems[] = "{$at}: a field name is small letters, digits and _";
        }
        if (! in_array($field['kind'] ?? null, $this->codes['kinds'], true)) {
            $problems[] = "{$at}: unknown kind";
        }
        if (! is_bool($field['required'] ?? null)) {
            $problems[] = "{$at}: required is true or false";
        }
        if (! is_string($field['label'] ?? null) || $field['label'] === '') {
            $problems[] = "{$at}: no label";
        }
        if (in_array($field['kind'] ?? null, ['phone', 'phone_check_digit', 'phone_or_email'], true) && array_intersect($keys, ['min_length', 'max_length', 'characters']) !== []) {
            $problems[] = "{$at}: a phone field's rules are the country's";
        }
        foreach (['min_length', 'max_length'] as $key) {
            if (array_key_exists($key, $field) && (! is_int($field[$key]) || $field[$key] < 1)) {
                $problems[] = "{$at}: {$key} is a whole number from 1";
            }
        }
        if (is_int($field['min_length'] ?? null) && is_int($field['max_length'] ?? null) && $field['min_length'] > $field['max_length']) {
            $problems[] = "{$at}: min_length is over max_length";
        }
        if (array_key_exists('characters', $field) && ! in_array($field['characters'], $this->codes['characters'], true)) {
            $problems[] = "{$at}: unknown characters";
        }

        return $problems;
    }
}
