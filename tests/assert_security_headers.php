<?php
declare(strict_types=1);
$headers = file_get_contents($argv[1]);
$body = file_get_contents($argv[2]);
$fail = static function (string $message): void {
    fwrite(STDERR, "FAIL: " . $message . PHP_EOL);
    exit(1);
};
if (!preg_match('~^Content-Security-Policy:\\s*([^\\r\\n]+)~im', $headers, $cspMatch)) {
    $fail('Content-Security-Policy header is missing');
}
$csp = $cspMatch[1];
if (!preg_match('~(?:^|;\\s*)script-src\\s+([^;]+)~', $csp, $scriptMatch)) {
    $fail('CSP script-src directive is missing');
}
if (strpos($scriptMatch[1], "'unsafe-inline'") !== false) {
    $fail("script-src must not allow 'unsafe-inline'");
}
if (!preg_match("~'nonce-([^']+)'~", $scriptMatch[1], $nonceMatch)) {
    $fail('script-src nonce is missing');
}
$nonce = $nonceMatch[1];
if (strpos($body, '<script nonce="' . $nonce . '">') === false) {
    $fail('the application script does not carry the matching CSP nonce');
}
if (!preg_match('~^Strict-Transport-Security:\\s*max-age=31536000\\s*$~im', $headers)) {
    $fail('hostname-scoped HSTS header is missing or incorrectly configured');
}
if (preg_match('~^Strict-Transport-Security:.*(includeSubDomains|preload)~im', $headers)) {
    $fail('HSTS must not cover unaudited subdomains or request preload');
}
echo "PASS: CSP header present with a per-response script nonce" . PHP_EOL;
echo "PASS: application script carries the matching nonce" . PHP_EOL;
echo "PASS: script-src does not permit unsafe-inline" . PHP_EOL;
echo "PASS: hostname-scoped HSTS header present" . PHP_EOL;
