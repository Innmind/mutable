<?php
declare(strict_types = 1);

namespace Innmind\Mutable;

final class Toggle
{
    private function __construct(
        private Toggle\State $state,
    ) {
    }

    public function __invoke(): void
    {
        $this->state = $this->state->flip();
    }

    public static function new(Toggle\State $default = Toggle\State::off): self
    {
        return new self($default);
    }

    public function on(): bool
    {
        return $this->state === Toggle\State::on;
    }

    public function off(): bool
    {
        return $this->state === Toggle\State::off;
    }
}
