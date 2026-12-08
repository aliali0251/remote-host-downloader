<?php
/**
 * Remote URL to Host Downloader v1.1.0 (Bilingual: FA / EN)
 * انتقال مستقیم فایل از لینک به هاست با مدیریت فایل و محاسبه هش SHA-256
 *
 * @author  Ali Mansooryar (https://github.com/aliali0251)
 * @license MIT
 */

declare(strict_types=1);

// =========================================================================
// تنظیمات کاربر / User Configuration
// =========================================================================
$CONFIG = [
    // زبان پیش‌فرض صفحه: 'fa' برای فارسی یا 'en' برای انگلیسی
    'default_lang' => 'fa',

    // رمز عبور اجباری است؛ حداقل ۱۲ کاراکتر. تا زمان تنظیم، پنل قفل می‌ماند.
    'access_pin' => '',

    // پوشه اصلی ذخیره‌سازی فایل‌ها / Root download directory
    'download_dir' => 'downloads',

    // حداکثر حجم مجاز برای هر فایل به مگابایت (0 = نامحدود) / Max size in MB
    'max_size_mb' => 2048,
    'max_download_seconds' => 1800, // Maximum transfer duration in seconds

    // نمایش لیست فایل‌های دانلودشده و امکان حذف آن‌ها / Enable file manager list
    'enable_file_manager' => true,

    // لینک گیت‌هاب سازنده برای آیکون گوشه بالا-راست / GitHub profile link
    'github_url' => 'https://github.com/aliali0251/remote-host-downloader',

    // پسوندهای خطرناک و اجرایی که دانلود آن‌ها مسدود است / Blocked dangerous extensions
    'blocked_extensions' => [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar',
        'exe', 'sh', 'bash', 'bat', 'cmd', 'com', 'scr', 'vbs', 'js',
        'cgi', 'pl', 'py', 'rb', 'jsp', 'asp', 'aspx', 'htaccess', 'htpasswd'
    ],
];

// Clamp the transfer timeout to a safe operational range.
$CONFIG['max_download_seconds'] = max(30, min(7200, (int)$CONFIG['max_download_seconds']));

