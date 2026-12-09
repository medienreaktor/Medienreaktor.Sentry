# Medienreaktor.Sentry

[![Packagist Version](https://img.shields.io/packagist/v/medienreaktor/sentry)](https://packagist.org/packages/medienreaktor/sentry)
[![PHP Version Support](https://img.shields.io/packagist/dependency-v/medienreaktor/sentry/php)](https://www.php.net/)
[![CI](https://github.com/medienreaktor/Medienreaktor.Sentry/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/medienreaktor/Medienreaktor.Sentry/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

Non-blocking asynchronous Sentry transport for Neos Flow applications.

## Overview

This package extends [PunktDe.Sentry.Neos](https://github.com/punktDe/sentry-neos) with a asynchronous transport layer that prevents Sentry logging from impacting application response times. By using Guzzle's async capabilities in a fire-and-forget manner, error reporting happens in the background without blocking the main request.

## Why this package?

When logging multiple errors to Sentry in a single request, the default synchronous transport can significantly slow down your application. Each event waits for a response from the Sentry server before continuing. This package solves that problem by:

- **Non-blocking requests**: Events are sent asynchronously without waiting for server responses
- **Fire-and-forget**: Your application continues immediately after triggering the send
- **Maintained compatibility**: Preserves all Sentry features including rate limiting and error handling

## Requirements

- PHP 8.3 or later
- Neos Flow 9.x
- PunktDe.Sentry.Neos ^4.0
- Guzzle HTTP client (typically already available in Flow/Neos)

## Installation
```bash
composer require medienreaktor/sentry
```

## Configuration

Just configure the environment variables for the package:

- `SENTRY_DSN` (required): where events are sent.
- `SENTRY_ENVIRONMENT` (recommended): the environment events are reported under, e.g.
  `Staging` or `Production`. Without it they are reported under the Flow context, which
  staging and production installations usually share (`Production`).

All other PunktDe.Sentry.Flow settings work as usual.

## How it works

The `GuzzleAsyncTransport` implements Sentry's `TransportInterface` and:

1. Serializes events using Sentry's standard payload serializer
2. Sends HTTP requests via Guzzle's `postAsync()` method
3. Triggers the request with `wait(false)` to ensure it's sent without blocking
4. Handles responses and errors asynchronously in background callbacks

## Technical Details

- Uses lazy initialization to retrieve Sentry options from the SDK
- Preserves all standard Sentry features (rate limiting, profiling, etc.)
- Logs successes and failures for debugging purposes
- Gracefully handles errors in fire-and-forget mode

## Flow 9.2 and PHP 8.4

Since Flow 9.2, singletons are handed out as native lazy proxies on PHP 8.4. They only build the real object once one of its properties is accessed. `SentryClient::getSentryClient()` from PunktDe.Sentry.Flow reads no property, so on an untouched proxy it returns `null`, and `./flow sentry:test` reports "The Sentry client could not be initialized properly" although Sentry is configured. Error reporting itself was never affected.

`Medienreaktor\Sentry\Aspect\LazySentryClientAspect` initializes the proxy before `getSentryClient()` runs. On older PHP versions it does nothing.

## License

This package is open source software. For license information, please see the LICENSE file.

## Credits

Built by [Medienreaktor](https://medienreaktor.de) to optimize Sentry integration.

Based on [PunktDe.Sentry.Neos](https://github.com/punktDe/sentry-neos) by punkt.de.
