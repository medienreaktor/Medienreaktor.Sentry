<?php

declare(strict_types=1);

namespace Medienreaktor\Sentry\Tests\Unit;

use Medienreaktor\Sentry\SentryEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Staging and production share the Flow context "Production"; only SENTRY_ENVIRONMENT tells
 * them apart. An installation without the variable must keep reporting its context, as before.
 */
final class SentryEnvironmentTest extends TestCase
{
    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function configuredEnvironments(): iterable
    {
        yield 'variable set' => ['Staging', 'Staging'];
        yield 'variable set with whitespace' => [' Staging ', 'Staging'];
        yield 'variable not set (getenv() returns false)' => [false, 'Production'];
        yield 'variable empty' => ['', 'Production'];
        yield 'variable blank' => ['  ', 'Production'];
        yield 'setting missing' => [null, 'Production'];
    }

    #[Test]
    #[DataProvider('configuredEnvironments')]
    public function theVariableWinsOverTheFlowContext(mixed $configured, string $expected): void
    {
        self::assertSame($expected, SentryEnvironment::resolve($configured, 'Production'));
    }
}
