# Changelog

All notable changes to this project are documented here.

## [1.1.0] — 2026-12-08

### Security
- Added a per-response nonce-based Content-Security-Policy.
- Restricted script execution to same-origin resources and the authorized application-script nonce.
- Added HTTP Strict-Transport-Security with a one-year max-age on HTTPS responses.
- Kept HSTS limited to the current hostname; `includeSubDomains` and `preload` are intentionally not enabled because other subdomains have not been verified.
- Preserved existing authentication, CSRF, SSRF, and download controls.

### Tests
- Added regression checks for CSP presence, matching script nonce, and HSTS policy scope.
- Added automated PHP syntax and security-header checks for PHP 8.0 through 8.4.

### Notes
- This release updates the repository source. Existing hosting deployments must be updated separately.
- A MODERATE black-box scan result is not proof of compromise; rescan the deployed endpoint after updating it.
