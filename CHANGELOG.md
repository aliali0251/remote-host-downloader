# Changelog

All notable changes to this project are documented here.

## [1.1.0] - 2026-12-08

### Security
- Fail closed when the access PIN is missing or shorter than 12 characters.
- Add session-based throttling after repeated failed login attempts.
- Enable strict, cookie-only PHP sessions.
- Restrict outbound requests to HTTP/80 and HTTPS/443.
- Validate public numeric IP literals directly and pin all validated DNS A/AAAA answers for hostnames.
- Reject URL userinfo and non-ASCII hostnames unless converted to punycode.
- Enforce a configurable maximum transfer duration (default: 30 minutes).
- Restrict cURL protocols to HTTP and HTTPS.
- Avoid trusting the client-controlled HTTP Host header when generating same-origin download links.
- Create output files without overwriting existing files and handle partial disk writes.

### Documentation and maintenance
- Document the security defaults and deployment requirements.
- Add automated PHP syntax checks for supported PHP versions.
- Preserve the single-file deployment model.

### Limitations
- Session-based login throttling can be bypassed by clearing/changing sessions and is not a replacement for server-level rate limiting.
- Files in the default downloads directory remain public by design.
- This release has not yet completed live hosting, penetration, or multi-version runtime testing.