// =========================================================================
// دیکشنری دوزبانه / Bilingual Dictionary (FA & EN)
// =========================================================================
$MESSAGES = [
    'fa' => [
        'dir' => 'rtl',
        'page_title' => 'دانلودر مستقیم سرور به سرور | Remote Host Downloader',
        'login_title' => 'ورود به پنل انتقال',
        'login_subtitle' => 'برای دسترسی به ابزار دانلود مستقیم روی هاست، رمز عبور را وارد کنید',
        'pin_placeholder' => 'رمز عبور...',
        'login_btn' => 'ورود امن',
        'login_error' => 'رمز عبور وارد شده اشتباه است.',
        'pin_setup_required' => 'ابتدا در فایل downloader.php یک رمز اختصاصی حداقل ۱۲ کاراکتری برای access_pin تنظیم کنید.',
        'conn_error' => 'خطا در ارتباط با سرور یا اتمام زمان مجاز اجرا.',
        'unauthorized' => 'دسترسی غیرمجاز. ابتدا وارد پنل شوید.',
        'security_warn' => '⚠️ پنل قفل است: در فایل <code>downloader.php</code> یک رمز اختصاصی حداقل ۱۲ کاراکتری برای <code>access_pin</code> تنظیم کنید.',
        'app_title' => 'انتقال مستقیم به هاست',
        'app_subtitle' => 'لینک را وارد کنید تا بدون دانلود و آپلود مجدد، مستقیم روی سرور ذخیره شود',
        'url_placeholder' => 'https://example.com/archive.zip',
        'paste_btn' => 'چسباندن',
        'clear_btn' => 'پاک کردن',
        'advanced_toggle' => 'تنظیمات پیشرفته (نام دلخواه، پوشه فرعی، Referer)',
        'custom_name_placeholder' => 'نام دلخواه فایل (مثال: backup.zip)',
        'sub_dir_placeholder' => 'پوشه فرعی دلخواه (مثال: zips یا videos)',
        'referer_placeholder' => 'هدر Referer اختیاری (مثال: https://site.com)',
        'ua_placeholder' => 'User-Agent اختیاری (پیش‌فرض مرورگر مدرن)',
        'submit_btn' => 'انتقال به هاست',
        'submitting_btn' => 'در حال انتقال...',
        'transferring_title' => 'در حال انتقال مستقیم سرور به سرور...',
        'transferring_wait' => 'لطفاً تا پایان ذخیره فایل روی هاست صبر کنید...',
        'completed_title' => 'انتقال با موفقیت انجام شد ✓',
        'error_title' => 'خطا در انتقال فایل',
        'copy_btn' => 'کپی لینک',
        'copied_btn' => 'کپی شد ✓',
        'open_btn' => 'باز کردن',
        'sha256_label' => 'هش SHA-256:',
        'files_title' => 'فایل‌های موجود در پوشه دانلود',
        'no_files' => 'هنوز فایلی در پوشه دانلود وجود ندارد.',
        'delete_btn' => 'حذف',
        'deleted_msg' => 'فایل با موفقیت حذف شد.',
        'delete_err' => 'امکان حذف فایل وجود ندارد.',
        'footer_note' => 'مسیر ذخیره‌سازی: <strong>%s/</strong> • حداکثر حجم مجاز: <strong>%s</strong>',
        'unlimited' => 'نامحدود',
        'err_invalid_url' => 'لینک وارد شده معتبر یا مجاز نیست (آی‌پی‌های لوکال مسدود هستند).',
        'err_max_size' => 'حجم فایل (%s) از سقف مجاز (%s MB) بیشتر است.',
        'err_blocked_ext' => 'ذخیره فایل با پسوند .%s به دلایل امنیتی مسدود است.',
        'err_create_file' => 'امکان ایجاد فایل در پوشه دانلود وجود ندارد. سطح دسترسی (755) را بررسی کنید.',
        'err_size_exceeded' => 'حجم فایل حین دانلود از سقف مجاز فراتر رفت و عملیات متوقف شد.',
        'err_download_failed' => 'دریافت فایل از سرور مبدا ناموفق بود.',
        'status_code' => 'کد وضعیت',
        'success_saved' => 'فایل «%s» با حجم %s روی هاست ذخیره شد.',
        'lang_switch' => 'English',
        'github_label' => 'گیت‌هاب',
    ],
    'en' => [
        'dir' => 'ltr',
        'page_title' => 'Remote URL to Host Downloader',
        'login_title' => 'Panel Authentication',
        'login_subtitle' => 'Enter your access password to use the server-to-server downloader',
        'pin_placeholder' => 'Password...',
        'login_btn' => 'Unlock',
        'login_error' => 'Incorrect password.',
        'pin_setup_required' => 'Set a unique access PIN of at least 12 characters in downloader.php first.',
        'conn_error' => 'Server connection error or execution timeout.',
        'unauthorized' => 'Unauthorized access. Please log in first.',
        'security_warn' => '⚠️ Panel locked: set a unique access PIN of at least 12 characters in <code>downloader.php</code>.',
        'app_title' => 'Direct Transfer to Host',
        'app_subtitle' => 'Paste a direct link to fetch the file straight onto your server without re-uploading',
        'url_placeholder' => 'https://example.com/archive.zip',
        'paste_btn' => 'Paste',
        'clear_btn' => 'Clear',
        'advanced_toggle' => 'Advanced Options (Custom Name, Subfolder, Referer)',
        'custom_name_placeholder' => 'Custom filename (e.g. backup.zip)',
        'sub_dir_placeholder' => 'Subdirectory (e.g. zips or media)',
        'referer_placeholder' => 'Optional Referer header (e.g. https://site.com)',
        'ua_placeholder' => 'Optional User-Agent (defaults to modern browser)',
        'submit_btn' => 'Transfer to Host',
        'submitting_btn' => 'Transferring...',
        'transferring_title' => 'Transferring Server-to-Server...',
        'transferring_wait' => 'Please wait while the server fetches and saves the file...',
        'completed_title' => 'Transfer Completed ✓',
        'error_title' => 'Transfer Failed',
        'copy_btn' => 'Copy Link',
        'copied_btn' => 'Copied ✓',
        'open_btn' => 'Open',
        'sha256_label' => 'SHA-256:',
        'files_title' => 'Files in Download Directory',
        'no_files' => 'No files found in the download directory yet.',
        'delete_btn' => 'Delete',
        'deleted_msg' => 'File deleted successfully.',
        'delete_err' => 'Unable to delete the requested file.',
        'footer_note' => 'Storage path: <strong>%s/</strong> • Max allowed size: <strong>%s</strong>',
        'unlimited' => 'Unlimited',
        'err_invalid_url' => 'The URL is invalid or blocked (local/private networks are restricted).',
        'err_max_size' => 'File size (%s) exceeds the maximum limit (%s MB).',
        'err_blocked_ext' => 'Saving .%s files is blocked for security reasons.',
        'err_create_file' => 'Cannot write file to download folder. Check directory permissions (755).',
        'err_size_exceeded' => 'Download aborted because file size exceeded the allowed limit.',
        'err_download_failed' => 'Failed to fetch file from remote server.',
        'status_code' => 'HTTP Status',
        'success_saved' => 'File "%s" (%s) has been saved to your host.',
        'lang_switch' => 'فارسی',
        'github_label' => 'GitHub',
    ],
];

// =========================================================================
// مدیریت زبان و نشست / Session & Language Handling
// =========================================================================
// Secure session defaults. HTTPS is detected without trusting forwarded headers.
$cookieSecure = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $cookieSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

if (empty($_SESSION['downloader_csrf'])) {
    $_SESSION['downloader_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['downloader_csrf'];

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store, private');
header('X-Permitted-Cross-Domain-Policies: none');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

// Per-response nonce permits this page's own inline application script without
// enabling arbitrary inline JavaScript. Inline styles remain enabled because
// the existing UI and progress indicators update styles dynamically.
$cspNonce = base64_encode(random_bytes(18));
$cspPolicy = "default-src 'self'; "
    . "base-uri 'self'; "
    . "object-src 'none'; "
    . "frame-ancestors 'none'; "
    . "form-action 'self'; "
    . "script-src 'self' 'nonce-" . $cspNonce . "'; "
    . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com; "
    . "img-src 'self' data:; "
    . "connect-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com";
header('Content-Security-Policy: ' . $cspPolicy);

// Apply HSTS only to this HTTPS hostname. Deliberately omit includeSubDomains
// and preload until every descendant hostname has been audited independently.
if ($cookieSecure) {
    header('Strict-Transport-Security: max-age=31536000');
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['fa', 'en'], true)) {
    $_SESSION['downloader_lang'] = $_GET['lang'];
}

$lang = $_SESSION['downloader_lang'] ?? ($CONFIG['default_lang'] === 'en' ? 'en' : 'fa');
if (isset($_POST['lang']) && in_array($_POST['lang'], ['fa', 'en'], true)) {
    $lang = $_POST['lang'];
}
$t = $MESSAGES[$lang];
$nextLang = $lang === 'fa' ? 'en' : 'fa';

// =========================================================================
// توابع کمکی و امنیتی / Helper & Security Functions
// =========================================================================
function sendJson(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function formatBytes(int|float $bytes, int $precision = 2): string
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, $precision) . ' ' . $units[$pow];
}

