<?php

declare(strict_types=1);

namespace Medienreaktor\Sentry\Aspect;

use Medienreaktor\Sentry\SentryEnvironment;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Aop\JoinPointInterface;
use Neos\Flow\Utility\Environment;

/**
 * Resolves the environment setting before PunktDe.Sentry.Flow builds its client from it.
 *
 * Flow's configuration has no fallback for an unset environment variable, so the setting is
 * %env:SENTRY_ENVIRONMENT% and the Flow context is filled in here when that is empty.
 *
 * @Flow\Aspect
 */
class SentryEnvironmentAspect
{
    /**
     * @Flow\Inject
     * @var Environment
     */
    protected $environment;

    /**
     * @Flow\Around("method(PunktDe\Sentry\Flow\SentryClient->injectSettings())")
     */
    public function resolveEnvironment(JoinPointInterface $joinPoint): mixed
    {
        $settings = $joinPoint->getMethodArgument('settings');
        if (is_array($settings)) {
            $settings['environment'] = SentryEnvironment::resolve(
                $settings['environment'] ?? null,
                (string)$this->environment->getContext(),
            );
            $joinPoint->setMethodArgument('settings', $settings);
        }

        return $joinPoint->getAdviceChain()->proceed($joinPoint);
    }
}
