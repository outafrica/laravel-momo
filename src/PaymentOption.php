<?php

namespace Outafrica\Momo;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;

/**
 * A mobile money option that can receive a payment. The same in PHP, Rust and Go: see docs/answers.md.
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class PaymentOption implements Arrayable, JsonSerializable
{
    /**
     * @param  list<Field>  $fields
     * @param  list<Lookup>  $lookups
     */
    public function __construct(
        public string $service,
        public string $serviceName,
        public string $provider,
        public string $country,
        public string $currency,
        public Scope $scope,
        public Journey $journey,
        public string $label,
        public array $fields,
        public array $lookups,
        public Source $source,
    ) {}

    /**
     * @return array{service: string, service_name: string, provider: string, country: string, currency: string, scope: string, journey: string, label: string, fields: list<array{name: string, kind: string, required: bool, label: string, min_length: ?int, max_length: ?int, characters: string}>, lookups: list<string>, source: array{name: string, url: string, date: string}}
     */
    public function toArray(): array
    {
        return [
            'service' => $this->service,
            'service_name' => $this->serviceName,
            'provider' => $this->provider,
            'country' => $this->country,
            'currency' => $this->currency,
            'scope' => $this->scope->value,
            'journey' => $this->journey->value,
            'label' => $this->label,
            'fields' => array_map(fn (Field $field) => $field->toArray(), $this->fields),
            'lookups' => array_map(fn (Lookup $lookup) => $lookup->value, $this->lookups),
            'source' => $this->source->toArray(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