function getSafeCurlResolveEntry(string $url): string|false
{
    $parts = parse_url($url);
    if (!$parts || empty($parts['scheme']) || empty($parts['host'])
        || isset($parts['user']) || isset($parts['pass'])) {
        return false;
    }

    $scheme = strtolower((string)$parts['scheme']);
    if (!in_array($scheme, ['http', 'https'], true)) return false;

    $host = trim((string)$parts['host'], '[]');
    $port = (int)($parts['port'] ?? ($scheme === 'https' ? 443 : 80));
    if (($scheme === 'https' && $port !== 443) || ($scheme === 'http' && $port !== 80)) return false;

    // Public numeric IP literals are already pinned by the URL itself.
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)
            ? ''
            : false;
    }

    // Require an ASCII DNS hostname; convert IDNs to punycode before use.
    if ($host === '' || strlen($host) > 253
        || !preg_match('/^(?=.{1,253}$)(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)(?:\.(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?))*\.?$/D', $host)
        || strcasecmp($host, 'localhost') === 0
        || str_ends_with(strtolower($host), '.localhost')) return false;

    // Resolve A and AAAA once; reject mixed public/private answers and pin all.
    $records = @dns_get_record($host, DNS_A | DNS_AAAA);
    if (!$records) return false;

    $addresses = [];
    foreach ($records as $record) {
        if (!empty($record['ip'])) $addresses[] = $record['ip'];
        if (!empty($record['ipv6'])) $addresses[] = $record['ipv6'];
    }
    $addresses = array_values(array_unique($addresses));
    if (!$addresses) return false;

    foreach ($addresses as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return false;
    }

    $pinned = [];
    foreach ($addresses as $ip) {
        $pinned[] = str_contains($ip, ':') ? '[' . $ip . ']' : $ip;
    }
    return $host . ':' . $port . ':' . implode(',', $pinned);
}

function isUrlSafe(string $url): bool
{
    return getSafeCurlResolveEntry($url) !== false;
}

function verifyCsrfToken(): void
{
    $provided = (string)($_POST['csrf_token'] ?? '');
    $expected = (string)($_SESSION['downloader_csrf'] ?? '');
    if ($expected === '' || !hash_equals($expected, $provided)) {
        sendJson(['success' => false, 'message' => 'Invalid request token. Refresh the page and try again.'], 419);
    }
}

function sanitizeFilename(string $filename): string
{
    $filename = basename($filename);
    $filename = preg_replace('/[^\p{L}\p{N}._-]/u', '_', $filename);
    $filename = trim($filename, '._');
    return $filename !== '' ? $filename : 'file_' . date('Ymd_His');
}

function sanitizeSubDir(string $subDir): string
{
    $subDir = trim(str_replace(['\\', '..'], ['/', ''], $subDir), '/');
    $parts = array_filter(explode('/', $subDir), static fn($p) => $p !== '' && $p !== '.');
    $cleanParts = array_map(static fn($p) => preg_replace('/[^a-zA-Z0-9_-]/', '_', $p), $parts);
    return implode('/', $cleanParts);
}

function ensureDownloadDirectory(string $baseDir, string $subDir = ''): string
{
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . $baseDir;
    if (!is_dir($fullPath)) {
        @mkdir($fullPath, 0755, true);
    }

    // ایجاد .htaccess برای جلوگیری از اجرای اسکریپت‌ها و نمایش لیست دایرکتوری
    $htaccessPath = $fullPath . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccessPath)) {
        $rules = "Options -Indexes\n"
               . "<FilesMatch \"\\.(php|php[3-8]|phtml|phar|pl|py|jsp|asp|sh|cgi)$\">\n"
               . "    Require all denied\n"
               . "</FilesMatch>\n";
        @file_put_contents($htaccessPath, $rules);
    }

    if ($subDir !== '') {
        $fullPath .= DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subDir);
        if (!is_dir($fullPath)) {
            @mkdir($fullPath, 0755, true);
        }
    }

    return $fullPath;
}

function getBaseUrl(): string
{
    // Use a same-origin path; never trust the client-controlled HTTP_HOST header.
    $scriptDir = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/')));
    return $scriptDir === '.' || $scriptDir === '/' ? '' : rtrim($scriptDir, '/');
}

function listDownloadedFiles(string $baseDir): array
{
    $root = __DIR__ . DIRECTORY_SEPARATOR . $baseDir;
    if (!is_dir($root)) {
        return [];
    }

    $items = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if (!$file->isFile() || $file->isLink() || $file->getFilename() === '.htaccess') {
            continue;
        }
        $relPath = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
        $encodedParts = array_map('rawurlencode', explode('/', $relPath));
        $items[] = [
            'name' => $relPath,
            'size' => formatBytes($file->getSize()),
            'mtime' => $file->getMTime(),
            'date' => date('Y-m-d H:i', $file->getMTime()),
            'url' => getBaseUrl() . '/' . rawurlencode($baseDir) . '/' . implode('/', $encodedParts),
        ];
    }

    usort($items, static fn($a, $b) => $b['mtime'] <=> $a['mtime']);
    return array_slice($items, 0, 30);
}

