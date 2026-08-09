<?php
declare(strict_types = 1);

use Innmind\Mutable\Toggle;
use Innmind\BlackBox\Set;

return static function() {
    yield test(
        'Toggle',
        static function($assert) {
            $assert->true(Toggle::new()->off());
            $assert->false(Toggle::new()->on());
            $assert->true(Toggle::new(Toggle\State::off)->off());
            $assert->false(Toggle::new(Toggle\State::off)->on());
            $assert->true(Toggle::new(Toggle\State::on)->on());
            $assert->false(Toggle::new(Toggle\State::on)->off());
        },
    );

    yield proof(
        'Toggle flip',
        given(Set::of(...Toggle\State::cases())),
        static function($assert, $default) {
            $toggle = Toggle::new($default);

            $assert->null($toggle());
            $assert->same(
                $default->flip() === Toggle\State::off,
                $toggle->off(),
            );
        },
    );
};
