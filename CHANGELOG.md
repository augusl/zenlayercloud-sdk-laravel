# Changelog

All notable changes to this project are documented here. This project follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Nine ZEC Actions for instance-type network limits, custom image import,
  local disk specs, BYOIP IPv4/IPv6 CIDR advertisement withdraw/resume, and
  multi-IPv6 subnet CIDR association/unassociation, with 33 models, from
  Go `v0.2.65` / Python `2.0.84`.
- Thirty-nine fields across existing ZEC models for local disks, `dryRun`
  preflight checks (`CreateZecInstances`, `CreateEips`, `CreateNatGateway`),
  Anycast and BYOIP advertisement status, multi-IPv6 subnet/NIC CIDRs,
  resource tagging on cross-region bandwidths/unmanaged egress IPs/subnets/DDoS
  policies, DDoS fingerprint rule priorities, and BYO ASN type filtering.
- Eleven ZEC Actions for vNIC cross-account permissions, IPv6 CIDR purchase
  and pricing, BYOIP region availability, batch EIP block thresholds, and NAT
  new-connection monitoring, with 42 models, from Go `v0.2.59` / Python `2.0.79`.
- Eight fields on existing ZEC models for customized EIPs, IPv6 CIDR source
  filtering/subnet masks, default security-group filtering, and region metadata.
- Optional STS authentication matching the official Go SDK, with
  `StsCredential`, `security_token` configuration, and signed security-token
  headers, without changing existing custom credential implementations.
- Five ZEC Actions for secondary VPC CIDRs, EIP connection monitoring, and
  border-gateway interconnection CIDR updates, with 16 models, from Go SDK
  `v0.2.55` / Python SDK `2.0.76`.
- IPT traffic `period` / `statistic` parameters and modification-pricing/order
  `marketingInfo`, including the typed `MarketingInfo` model.
- ZEC instance placement-group selection, border-gateway interconnection CIDR
  configuration/editability, and VPC secondary CIDR responses.
- Eight ZEC Actions for BYO ASN management and public IPv6 listing/deletion,
  together with 27 typed models, from Go SDK `v0.2.54` / Python SDK `2.0.75`.
- IPT BGP tier selection for pricing and creation, available tier/peer ASN
  metadata, and the typed `RiptPeerAsn` model.
- ZEC instance type/series filters and public IPv6 price-inquiry quantity.
- Complete IP Transit (IPT) `2024-09-01` support: 12 Actions, 59 typed models,
  facade/manager/container resolution, contract tests, and a read-only example.
- Twelve ZEC Actions present in the audited latest official SDKs but missing
  from the previous generated snapshot, bringing the surface to VM 62 / ZEC
  226 Actions and 984 model classes.
- ZEC region discovery, previous-price response models, accelerator disk
  pricing, and cross-region drop metrics from the official SDKs.
- Official-default retries for HTTP 429 / `REQUEST_LIMIT_EXCEEDED`, with
  configurable exponential backoff.
- Dedicated `SECURITY_CHALLENGE` (Cloudflare 403 challenge) and
  `REQUEST_BLOCKED` (HTTP 451) errors.
- Laravel `Arrayable` and PHP `JsonSerializable` support on every model.
- `UPSTREAM.md` with exact audited tags, commits, counts, and documented
  upstream discrepancies.
- Apache attribution in `NOTICE` for generated definitions derived from the
  official SDK schema.
- SPDX and modification notices on every generated API client/model file.

### Changed

- Synchronized to 333 Actions / 1,163 models from Go `v0.2.65` / Python
  `2.0.84` without changing API versions, runtime behavior, or package
  dependencies, and carried upstream deprecation for
  `InstanceOptions.nestedVirtualization` into PHPDoc `@deprecated`.
- Synchronized to 324 Actions / 1,130 models without changing API versions or
  package dependencies. All 12 legacy IPT Actions retain their original
  routes and now carry the official SDN Internet deprecation/migration notices.
- Followed the official IPT model rename from `RemoteIptAvailableRoutingType`
  to `IPTransitAvailableRoutingType`; applications must update old imports and
  type references. No legacy alias is included.
- Aligned VPC usage with the official primary/secondary CIDR model:
  `cidrBlock` is the primary CIDR, `secondaryCidrBlocks` lists secondary CIDRs,
  and `ModifyVpcAttribute` updates only the primary CIDR.
- Synchronized to 313 Actions / 1,088 models and refreshed links to the
  reorganized official documentation.
- Synchronized the supported surface to 308 Actions and 1,071 models without
  changing API versions, public transport behavior, or package dependencies.
- Updated upstream notes on VPC CIDR replacement/quotas, instance naming,
  the decoded `userData` size limit, and per-item IPv6 deletion failures.