// =========================================================================
// مدیریت احراز هویت / Authentication Handling
// =========================================================================
$pinConfigured = is_string($CONFIG['access_pin']) && strlen($CONFIG['access_pin']) >= 12;
$isAuthenticated = $pinConfigured && (!empty($_SESSION['downloader_auth']) && $_SESSION['downloader_auth'] === true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $pin = (string)($_POST['pin'] ?? '');
    verifyCsrfToken();

    // Basic per-session throttling to slow repeated password guessing.
    $now = time();
    $blockedUntil = (int)($_SESSION['login_blocked_until'] ?? 0);
    if ($blockedUntil > $now) {
        sendJson(['success' => false, 'message' => 'Too many attempts. Try again later.'], 429);
    }

    if ($pinConfigured && hash_equals($CONFIG['access_pin'], $pin)) {
        session_regenerate_id(true);
        $_SESSION['downloader_auth'] = true;
        $_SESSION['downloader_csrf'] = bin2hex(random_bytes(32));
        unset($_SESSION['login_attempts'], $_SESSION['login_blocked_until']);
        sendJson(['success' => true]);
    }

    $_SESSION['login_attempts'] = (int)($_SESSION['login_attempts'] ?? 0) + 1;
    if ($_SESSION['login_attempts'] >= 8) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['login_blocked_until'] = $now + 900;
    }
    sendJson(['success' => false, 'message' => $pinConfigured ? $t['login_error'] : $t['pin_setup_required']], 401);
}

// =========================================================================
// حذف فایل از مدیریت فایل / Delete File Action
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    verifyCsrfToken();
    if (!$isAuthenticated) {
        sendJson(['success' => false, 'message' => $t['unauthorized']], 403);
    }
    if (!$CONFIG['enable_file_manager']) {
        sendJson(['success' => false, 'message' => $t['delete_err']], 403);
    }

    $target = str_replace(['\\', '..'], ['/', ''], trim((string)($_POST['file'] ?? ''), '/'));
    $baseReal = realpath(__DIR__ . DIRECTORY_SEPARATOR . $CONFIG['download_dir']);
    $targetReal = $baseReal ? realpath($baseReal . DIRECTORY_SEPARATOR . $target) : false;

    if ($baseReal && $targetReal && str_starts_with($targetReal, $baseReal . DIRECTORY_SEPARATOR) && is_file($targetReal) && basename($targetReal) !== '.htaccess') {
        if (@unlink($targetReal)) {
            sendJson(['success' => true, 'message' => $t['deleted_msg']]);
        }
    }
    sendJson(['success' => false, 'message' => $t['delete_err']]);
}

