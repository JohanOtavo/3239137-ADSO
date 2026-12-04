<?php

declare(strict_types=1);

namespace Tests\Unit\Adapters;

use App\Adapters\System\SystemClock;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class SystemClockTest extends TestCase
{
    public function test_it_returns_the_configured_local_demo_instant(): void
    {
        $clock = new SystemClock('2026-11-10T12:00:00Z');

        // assertEquals and not assertSame: on objects assertSame compares
        // identity, and these are two instances of the same instant, so the
        // stricter assertion would fail on a clock that works.
        self::assertEquals(
            new DateTimeImmutable('2026-11-10T12:00:00Z'),
            $clock->now(),
        );
    }

    public function test_it_uses_utc_for_the_real_clock(): void
    {
        self::assertSame('UTC', (new SystemClock())->now()->getTimezone()->getName());
    }
}
