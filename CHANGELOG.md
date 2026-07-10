# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-07-10
### Added
- Complete architecture foundation based on `gonon/core`.
- Framework-agnostic `MidtransClient` and `MidtransConfig`.
- Snap API support: Create transactions, tokens, and redirect URLs.
- Core API support: Charge, Status, Status B2B, Cancel, Expire, Approve, Deny.
- Notification (Webhook) Parser with SHA512 signature verification.
- Strictly-typed, immutable DTOs for all requests and responses.
- Robust exception handling (`SnapException`, `ChargeException`, `TransactionException`, `NotificationException`).
- Full PHPUnit test coverage.
