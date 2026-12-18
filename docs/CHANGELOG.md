# LiveProto Changelog

All notable changes to LiveProto are documented in this file.

## [v2.0.0] - 2026-12-18 — The Next Generation

LiveProto enters a new generation with a major architectural overhaul focused on performance, reliability, and a cleaner asynchronous core.

### Performance and TL Schema Parsing

- Reworked the Telegram TL schema parsing pipeline to avoid generating large numbers of individual files.
- Significantly reduced generated output and streamlined schema processing, resulting in faster and more efficient TL parsing.

### Fully Asynchronous Architecture

- Made the library fully asynchronous across its core workflows.
- Updated LiveProto to work with the latest architecture of the `TakNone/Asyncio` library.
- Expanded session persistence with support for additional database backends.

### Network and Proxy Reliability

- Improved connection stability and proxy handling.
- Strengthened connection recovery and packet-loss tolerance to prevent unexpected disconnects during transient network issues.

### Memory and Request Management

- Improved memory cleanup and resource lifecycle management.
- Overhauled request handling for more reliable and efficient request processing.

### Bug Fixes

- Fixed numerous hidden and long-standing issues throughout the library.
- Applied broad stability improvements across the codebase.

---

## [v1.0.6] - 2026-09-30 — Global Namespace Fixes

- Fixed global namespace resolution in the filter subsystem.
- Corrected references to PHP reflection classes and `Throwable` to ensure they resolve correctly regardless of the calling namespace.

## [v1.0.5] - 2026-09-24 — Filter Compatibility and PHAR Update

- Updated the filter base class so its default `apply()` implementation returns `false` instead of requiring every filter to implement the method.
- Updated the English installation documentation to reference the v1.0.5 PHAR package.

## [v1.0.4] — Maintenance Release

- The `v1.0.4` version tag is present in the package history.
- No detailed release notes or independently confirmed publication date were available in the public release records reviewed for this changelog.

## [v1.0.3] - 2026-06-11 — Documentation and API Refinements

- Expanded and corrected the English documentation for client methods, bound methods, and API usage.
- Improved documentation for filtered update registration and message-editing helpers.
- Included related filter and networking fixes in the release commit.

## [v1.0.2] - 2026-06-06 — Proxy Namespace Fix

- Fixed namespace resolution in the TCP client by importing the proxy `Uri` class explicitly.
- Published updated installation instructions and release documentation.

## [v1.0.1] — Maintenance Release

- The `v1.0.1` version tag is present in the package history.
- No detailed release notes or independently confirmed publication date were available in the public release records reviewed for this changelog.

## [v1.0.0] — First 1.x Release

- Introduced the `1.0.0` version line.
- No detailed release notes or independently confirmed publication date were available in the public release records reviewed for this changelog.

---

## [v0.0.24] - 2025-12-29 — Async Dependency Updates

- Updated the package dependency set around the asynchronous runtime, including AMPHP integrations for sockets, files, MySQL, and WebSocket communication.
- Published the v0.0.24 package and PHAR distribution with updated documentation links.

## [v0.0.23] - 2025-11-20 — Business Bot and TLS Fixes

- Fixed business bot callback query handling.
- Added handling for fake TLS EOF conditions.

## [v0.0.22] - 2025-11-14 — Update Handling, Transfers, and Database Fixes

- Fixed short updates and improved entity resolution for update handlers.
- Fixed upload and download operations.
- Fixed database-related issues.
- Added several custom methods.
- Added controls for disabling log output and hiding displayed logs.

## [v0.0.21] - 2025-11-13 — Update and Transfer Fixes

- Fixed short-update entity handling.
- Fixed downloading and uploading issues.

## [v0.0.20] - 2025-11-07 — Data Center Fix

- Fixed data center (DC) handling.

## [v0.0.19] - 2025-11-07 — Security Documentation Update

- Updated the repository security policy documentation.

## [v0.0.18] - 2025-10-22 — Connection and Peer Handling

- Improved handling of lost connections.
- Fixed CPU usage and local-peer handling.

## [v0.0.17] - 2025-10-17 — Uploading, Caching, and Memory Improvements

- Added multi-connection support for uploads.
- Added custom methods.
- Improved memory usage.
- Added automatic peer caching.
- Fixed business connection handling.

## [v0.0.16] - 2025-10-16 — New Methods and Connection Settings

- Added new methods.
- Added peer caching and media connection settings.

## [v0.0.15] - 2025-09-27 — Proxy and Memory Improvements

- Added TLS fake-handshake support for MTProxy.
- Added custom methods.
- Optimized RAM usage.
- Added SOCKS4 proxy support with TLS for all proxies.

## [v0.0.14] - 2025-09-13 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.13] - 2025-09-12 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.12] - 2025-09-10 — Maintenance Release

- Incremental maintenance update. The duplicate `v0.0.12` entry in the previous changelog has been consolidated.

## [v0.0.11] - 2025-09-01 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.10] - 2025-09-26 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.9] - 2025-08-20 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.8] - 2025-08-20 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.7] - 2025-08-19 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.6] - 2025-08-18 — Maintenance Release

- Incremental maintenance update. No more specific changes were recorded in the original changelog.

## [v0.0.5] - 2025-08-17 — Bug Fixes and TL Documentation

- Fixed reported bugs.
- Published the TL documentation.

## [v0.0.4] - 2025-08-12 — Telegram Layer 211 and Documentation

- Updated the Telegram TL layer to 211.
- Published the project documentation.

## [v0.0.3] - 2025-08-09 — Interface Fixes

- Fixed issues in `Interfaces.php`.

## [v0.0.2] - 2025-08-05 — Early Improvements

- Follow-up release after the initial publication. No detailed change list was preserved in the original changelog.

## [v0.0.1] - 2025-08-03 — Initial Release

- First published version of LiveProto.

---

## Historical Notes

- The previous changelog contained a duplicate `v0.0.12` heading; it is listed only once here.
- The previous changelog records `v0.0.10` as `2025-09-26`, even though `v0.0.11` is dated `2025-09-01`. The original date has been preserved rather than silently changed; please verify it against the original tag metadata.
- The release dates for `v1.0.0`, `v1.0.1`, and `v1.0.4` were not confirmed from the public release records reviewed, so they are intentionally not guessed.
