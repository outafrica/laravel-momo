<?php

namespace Outafrica\Momo;

/**
 * One thing the user types for an option. See docs/answers.md.
 */
final readonly class Field
{
    public function __construct(
        public string $name,
        public Kind $kind,
        public bool $required,
        public string $label,
        public ?int $minLength = null,
        public ?int $maxLength = null,
        public Characters $characters = Characters::Any,
    ) {}

    /**
     * @return array{name: string, kind: string, required: bool, label: string, min_length: ?int, max_length: ?int, characters: string}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'kind' => $this->kind->value,
            'required' => $this->required,
            'label' => $this->label,
            'min_length' => $this->minLength,
            'max_length' => $this->maxLength,
            'characters' => $this->characters->value,
        ];
    }
}
