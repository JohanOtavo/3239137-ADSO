<?php

declare(strict_types=1);

namespace App\Adapters\System;

use App\Application\Port\Clock;
use DateTimeImmutable;
use DateTimeZone;

/** The real clock, always in UTC (BR-6). */
final class SystemClock implements Clock
{
    private readonly ?DateTimeImmutable $fixedNow;

    public function __construct(?string $fixedNow = null)
    {
        $this->fixedNow = $fixedNow === null || $fixedNow === ''
            ? null
            : new DateTimeImmutable($fixedNow, new DateTimeZone('UTC'));
    }

    public function now(): DateTimeImmutable
    {
        if ($this->fixedNow !== null) {
            return $this->fixedNow;
        }

        // The timezone is set explicitly rather than trusting the process
        // default: a container started with a different TZ would otherwise
        // store instants that are hours off.
        return new DateTimeImmutable('now', new DateTimeZone('UTC'));
    }
}