// =========================================================================
// پردازش درخواست دانلود فایل / File Transfer Handler
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
    if (!$isAuthenticated) {
        sendJson(['success' => false, 'message' => $t['unauthorized']], 403);
    }

    @set_time_limit((int)$CONFIG['max_download_seconds'] + 30);
    @ini_set('memory_limit', '256M');

    $url = trim((string)($_POST['url'] ?? ''));
    $customName = trim((string)($_POST['custom_name'] ?? ''));
    $subDir = sanitizeSubDir((string)($_POST['sub_dir'] ?? ''));
    $referer = trim((string)($_POST['referer'] ?? ''));
    $refererParts = $referer !== '' ? parse_url($referer) : false;
    $refererIsSafe = is_array($refererParts)
        && isset($refererParts['scheme'], $refererParts['host'])
        && in_array(strtolower((string)$refererParts['scheme']), ['http', 'https'], true)
        && !isset($refererParts['user']) && !isset($refererParts['pass'])
        && !preg_match('/[\\r\\n\\x00]/', $referer);
    $userAgent = trim((string)($_POST['user_agent'] ?? ''));
    if ($userAgent === '') {
        $userAgent = 'Mozilla/5.0 (compatible; RemoteHostDownloader/1.1.0)';
    }
    $userAgent = substr((string)preg_replace('/[\\x00-\\x1F\\x7F]/', '', $userAgent), 0, 256);

    if (!$url || !filter_var($url, FILTER_VALIDATE_URL) || !isUrlSafe($url)) {
        sendJson(['success' => false, 'message' => $t['err_invalid_url']]);
    }

    // Resolve once and pin the public destination for both requests.
    $resolveEntry = getSafeCurlResolveEntry($url);
    if ($resolveEntry === false) {
        sendJson(['success' => false, 'message' => $t['err_invalid_url']], 400);
    }

    // پیش‌بررسی هدرها (HEAD Request)
    $headCh = curl_init($url);
    $headOpts = [
        CURLOPT_NOBODY => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_RESOLVE => $resolveEntry !== '' ? [$resolveEntry] : [],
        CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        CURLOPT_NOPROXY => '*',
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT => $userAgent,
    ];
    if ($refererIsSafe) {
        $headOpts[CURLOPT_REFERER] = $referer;
    }
    curl_setopt_array($headCh, $headOpts);

    $headersRaw = curl_exec($headCh);
    $contentLength = (int)curl_getinfo($headCh, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    $effectiveUrl = (string)curl_getinfo($headCh, CURLINFO_EFFECTIVE_URL);
    $headHttpCode = (int)curl_getinfo($headCh, CURLINFO_HTTP_CODE);
    curl_close($headCh);

    // Redirects are deliberately not followed: each hop must be independently validated.
    if ($headHttpCode >= 300 && $headHttpCode < 400) {
        sendJson(['success' => false, 'message' => $t['err_download_failed'] . ' (redirects are not followed for security)'], 400);
    }

    if ($CONFIG['max_size_mb'] > 0 && $contentLength > ($CONFIG['max_size_mb'] * 1024 * 1024)) {
        sendJson([
            'success' => false,
            'message' => sprintf($t['err_max_size'], formatBytes($contentLength), $CONFIG['max_size_mb'])
        ]);
    }

    // تعیین نام فایل / Determine filename
    $filename = '';
    if ($customName !== '') {
        $filename = sanitizeFilename($customName);
    } elseif ($headersRaw && preg_match('/Content-Disposition:.*?filename\*?=(?:UTF-8\'\')?"?([^";\r\n]+)"?/i', $headersRaw, $matches)) {
        $filename = sanitizeFilename(urldecode(trim($matches[1], "\"' ")));
    }

    if ($filename === '') {
        $path = parse_url($effectiveUrl ?: $url, PHP_URL_PATH) ?? '';
        $filename = sanitizeFilename(urldecode(basename($path)));
    }

    // بررسی پسوند فایل / Extension check
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if ($ext !== '' && in_array($ext, $CONFIG['blocked_extensions'], true)) {
        sendJson(['success' => false, 'message' => sprintf($t['err_blocked_ext'], $ext)]);
    }

    $targetDir = ensureDownloadDirectory($CONFIG['download_dir'], $subDir);
    $downloadRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . $CONFIG['download_dir']);
    $targetRealDir = realpath($targetDir);
    if (!$downloadRoot || !$targetRealDir || is_link(__DIR__ . DIRECTORY_SEPARATOR . $CONFIG['download_dir'])
        || ($targetRealDir !== $downloadRoot && !str_starts_with($targetRealDir, $downloadRoot . DIRECTORY_SEPARATOR))
        || !is_writable($targetRealDir)) {
        sendJson(['success' => false, 'message' => $t['err_create_file']], 500);
    }
    $savePath = $targetRealDir . DIRECTORY_SEPARATOR . $filename;

    // Atomic creation: never overwrite an existing file.
    if (file_exists($savePath)) {
        $nameOnly = pathinfo($filename, PATHINFO_FILENAME);
        $extensionPart = $ext !== '' ? '.' . $ext : '';
        $filename = $nameOnly . '_' . bin2hex(random_bytes(4)) . $extensionPart;
        $savePath = $targetDir . DIRECTORY_SEPARATOR . $filename;
    }

    $fp = @fopen($savePath, 'xb');
    if (!$fp) {
        sendJson(['success' => false, 'message' => $t['err_create_file']]);
    }

    $maxBytes = $CONFIG['max_size_mb'] > 0 ? ($CONFIG['max_size_mb'] * 1024 * 1024) : 0;
    $downloadedBytes = 0;
    $sizeExceeded = false;

    $ch = curl_init($url);
    $curlOpts = [
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_RESOLVE => $resolveEntry !== '' ? [$resolveEntry] : [],
        CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        CURLOPT_NOPROXY => '*',
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => (int)$CONFIG['max_download_seconds'],
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT => $userAgent,
        CURLOPT_WRITEFUNCTION => function ($ch, $data) use ($fp, &$downloadedBytes, $maxBytes, &$sizeExceeded) {
            $len = strlen($data);
            $downloadedBytes += $len;
            if ($maxBytes > 0 && $downloadedBytes > $maxBytes) {
                $sizeExceeded = true;
                return 0;
            }
            $offset = 0;
            while ($offset < $len) {
                $written = fwrite($fp, substr($data, $offset));
                if ($written === false || $written === 0) return 0;
                $offset += $written;
            }
            return $len;
        },
    ];
    if ($refererIsSafe) {
        $curlOpts[CURLOPT_REFERER] = $referer;
    }
    curl_setopt_array($ch, $curlOpts);

    $result = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);
    fclose($fp);

    if ($sizeExceeded) {
        @unlink($savePath);
        sendJson(['success' => false, 'message' => $t['err_size_exceeded']]);
    }

    if (!$result || $httpCode < 200 || $httpCode >= 300 || !file_exists($savePath) || filesize($savePath) === 0) {
        @unlink($savePath);
        sendJson([
            'success' => false,
            'message' => $t['err_download_failed']
                . ($httpCode ? " ({$t['status_code']}: {$httpCode})" : '')
                . ($error ? " - {$error}" : '')
        ]);
    }

    // تولید لینک مستقیم و هش SHA-256
    $relUrlPath = rawurlencode($CONFIG['download_dir'])
        . ($subDir !== '' ? '/' . implode('/', array_map('rawurlencode', explode('/', $subDir))) : '')
        . '/' . rawurlencode($filename);
    $directUrl = getBaseUrl() . '/' . $relUrlPath;
    $sizeFormatted = formatBytes(filesize($savePath));
    $sha256 = hash_file('sha256', $savePath);

    sendJson([
        'success' => true,
        'filename' => ($subDir !== '' ? $subDir . '/' : '') . $filename,
        'size' => $sizeFormatted,
        'sha256' => $sha256,
        'direct_url' => $directUrl,
        'message' => sprintf($t['success_saved'], $filename, $sizeFormatted)
    ]);
}

