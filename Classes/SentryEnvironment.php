<?php

declare(strict_types=1);

namespace Medienreaktor\Sentry;

/**
 * The environment events are reported under: SENTRY_ENVIRONMENT when it is set, the Flow
 * context otherwise.
 *
 * Staging and production usually both run in the Flow context "Production", so the context
 * alone cannot tell them apart; SENTRY_ENVIRONMENT names the installation. Without it,
 * events keep the context, as they did before the variable was read.
 */
final class SentryEnvironment
{
    /**
     * @param mixed $configured The configured environment: %env:SENTRY_ENVIRONMENT% resolves
     *        to false when the variable is not set
     */
    public static function resolve(mixed $configured, string $flowContext): string
    {
        $environment = is_string($configured) ? trim($configured) : '';

        return $environment !== '' ? $environment : $flowContext;
    }
}
