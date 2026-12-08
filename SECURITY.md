# Security Policy

## Deployment requirements

- Set a unique `access_pin` of at least 12 characters. The default is empty and the panel remains locked until a valid PIN is configured.
- Keep downloaded files in a location that matches your privacy requirements. The default `downloads/` directory is web-accessible and generated direct links are public.
- Transfers are limited to HTTP port 80 and HTTPS port 443, and each transfer has a configurable timeout.
- Login throttling is session-based and is only a defense-in-depth measure, not a substitute for a web application firewall or server-level rate limiting.
- Do not rely on `.htaccess` unless the host uses Apache and permits overrides.
- Use the script only on hosting accounts you own or are authorized to administer.

## Network request behavior

The downloader rejects localhost, private, and reserved destinations, pins validated DNS answers for the outbound request, restricts requests to HTTP/HTTPS on their standard ports, and does not automatically follow redirects. Numeric public IP URLs are validated directly and do not require DNS pinning. Redirects should be treated as unsupported; provide the final direct file URL instead.

## Reporting a vulnerability

Please do not publish exploit details in a public issue. Contact the repository owner privately through GitHub's available contact options and include the affected version, impact, and reproducible steps. Do not include real credentials, private URLs, or personal data.