- Regenerated VM, IPT, and ZEC from Go SDK `v0.2.53`, including updated fields,
  deprecation annotations, and complete scalar-array PHPDoc types.
- PHPStan level 8 now analyzes the complete generated tree, generator, and
  shipped examples instead of excluding generated source.
- Code generation now validates every service before writing, fails on unknown
  types instead of emitting `mixed`, verifies upstream service/version
  constants, takes an explicit source path, and preserves the documented VM
  force-shutdown default.
- Debug mode now emits redacted request metadata and status through Laravel's
  PSR-3 logger instead of Guzzle wire dumps.
- Endpoint and numeric HTTP configuration now fail fast on invalid values.
- Named connections containing dots are resolved as literal connection names.
- CI compatibility coverage now includes PHP 8.5.
- Composer now requires a 64-bit PHP platform because the official schemas
  expose signed `int64` values that cannot be represented safely on 32-bit PHP.
- HMAC authentication is regenerated for every physical retry instead of
  reusing the original request timestamp after a long backoff.
- Rate-limit backoff now treats an integer `Retry-After` response header as the
  minimum wait required by the public API contract.
- Successful response envelopes are decoded once rather than separately as
  both objects and associative arrays.
- The manager receives its fixed HTTP/signing dependencies directly instead
  of retaining Laravel's container as a service locator.
- Generated Action request parameters are marked `SensitiveParameter` so
  passwords and initialization data cannot appear in exception traces.
- Removed redundant Composer stability settings and the unused direct Mockery
  development dependency; the PHPStan script now carries its required memory
  limit and is shared by local development and CI.
- CI now verifies one `--prefer-lowest` dependency installation in addition to
  the supported PHP/Laravel latest-version matrix.

### Fixed

- Reject truncated top-level model schemas before replacing any generated
  output.
- Excluded Laravel 11 / PHP 8.5 from the supported CI matrix and documented
  the PHP ranges officially supported by each Laravel major version.
- Reject trailing newlines in `request_client`, including after truncation,
  before constructing HTTP headers.
- Reject control characters in Bearer tokens and access-key IDs at the HTTP
  authentication boundary without exposing credential values in errors.
- Hide request bodies, connection settings, and URL credentials from SDK
  exception arguments, and retain safe diagnostic causes instead of original
  HTTP/serialization/parsing exceptions whose traces can retain sensitive data.
- Generate Actions regardless of their Go receiver variable name, and reject
  unsupported Client signatures before replacing any generated output.
- Include the required imports in both README error-handling examples and
  clarify which errors the SDK wraps.
- Corrected the VM creation examples to include every required API field,
  require an existing SSH key, and guard the billable call behind an explicit
  confirmation flag instead of generating and discarding an invalid password.
- Prevented debug mode from logging Authorization headers, credentials, and
  complete request/response bodies.
- Rejected malformed successful response envelopes and malformed nested model
  arrays as typed `JSON_PARSE_FAILED` errors.
- Enforced generated scalar-list and model-list element types during request
  serialization and response hydration.
- SDK version headers now use Composer's installed package version, with
  `0.1.1` as a fallback outside a normal Composer installation.
- Malformed error-envelope field types and invalid Laravel connection option
  types now fail cleanly with SDK exceptions instead of PHP conversion notices.
- Rejected non-object lists in nested model fields while preserving empty JSON
  objects decoded as empty arrays.
- Wrapped request serialization failures as `SDK_INVALID_REQUEST` before any
  HTTP request is sent.
- Preserved the raw API/SDK message separately from the formatted exception
  message through `errorMessage` and `getErrorMessage()`.
- Hardened transport-error redaction for overlapping values, encoded proxy
  credentials, and dynamically rotating custom credentials.

## [0.1.1] - 2026-06-11

### Added

- Bearer token authentication through `TokenCredential`.
- Full VM `2026-04-01` coverage (62 Actions / 213 models) and then-current ZEC
  `2025-09-01` coverage (214 Actions / 717 models).
- Hardened credential redaction, request-client validation, typed network
  errors, response-shape handling, and code-generation checks.

## [0.1.0] - 2026-05-13

### Added

- Initial Laravel package with VM and ZEC clients, HMAC authentication,
  generated typed models, multi-connection manager, facade, publishable
  configuration, tests, static analysis, and open-source project files.

[Unreleased]: https://github.com/augusl/zenlayercloud-sdk-laravel/compare/v0.1.1...HEAD
[0.1.1]: https://github.com/augusl/zenlayercloud-sdk-laravel/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/augusl/zenlayercloud-sdk-laravel/releases/tag/v0.1.0