$existingFiles = ($isAuthenticated && $CONFIG['enable_file_manager'])
    ? listDownloadedFiles($CONFIG['download_dir'])
    : [];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" dir="<?= $t['dir'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['page_title'], ENT_QUOTES, 'UTF-8') ?></title>
    <!-- فونت‌های مدرن فارسی و انگلیسی (Vazirmatn + Inter + JetBrains Mono) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --font-sans: 'Vazirmatn', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            --bg-dark: #090d16;
            --card-bg: rgba(15, 23, 42, 0.82);
            --border-color: rgba(255, 255, 255, 0.1);
            --primary: #6366f1;
            --accent: #06b6d4;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            font-family: var(--font-sans);
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 85% 15%, rgba(79, 70, 229, 0.35), transparent 38%),
                radial-gradient(circle at 15% 85%, rgba(8, 145, 178, 0.3), transparent 38%),
                var(--bg-dark);
            color: var(--text-main);
            padding: 84px 18px 32px;
            position: relative;
        }

        code, .mono {
            font-family: var(--font-mono);
        }

        /* دکمه تغییر زبان گوشه بالا-چپ */
        .lang-switch {
            position: fixed;
            top: 18px;
            left: 20px;
            z-index: 100;
            text-decoration: none;
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(14px);
            padding: 9px 15px;
            border-radius: 13px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .lang-switch:hover {
            background: rgba(30, 41, 59, 0.95);
            transform: translateY(-2px);
            color: #fff;
        }

        /* لوگوی گیت‌هاب گوشه بالا-راست */
        .github-badge {
            position: fixed;
            top: 18px;
            right: 20px;
            z-index: 100;
            text-decoration: none;
            color: #f8fafc;
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(14px);
            padding: 9px 15px;
            border-radius: 13px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .github-badge:hover {
            background: rgba(30, 41, 59, 0.95);
            border-color: rgba(99, 102, 241, 0.5);
            transform: translateY(-2px);
        }

        .github-badge svg {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }

        .container {
            width: 100%;
            max-width: 680px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .security-banner {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: #fcd34d;
            padding: 12px 16px;
            border-radius: 16px;
            font-size: 13px;
            line-height: 1.7;
            text-align: center;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45);
        }

        .icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 14px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            box-shadow: 0 12px 30px rgba(99, 102, 241, 0.35);
        }

        h1 {
            text-align: center;
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .subtitle {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 24px;
            font-size: 14px;
            line-height: 1.7;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .url-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: #0b1120;
            border: 1px solid #334155;
            border-radius: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .url-wrapper:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18);
        }

        .url-wrapper input {
            border: none;
            background: transparent;
            box-shadow: none !important;
        }

        .quick-actions {
            display: flex;
            gap: 6px;
            padding: 0 8px;
        }

        .mini-btn {
            background: #1e293b;
            border: 1px solid #334155;
            color: #cbd5e1;
            padding: 6px 10px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.15s;
        }

        .mini-btn:hover {
            background: #334155;
            color: #fff;
            transform: none;
            box-shadow: none;
        }

        .input-row {
            display: flex;
            gap: 10px;
        }

        input {
            flex: 1;
            min-width: 0;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #334155;
            background: #0b1120;
            color: #fff;
            outline: none;
            font-size: 14px;
            font-family: var(--font-mono);
            direction: ltr;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            font-family: var(--font-sans);
            color: #64748b;
            text-align: <?= $lang === 'fa' ? 'right' : 'left' ?>;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18);
        }

        .primary-btn {
            border: 0;
            padding: 14px 26px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
            width: 100%;
        }

        .primary-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(99, 102, 241, 0.35);
        }

        .primary-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .advanced-toggle {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            padding: 4px 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            align-self: flex-start;
        }

        .advanced-toggle:hover {
            color: #e2e8f0;
        }

        .advanced-panel {
            display: none;
            flex-direction: column;
            gap: 10px;
            padding: 14px;
            border-radius: 16px;
            background: rgba(11, 17, 32, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .advanced-panel.open {
            display: flex;
        }

        .progress-box {
            display: none;
            margin-top: 22px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 600;
        }

        .progress {
            height: 10px;
            overflow: hidden;
            border-radius: 20px;
            background: #1e293b;
        }

        .progress-bar {
            width: 0%;
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s ease;
        }

        .progress-bar.indeterminate {
            width: 100%;
            background: linear-gradient(90deg, #4f46e5, #06b6d4, #4f46e5);
            background-size: 200% 100%;
            animation: wave 1.4s linear infinite;
        }

        @keyframes wave {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .status {
            margin-top: 14px;
            padding: 14px;
            border-radius: 14px;
            background: rgba(30, 41, 59, 0.72);
            color: #cbd5e1;
            font-size: 13.5px;
            text-align: center;
            line-height: 1.7;
        }

        .status.success {
            border: 1px solid rgba(74, 222, 128, 0.28);
            color: #4ade80;
        }

        .status.error {
            border: 1px solid rgba(248, 113, 113, 0.28);
            color: #f87171;
        }

        .result-meta {
            display: none;
            flex-direction: column;
            gap: 10px;
            margin-top: 14px;
        }

        .result-link-box {
            display: flex;
            background: #0b1120;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 8px;
            gap: 8px;
            align-items: center;
        }

        .result-link-box input {
            padding: 8px 10px;
            font-size: 13px;
            border: none;
            background: transparent;
        }

        .action-btn {
            padding: 9px 14px;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 10px;
            background: #1e293b;
            border: 1px solid #475569;
            color: #f8fafc;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.15s;
        }

        .action-btn:hover {
            background: #334155;
        }

        .hash-box {
            font-size: 12px;
            color: var(--text-muted);
            background: rgba(11, 17, 32, 0.6);
            padding: 8px 12px;
            border-radius: 10px;
            word-break: break-all;
            direction: ltr;
            text-align: left;
        }

        .files-card h2 {
            margin: 0 0 14px;
            font-size: 16px;
            font-weight: 700;
            color: #e2e8f0;
        }

        .file-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(11, 17, 32, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .file-info {
            min-width: 0;
            flex: 1;
        }

        .file-name {
            font-family: var(--font-mono);
            font-size: 13px;
            color: #f1f5f9;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            direction: ltr;
            text-align: <?= $lang === 'fa' ? 'right' : 'left' ?>;
        }

        .file-sub {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .file-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .del-btn {
            border-color: rgba(248, 113, 113, 0.35);
            color: #fca5a5;
        }

        .del-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        .footer {
            text-align: center;
            color: #64748b;
            margin-top: 20px;
            font-size: 12.5px;
        }

        @media (max-width: 580px) {
            body {
                padding-top: 76px;
            }
            .lang-switch, .github-badge {
                top: 12px;
                padding: 7px 12px;
                font-size: 12px;
            }
            .lang-switch { left: 12px; }
            .github-badge { right: 12px; }
            .card {
                padding: 22px 16px;
            }
            .file-item {
                flex-direction: column;
                align-items: stretch;
            }
            .file-actions {
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>

<a href="?lang=<?= $nextLang ?>" class="lang-switch" title="Switch Language">
    🌐 <?= htmlspecialchars($t['lang_switch'], ENT_QUOTES, 'UTF-8') ?>
</a>

<a href="<?= htmlspecialchars($CONFIG['github_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="github-badge" title="GitHub Repository">
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
    </svg>
    <span><?= htmlspecialchars($t['github_label'], ENT_QUOTES, 'UTF-8') ?></span>
</a>

<div class="container">
    <?php if (!$pinConfigured): ?>
        <div class="security-banner"><?= $t['security_warn'] ?></div>
    <?php endif; ?>

    <div class="card">
        <?php if (!$isAuthenticated): ?>
            <div class="icon">🔒</div>
            <h1><?= htmlspecialchars($t['login_title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="subtitle"><?= htmlspecialchars($t['login_subtitle'], ENT_QUOTES, 'UTF-8') ?></div>

            <form id="loginForm">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="field-group">
                    <input type="password" id="pinInput" placeholder="<?= htmlspecialchars($t['pin_placeholder'], ENT_QUOTES, 'UTF-8') ?>" required>
                    <button type="submit" class="primary-btn" id="loginBtn"><?= htmlspecialchars($t['login_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </form>
            <div class="status error" id="loginError" style="display: none;"></div>
        <?php else: ?>
            <div class="icon">⚡</div>
            <h1><?= htmlspecialchars($t['app_title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="subtitle"><?= htmlspecialchars($t['app_subtitle'], ENT_QUOTES, 'UTF-8') ?></div>

            <form id="downloadForm">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="field-group">
                    <div class="url-wrapper">
                        <input
                            type="url"
                            id="url"
                            name="url"
                            placeholder="<?= htmlspecialchars($t['url_placeholder'], ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <div class="quick-actions">
                            <button type="button" class="mini-btn" id="pasteBtn"><?= htmlspecialchars($t['paste_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                            <button type="button" class="mini-btn" id="clearBtn"><?= htmlspecialchars($t['clear_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                        </div>
                    </div>

                    <button type="button" class="advanced-toggle" id="advToggle">
                        ⚙️ <?= htmlspecialchars($t['advanced_toggle'], ENT_QUOTES, 'UTF-8') ?>
                    </button>

                    <div class="advanced-panel" id="advPanel">
                        <input type="text" id="customName" name="custom_name" placeholder="<?= htmlspecialchars($t['custom_name_placeholder'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="text" id="subDir" name="sub_dir" placeholder="<?= htmlspecialchars($t['sub_dir_placeholder'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="url" id="referer" name="referer" placeholder="<?= htmlspecialchars($t['referer_placeholder'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="text" id="userAgent" name="user_agent" placeholder="<?= htmlspecialchars($t['ua_placeholder'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <button type="submit" class="primary-btn" id="downloadBtn"><?= htmlspecialchars($t['submit_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </form>

            <div class="progress-box" id="progressBox">
                <div class="progress-info">
                    <span id="statusText"><?= htmlspecialchars($t['transferring_title'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span id="fileSizeBadge" class="mono"></span>
                </div>
                <div class="progress">
                    <div class="progress-bar" id="progressBar"></div>
                </div>
                <div class="status" id="status"><?= htmlspecialchars($t['transferring_wait'], ENT_QUOTES, 'UTF-8') ?></div>

                <div class="result-meta" id="resultMeta">
                    <div class="result-link-box">
                        <input type="text" id="directUrlInput" readonly>
                        <button type="button" class="action-btn" id="copyBtn"><?= htmlspecialchars($t['copy_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                        <a href="#" target="_blank" rel="noopener noreferrer" class="action-btn" id="openLinkBtn"><?= htmlspecialchars($t['open_btn'], ENT_QUOTES, 'UTF-8') ?></a>
                    </div>
                    <div class="hash-box mono" id="shaBox"></div>
                </div>
            </div>

            <div class="footer">
                <?= sprintf(
                    $t['footer_note'],
                    htmlspecialchars($CONFIG['download_dir'], ENT_QUOTES, 'UTF-8'),
                    $CONFIG['max_size_mb'] > 0 ? $CONFIG['max_size_mb'] . ' MB' : $t['unlimited']
                ) ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($isAuthenticated && $CONFIG['enable_file_manager']): ?>
    <div class="card files-card">
        <h2>📁 <?= htmlspecialchars($t['files_title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <?php if (empty($existingFiles)): ?>
            <div class="subtitle" style="margin-bottom: 0;"><?= htmlspecialchars($t['no_files'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php else: ?>
            <div class="file-list" id="fileList">
                <?php foreach ($existingFiles as $item): ?>
                    <div class="file-item" data-file="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="file-info">
                            <div class="file-name" title="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <div class="file-sub mono"><?= htmlspecialchars($item['size'] . ' • ' . $item['date'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="file-actions">
                            <button type="button" class="action-btn copy-item-btn" data-url="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($t['copy_btn'], ENT_QUOTES, 'UTF-8') ?>
                            </button>
                            <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="action-btn">
                                <?= htmlspecialchars($t['open_btn'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <button type="button" class="action-btn del-btn delete-item-btn" data-file="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($t['delete_btn'], ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<script nonce="<?= htmlspecialchars($cspNonce, ENT_QUOTES, 'UTF-8') ?>">
const LANG = <?= json_encode($lang) ?>;
const UI = <?= json_encode($t, JSON_UNESCAPED_UNICODE) ?>;

// ورود با رمز عبور
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pin = document.getElementById('pinInput').value;
        const errBox = document.getElementById('loginError');
        const btn = document.getElementById('loginBtn');
        btn.disabled = true;

        const data = new FormData();
        data.append('action', 'login');
        data.append('pin', pin);
        data.append('lang', LANG);
        data.append('csrf_token', loginForm.querySelector('input[name=csrf_token]').value);

        try {
            const res = await fetch(window.location.href, { method: 'POST', body: data });
            const json = await res.json();
            if (json.success) {
                window.location.reload();
            } else {
                errBox.textContent = json.message || UI.login_error;
                errBox.style.display = 'block';
                btn.disabled = false;
            }
        } catch {
            errBox.textContent = UI.conn_error;
            errBox.style.display = 'block';
            btn.disabled = false;
        }
    });
}

// فرم اصلی دانلود
const downloadForm = document.getElementById('downloadForm');
if (downloadForm) {
    const urlInput = document.getElementById('url');
    const pasteBtn = document.getElementById('pasteBtn');
    const clearBtn = document.getElementById('clearBtn');
    const advToggle = document.getElementById('advToggle');
    const advPanel = document.getElementById('advPanel');
    const button = document.getElementById('downloadBtn');
    const progressBox = document.getElementById('progressBox');
    const progressBar = document.getElementById('progressBar');
    const statusText = document.getElementById('statusText');
    const fileSizeBadge = document.getElementById('fileSizeBadge');
    const status = document.getElementById('status');
    const resultMeta = document.getElementById('resultMeta');
    const directUrlInput = document.getElementById('directUrlInput');
    const copyBtn = document.getElementById('copyBtn');
    const openLinkBtn = document.getElementById('openLinkBtn');
    const shaBox = document.getElementById('shaBox');

    advToggle.addEventListener('click', () => {
        advPanel.classList.toggle('open');
    });

    pasteBtn.addEventListener('click', async () => {
        try {
            const text = await navigator.clipboard.readText();
            if (text) urlInput.value = text.trim();
        } catch {
            urlInput.focus();
        }
    });

    clearBtn.addEventListener('click', () => {
        urlInput.value = '';
        urlInput.focus();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            progressBox.style.display = 'none';
        }
    });

    downloadForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const url = urlInput.value.trim();
        if (!url) return;

        button.disabled = true;
        button.textContent = UI.submitting_btn;

        progressBox.style.display = 'block';
        resultMeta.style.display = 'none';
        fileSizeBadge.textContent = '';
        progressBar.style.width = '100%';
        progressBar.classList.add('indeterminate');
        statusText.textContent = UI.transferring_title;
        status.textContent = UI.transferring_wait;
        status.className = 'status';

        const data = new FormData(downloadForm);
        data.append('lang', LANG);

        try {
            const res = await fetch(window.location.href, { method: 'POST', body: data });
            const response = await res.json();

            progressBar.classList.remove('indeterminate');

            if (response.success) {
                progressBar.style.width = '100%';
                statusText.textContent = UI.completed_title;
                fileSizeBadge.textContent = response.size || '';
                status.textContent = response.message;
                status.className = 'status success';

                directUrlInput.value = response.direct_url;
                openLinkBtn.href = response.direct_url;
                shaBox.textContent = UI.sha256_label + ' ' + (response.sha256 || '');
                resultMeta.style.display = 'flex';
            } else {
                progressBar.style.width = '0%';
                statusText.textContent = UI.error_title;
                status.textContent = response.message || UI.err_download_failed;
                status.className = 'status error';
            }
        } catch {
            progressBar.classList.remove('indeterminate');
            progressBar.style.width = '0%';
            statusText.textContent = UI.error_title;
            status.textContent = UI.conn_error;
            status.className = 'status error';
        } finally {
            button.disabled = false;
            button.textContent = UI.submit_btn;
        }
    });

    copyBtn.addEventListener('click', () => {
        navigator.clipboard.writeText(directUrlInput.value).then(() => {
            copyBtn.textContent = UI.copied_btn;
            setTimeout(() => copyBtn.textContent = UI.copy_btn, 2000);
        });
    });

    // مدیریت فایل‌های موجود
    document.querySelectorAll('.copy-item-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            navigator.clipboard.writeText(btn.dataset.url).then(() => {
                const orig = btn.textContent;
                btn.textContent = UI.copied_btn;
                setTimeout(() => btn.textContent = orig, 1800);
            });
        });
    });

    document.querySelectorAll('.delete-item-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const file = btn.dataset.file;
            btn.disabled = true;
            const data = new FormData();
            data.append('action', 'delete');
            data.append('file', file);
            data.append('csrf_token', downloadForm.querySelector('input[name=csrf_token]').value);
            data.append('lang', LANG);

            try {
                const res = await fetch(window.location.href, { method: 'POST', body: data });
                const json = await res.json();
                if (json.success) {
                    const row = btn.closest('.file-item');
                    if (row) row.remove();
                } else {
                    btn.disabled = false;
                }
            } catch {
                btn.disabled = false;
            }
        });
    });
}
</script>

</body>
</html>