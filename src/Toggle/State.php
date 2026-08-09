<?php
declare(strict_types = 1);

namespace Innmind\Mutable\Toggle;

/**
 * @psalm-immutable
 */
enum State
{
    case on;
    case off;

    public function flip(): self
    {
        return match ($this) {
            self::on => self::off,
            self::off => self::on,
        };
    }
}
