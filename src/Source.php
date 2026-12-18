<?php

namespace Outafrica\Momo;

/**
 * Where an entry comes from, and the day it was last checked against it (YYYY-MM-DD).
 */
final readonly class Source
{
    public function __construct(
        public string $name,
        public string $url,
        public string $date,
    ) {}

    /**
     * @return array{name: string, url: string, date: string}
     */
    public function toArray(): array
    {
        return ['name' => $this->name, 'url' => $this->url, 'date' => $this->date];
    }
}
