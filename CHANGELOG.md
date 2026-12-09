# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.0] - 2026-12-09

Set `SENTRY_ENVIRONMENT` on each installation to have its events reported under its own
name; staging and production usually share the Flow context `Production`. Installations
without it report what they did before.

### Added

- Events are reported under the environment `SENTRY_ENVIRONMENT` names (`Staging`,
  `Production`) and fall back to the Flow context when it is not set. The package set
  the environment to the Flow context unconditionally, which overrode
  PunktDe.Sentry.Flow's own `SENTRY_ENVIRONMENT` setting, so installations that share a
  context could not be told apart in Sentry.

### Changed

- The package declares PHP `^8.3`, the oldest PHP of the distributions it serves.
- The package requires `sentry/sentry` `^4.19`, the first release with the rate limiter
  API the transport uses. Older 4.x releases resolved before and broke the transport.

### Removed

- Flow 8 support. The package requires Flow 9; Flow 8 installations stay on 1.1.

### Fixed

- The transport applies the rate limits the Sentry server sends. It handed Guzzle's
  response to the SDK's rate limiter, which takes the SDK's own response type; the
  resulting type error was swallowed by the fire-and-forget request, so the limits were
  never recorded and events kept being sent while the server refused them.

## [1.1.1] - 2026-11-18

### Fixed

- `./flow sentry:test` works on Flow 9.2 with PHP 8.4. Flow hands out singletons as lazy
  proxies there, and PunktDe.Sentry.Flow's `SentryClient::getSentryClient()` reads no
  property, so on an untouched proxy it returned no client and the command reported a
  broken configuration. Error reporting itself was not affected.

## [1.1.0] - 2026-02-04

### Changed

- The package depends on `punktde/sentry-neos` (`^4.4`) instead of
  `punktde/sentry-flow`, so Neos installations get its Neos integration with it.

## [1.0] - 2026-01-06

### Added

- `GuzzleAsyncTransport`: sends events to Sentry with Guzzle in a fire-and-forget manner,
  so reporting an error does not wait for the Sentry server. Configured as
  PunktDe.Sentry.Flow's transport, with the environment set to the Flow context.

[Unreleased]: https://github.com/medienreaktor/Medienreaktor.Sentry/compare/1.2.0...HEAD
[1.2.0]: https://github.com/medienreaktor/Medienreaktor.Sentry/compare/1.1.1...1.2.0
[1.1.1]: https://github.com/medienreaktor/Medienreaktor.Sentry/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/medienreaktor/Medienreaktor.Sentry/compare/1.0...1.1.0
[1.0]: https://github.com/medienreaktor/Medienreaktor.Sentry/releases/tag/1.0
