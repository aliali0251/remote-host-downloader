# Security Policy

## Deployment requirements

- Set a long, unique `access_pin` before exposing the script to the internet. The default is empty.
- Keep downloaded files in a location that matches your privacy requirements. The default `downloads/` directory is web-accessible and generated direct links are public.
- Do not rely on `.htaccess` unless the host uses Apache and permits overrides.
- Use the script only on hosting accounts you own or are authorized to administer.

## Network request behavior

The downloader should reject localhost, private, and reserved destinations, pin the resolved public address for the outbound request, and avoid automatically following redirects. Redirects should be treated as unsupported; provide the final direct file URL instead.

## Reporting a vulnerability

Please do not publish exploit details in a public issue. Contact the repository owner privately through GitHub's available contact options and include the affected version, impact, and reproducible steps. Do not include real credentials, private URLs, or personal data.
