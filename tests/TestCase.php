<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function assertSameIgnoringKeyOrder(mixed $expected, mixed $actual): void
    {
        $this->assertSame($this->sortKeysRecursively($expected), $this->sortKeysRecursively($actual));
    }

    private function sortKeysRecursively(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        ksort($value);

        return array_map(fn ($item) => $this->sortKeysRecursively($item), $value);
    }
}
