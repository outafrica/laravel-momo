<?php

namespace Outafrica\Momo;

use RuntimeException;

/**
 * The country files in data/, read once. Go and Rust read copies of the same files.
 *
 * @internal
 */
final class Data
{
    /** @var array<string, array{country: string, services: list<array<string, mixed>>}>|null keyed by alpha-2 code, in order */
    private static ?array $files = null;

    /**
     * Every country's file, keyed by its alpha-2 code, in alphabetical order.
     *
     * @return array<string, array{country: string, services: list<array<string, mixed>>}>
     */
    public static function files(): array
    {
        if (self::$files === null) {
            $files = [];
            foreach (glob(__DIR__.'/../data/*.json') ?: [] as $path) {
                $data = json_decode((string) file_get_contents($path), true);
                if (! is_array($data) || ! is_string($data['country'] ?? null) || ! is_array($data['services'] ?? null)) {
                    throw new RuntimeException("Laravel Momo's data file {$path} can't be read.");
                }
                /** @var array{country: string, services: list<array<string, mixed>>} $data */
                $files[$data['country']] = $data;
            }
            ksort($files);
            self::$files = $files;
        }

        return self::$files;
    }

    /**
     * A service and its country, by the service's code, or null.
     *
     * @return array{0: string, 1: array<string, mixed>}|null
     */
    public static function service(string $code): ?array
    {
        foreach (self::files() as $country => $file) {
            foreach ($file['services'] as $service) {
                if ($service['service'] === $code) {
                    return [$country, $service];
                }
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $journey
     */
    public static function source(array $journey): Source
    {
        /** @var array{name: string, url: string, date: string} $source */
        $source = $journey['source'];

        return new Source($source['name'], $source['url'], $source['date']);
    }

    /**
     * @param  array<string, mixed>  $field
     */
    public static function field(array $field): Field
    {
        return new Field(
            (string) $field['name'],
            Kind::from((string) $field['kind']),
            (bool) $field['required'],
            (string) $field['label'],
            isset($field['min_length']) ? (int) $field['min_length'] : null,
            isset($field['max_length']) ? (int) $field['max_length'] : null,
            Characters::from((string) ($field['characters'] ?? 'any')),
        );
    }
}
