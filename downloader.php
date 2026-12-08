<?php
/**
 * Remote URL to Host Downloader (Bilingual: FA / EN)
 * انتقال مستقیم فایل از لینک به هاست بدون نیاز به دانلود و آپلود مجدد
 *
 * @license MIT
 */

declare(strict_types=1);

// =========================================================================
// تنظیمات کاربر / User Configuration
// =========================================================================
$CONFIG = [
    // زبان پیش‌فرض صفحه: 'fa' برای فارسی یا 'en' برای انگلیسی
    'default_lang' => 'fa',

    // رمز عبور برای محافظت از صفحه (اگر خالی '' باشد بدون رمز باز می‌شود - حتماً رمز بگذارید)
    'access_pin' => '',

    // نام پوشه ذخیره‌سازی فایل‌ها / Folder name for downloaded files
    'download_dir' => 'downloads',

    // حداکثر حجم مجاز برای هر فایل به مگابایت (0 برای نامحدود) / Max file size in MB (0 = unlimited)
    'max_size_mb' => 2048,

    // پسوندهای خطرناک و اجرایی که دانلود آن‌ها مسدود است / Blocked executable extensions
    'blocked_extensions' => [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar',
        'exe', 'sh', 'bash', 'bat', 'cmd', 'com', 'scr', 'vbs', 'js',
        'cgi', 'pl', 'py', 'rb', 'jsp', 'asp', 'aspx', 'htaccess', 'htpasswd'
    ],
];

// =========================================================================
// دیکشنری دوزبانه / Bilingual Dictionary (FA & EN)
// =========================================================================
$MESSAGES = [
    'fa' => [
        'dir' => 'rtl',
        'page_title' => 'دانلودر مستقیم به هاست',
        'login_title' => 'ورود به دانلودر',
        'login_subtitle' => 'برای استفاده از دانلودر سرور، رمز عبور را وارد کنید',
        'pin_placeholder' => 'رمز عبور...',
        'login_btn' => 'ورود',
        'login_error' => 'رمز عبور اشتباه است.',
        'conn_error' => 'خطا در ارتباط با سرور یا اتمام زمان اجرا.',
        'unauthorized' => 'دسترسی غیرمجاز. ابتدا وارد شوید.',
        'app_title' => 'انتقال مستقیم به هاست',
        'app_subtitle' => 'لینک را وارد کنید تا بدون نیاز به دانلود و آپلود مجدد، مستقیم روی هاست ذخیره شود',
        'url_placeholder' => 'https://example.com/archive.zip',
        'custom_name_placeholder' => 'نام دلخواه فایل (اختیاری - مثال: backup.zip)',
        'submit_btn' => 'انتقال به هاست',
        'submitting_btn' => 'در حال انتقال...',
        'transferring_title' => 'در حال انتقال مستقیم روی هاست...',
        'transferring_wait' => 'لطفاً تا پایان انتقال فایل صبر کنید...',
        'completed_title' => 'انتقال تکمیل شد ✓',
        'error_title' => 'خطا در انتقال',
        'copy_btn' => 'کپی لینک',
        'copied_btn' => 'کپی شد ✓',
        'footer_note' => 'فایل‌ها در پوشه <strong>%s/</strong> ذخیره می‌شوند.',
        'err_invalid_url' => 'لینک وارد شده معتبر یا مجاز نیست.',
        'err_max_size' => 'حجم فایل (%s) بیشتر از سقف مجاز (%s MB) است.',
        'err_blocked_ext' => 'دانلود فایل با پسوند .%s به دلایل امنیتی مجاز نیست.',
        'err_create_file' => 'امکان ایجاد فایل در پوشه دانلود وجود ندارد. دسترسی پوشه را بررسی کنید.',
        'err_size_exceeded' => 'حجم فایل حین دانلود از سقف مجاز فراتر رفت و متوقف شد.',
        'err_download_failed' => 'دانلود ناموفق بود.',
        'status_code' => 'کد وضعیت',
        'success_saved' => 'فایل «%s» (%s) آماده استفاده است.',
        'lang_switch' => 'English',
    ],
    'en' => [
        'dir' => 'ltr',
        'page_title' => 'Remote URL to Host Downloader',
        'login_title' => 'Downloader Login',
        'login_subtitle' => 'Enter your access password to use the server downloader',
        'pin_placeholder' => 'Password...',
        'login_btn' => 'Login',
        'login_error' => 'Incorrect password.',
        'conn_error' => 'Server connection error or execution timeout.',
        'unauthorized' => 'Unauthorized access. Please log in first.',
        'app_title' => 'Direct Transfer to Host',
        'app_subtitle' => 'Paste a direct URL to fetch the file straight onto your server without re-uploading',
        'url_placeholder' => 'https://example.com/archive.zip',
        'custom_name_placeholder' => 'Custom filename (optional - e.g. backup.zip)',
        'submit_btn' => 'Transfer to Host',
        'submitting_btn' => 'Transferring...',
        'transferring_title' => 'Transferring Server-to-Server...',
        'transferring_wait' => 'Please wait until the transfer completes...',
        'completed_title' => 'Transfer Completed ✓',
        'error_title' => 'Transfer Failed',
        'copy_btn' => 'Copy Link',
        'copied_btn' => 'Copied ✓',
        'footer_note' => 'Files are saved inside the <strong>%s/</strong> directory.',
        'err_invalid_url' => 'The provided URL is invalid or not allowed.',
        'err_max_size' => 'File size (%s) exceeds the maximum allowed limit (%s MB).',
        'err_blocked_ext' => 'Downloading .%s files is blocked for security reasons.',
        'err_create_file' => 'Unable to create file in the download directory. Check folder permissions.',
        'err_size_exceeded' => 'Download aborted because file size exceeded the allowed limit.',
        'err_download_failed' => 'Download failed.',
        'status_code' => 'HTTP Status',
        'success_saved' => 'File "%s" (%s) is ready to use.',
        'lang_switch' => 'فارسی',
    ],
];

// =========================================================================
// مدیریت زبان و نشست / Session & Language Handling
// =========================================================================
session_start();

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

function isUrlSafe(string $url): bool
{
    $parts = parse_url($url);
    if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
        return false;
    }

    $scheme = strtolower($parts['scheme']);
    if (!in_array($scheme, ['http', 'https'], true)) {
        return false;
    }

    $host = $parts['host'];
    $ip = gethostbyname($host);

    if (filter_var($ip, FILTER_VALIDATE_IP)) {
        $isPrivateOrReserved = !filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );
        if ($isPrivateOrReserved) {
            return false;
        }
    }

    return true;
}

function sanitizeFilename(string $filename): string
{
    $filename = basename($filename);
    $filename = preg_replace('/[^\p{L}\p{N}._-]/u', '_', $filename);
    $filename = trim($filename, '._');
    return $filename !== '' ? $filename : 'file_' . date('Ymd_His');
}

function ensureDownloadDirectory(string $dirName): string
{
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . $dirName;
    if (!is_dir($fullPath)) {
        mkdir($fullPath, 0755, true);
    }

    // ایجاد فایل .htaccess برای جلوگیری از اجرای اسکریپت‌ها در پوشه دانلود
    $htaccessPath = $fullPath . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccessPath)) {
        $rules = "Options -Indexes\n"
               . "<FilesMatch \"\\.(php|php[3-8]|phtml|phar|pl|py|jsp|asp|sh|cgi)$\">\n"
               . "    Require all denied\n"
               . "</FilesMatch>\n";
        @file_put_contents($htaccessPath, $rules);
    }

    return $fullPath;
}

// =========================================================================
// مدیریت احراز هویت / Authentication Handling
// =========================================================================
$pinRequired = $CONFIG['access_pin'] !== '';
$isAuthenticated = !$pinRequired || (!empty($_SESSION['downloader_auth']) && $_SESSION['downloader_auth'] === true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $pin = (string)($_POST['pin'] ?? '');
    if (hash_equals($CONFIG['access_pin'], $pin)) {
        $_SESSION['downloader_auth'] = true;
        sendJson(['success' => true]);
    }
    sendJson(['success' => false, 'message' => $t['login_error']], 401);
}

// =========================================================================
// پردازش درخواست دانلود فایل / File Transfer Handler
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isAuthenticated) {
        sendJson(['success' => false, 'message' => $t['unauthorized']], 403);
    }

    @set_time_limit(0);
    @ini_set('memory_limit', '256M');

    $url = trim((string)($_POST['url'] ?? ''));
    $customName = trim((string)($_POST['custom_name'] ?? ''));

    if (!$url || !filter_var($url, FILTER_VALIDATE_URL) || !isUrlSafe($url)) {
        sendJson(['success' => false, 'message' => $t['err_invalid_url']]);
    }

    // پیش‌بررسی هدرها (HEAD Request) برای یافتن نام فایل و حجم
    $headCh = curl_init($url);
    curl_setopt_array($headCh, [
        CURLOPT_NOBODY => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
    ]);
    $headersRaw = curl_exec($headCh);
    $contentLength = (int)curl_getinfo($headCh, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    $effectiveUrl = (string)curl_getinfo($headCh, CURLINFO_EFFECTIVE_URL);
    curl_close($headCh);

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

    // بررسی پسوند فایل / Check extension
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if ($ext !== '' && in_array($ext, $CONFIG['blocked_extensions'], true)) {
        sendJson(['success' => false, 'message' => sprintf($t['err_blocked_ext'], $ext)]);
    }

    $downloadDir = ensureDownloadDirectory($CONFIG['download_dir']);
    $savePath = $downloadDir . DIRECTORY_SEPARATOR . $filename;

    // جلوگیری از بازنویسی فایل همنام / Prevent overwriting existing file
    if (file_exists($savePath)) {
        $nameOnly = pathinfo($filename, PATHINFO_FILENAME);
        $extensionPart = $ext !== '' ? '.' . $ext : '';
        $filename = $nameOnly . '_' . date('His') . $extensionPart;
        $savePath = $downloadDir . DIRECTORY_SEPARATOR . $filename;
    }

    $fp = @fopen($savePath, 'wb');
    if (!$fp) {
        sendJson(['success' => false, 'message' => $t['err_create_file']]);
    }

    $maxBytes = $CONFIG['max_size_mb'] > 0 ? ($CONFIG['max_size_mb'] * 1024 * 1024) : 0;
    $downloadedBytes = 0;
    $sizeExceeded = false;

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        CURLOPT_WRITEFUNCTION => function ($ch, $data) use ($fp, &$downloadedBytes, $maxBytes, &$sizeExceeded) {
            $len = strlen($data);
            $downloadedBytes += $len;
            if ($maxBytes > 0 && $downloadedBytes > $maxBytes) {
                $sizeExceeded = true;
                return 0;
            }
            return fwrite($fp, $data);
        },
    ]);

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

    // ساخت لینک مستقیم فایل روی هاست / Generate direct URL on host
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $directUrl = $scheme . '://' . $host . $scriptDir . '/' . rawurlencode($CONFIG['download_dir']) . '/' . rawurlencode($filename);
    $sizeFormatted = formatBytes(filesize($savePath));

    sendJson([
        'success' => true,
        'filename' => $filename,
        'size' => $sizeFormatted,
        'direct_url' => $directUrl,
        'message' => sprintf($t['success_saved'], $filename, $sizeFormatted)
    ]);
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" dir="<?= $t['dir'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['page_title'], ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Tahoma, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background:
                radial-gradient(circle at top right, #4f46e5, transparent 35%),
                radial-gradient(circle at bottom left, #0891b2, transparent 35%),
                #0f172a;
            color: #fff;
            padding: 85px 20px 24px;
            position: relative;
        }

        /* دکمه تغییر زبان گوشه بالا-چپ */
        .lang-switch {
            position: fixed;
            top: 18px;
            left: 20px;
            z-index: 100;
            text-decoration: none;
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(12px);
            padding: 10px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .lang-switch:hover {
            background: rgba(30, 41, 59, 0.9);
            transform: translateY(-2px);
            color: #fff;
        }

        /* لوگوی گوشه راست بالا */
        .brand-logo {
            position: fixed;
            top: 18px;
            right: 20px;
            z-index: 100;
            display: flex;
            align-items: center;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(12px);
            padding: 8px 14px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s ease;
        }

        .brand-logo:hover {
            transform: translateY(-2px);
        }

        .brand-logo img {
            height: 40px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .container {
            width: 100%;
            max-width: 620px;
        }

        .card {
            background: rgba(15, 23, 42, 0.84);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(18px);
            border-radius: 24px;
            padding: 34px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
        }

        .icon {
            width: 66px;
            height: 66px;
            margin: 0 auto 16px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.35);
        }

        h1 {
            text-align: center;
            margin: 0 0 8px;
            font-size: 24px;
        }

        .subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 26px;
            font-size: 14px;
            line-height: 1.6;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .input-row {
            display: flex;
            gap: 10px;
        }

        input {
            flex: 1;
            min-width: 0;
            padding: 15px 16px;
            border-radius: 14px;
            border: 1px solid #334155;
            background: #0f172a;
            color: #fff;
            outline: none;
            font-size: 14px;
            direction: ltr;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #64748b;
            text-align: <?= $lang === 'fa' ? 'right' : 'left' ?>;
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18);
        }

        button {
            border: 0;
            padding: 15px 24px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: #fff;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
            white-space: nowrap;
        }

        button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.35);
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .progress-box {
            display: none;
            margin-top: 24px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-size: 13px;
        }

        .progress {
            height: 12px;
            overflow: hidden;
            border-radius: 20px;
            background: #1e293b;
        }

        .progress-bar {
            width: 0%;
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(90deg, #6366f1, #06b6d4);
            transition: width 0.3s ease;
            position: relative;
        }

        .progress-bar.indeterminate {
            width: 100%;
            background: linear-gradient(90deg, #4f46e5, #06b6d4, #4f46e5);
            background-size: 200% 100%;
            animation: wave 1.5s linear infinite;
        }

        @keyframes wave {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .status {
            margin-top: 14px;
            padding: 14px;
            border-radius: 14px;
            background: rgba(30, 41, 59, 0.75);
            color: #cbd5e1;
            font-size: 13px;
            text-align: center;
            line-height: 1.7;
        }

        .status.success {
            border: 1px solid rgba(74, 222, 128, 0.25);
            color: #4ade80;
        }

        .status.error {
            border: 1px solid rgba(248, 113, 113, 0.25);
            color: #f87171;
        }

        .result-link-box {
            display: none;
            margin-top: 14px;
            background: #0b1120;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 10px;
            gap: 8px;
            align-items: center;
        }

        .result-link-box input {
            padding: 10px 12px;
            font-size: 13px;
            border: none;
            background: transparent;
        }

        .copy-btn {
            padding: 10px 16px;
            font-size: 12px;
            background: #1e293b;
            border: 1px solid #475569;
        }

        .copy-btn:hover {
            background: #334155;
        }

        .footer {
            text-align: center;
            color: #64748b;
            margin-top: 22px;
            font-size: 12px;
        }

        @media (max-width: 550px) {
            body {
                padding-top: 78px;
            }
            .brand-logo {
                top: 12px;
                right: 12px;
                padding: 6px 10px;
            }
            .brand-logo img {
                height: 30px;
            }
            .lang-switch {
                top: 12px;
                left: 12px;
                padding: 8px 12px;
                font-size: 12px;
            }
            .card {
                padding: 24px 18px;
            }
            .input-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<a href="?lang=<?= $nextLang ?>" class="lang-switch" title="Switch Language">
    🌐 <?= htmlspecialchars($t['lang_switch'], ENT_QUOTES, 'UTF-8') ?>
</a>

<a href="#" class="brand-logo" title="NovinDevs">
    <img src="https://art-ai.ir/wp-content/uploads/2026/10/novindevs.com_9d6ebf3d-389c-401e-a3da-740e58404120.webp" alt="Logo">
</a>

<div class="container">
    <div class="card">
        <?php if (!$isAuthenticated): ?>
            <div class="icon">🔒</div>
            <h1><?= htmlspecialchars($t['login_title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="subtitle"><?= htmlspecialchars($t['login_subtitle'], ENT_QUOTES, 'UTF-8') ?></div>

            <form id="loginForm">
                <div class="input-row">
                    <input type="password" id="pinInput" placeholder="<?= htmlspecialchars($t['pin_placeholder'], ENT_QUOTES, 'UTF-8') ?>" required>
                    <button type="submit" id="loginBtn"><?= htmlspecialchars($t['login_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </form>
            <div class="status error" id="loginError" style="display: none;"></div>
        <?php else: ?>
            <div class="icon">⚡</div>
            <h1><?= htmlspecialchars($t['app_title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="subtitle"><?= htmlspecialchars($t['app_subtitle'], ENT_QUOTES, 'UTF-8') ?></div>

            <form id="downloadForm">
                <div class="field-group">
                    <div class="input-row">
                        <input
                            type="url"
                            id="url"
                            name="url"
                            placeholder="<?= htmlspecialchars($t['url_placeholder'], ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <button type="submit" id="downloadBtn"><?= htmlspecialchars($t['submit_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                    </div>
                    <input
                        type="text"
                        id="customName"
                        name="custom_name"
                        placeholder="<?= htmlspecialchars($t['custom_name_placeholder'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
            </form>

            <div class="progress-box" id="progressBox">
                <div class="progress-info">
                    <span id="statusText"><?= htmlspecialchars($t['transferring_title'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span id="fileSizeBadge"></span>
                </div>
                <div class="progress">
                    <div class="progress-bar" id="progressBar"></div>
                </div>
                <div class="status" id="status"><?= htmlspecialchars($t['transferring_wait'], ENT_QUOTES, 'UTF-8') ?></div>

                <div class="result-link-box" id="resultLinkBox">
                    <input type="text" id="directUrlInput" readonly>
                    <button type="button" class="copy-btn" id="copyBtn"><?= htmlspecialchars($t['copy_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </div>

            <div class="footer">
                <?= sprintf($t['footer_note'], htmlspecialchars($CONFIG['download_dir'], ENT_QUOTES, 'UTF-8')) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
const LANG = <?= json_encode($lang) ?>;
const UI = <?= json_encode($t, JSON_UNESCAPED_UNICODE) ?>;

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

const downloadForm = document.getElementById('downloadForm');
if (downloadForm) {
    const urlInput = document.getElementById('url');
    const customNameInput = document.getElementById('customName');
    const button = document.getElementById('downloadBtn');
    const progressBox = document.getElementById('progressBox');
    const progressBar = document.getElementById('progressBar');
    const statusText = document.getElementById('statusText');
    const fileSizeBadge = document.getElementById('fileSizeBadge');
    const status = document.getElementById('status');
    const resultLinkBox = document.getElementById('resultLinkBox');
    const directUrlInput = document.getElementById('directUrlInput');
    const copyBtn = document.getElementById('copyBtn');

    downloadForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const url = urlInput.value.trim();
        if (!url) return;

        button.disabled = true;
        button.textContent = UI.submitting_btn;

        progressBox.style.display = 'block';
        resultLinkBox.style.display = 'none';
        fileSizeBadge.textContent = '';
        progressBar.style.width = '100%';
        progressBar.classList.add('indeterminate');
        statusText.textContent = UI.transferring_title;
        status.textContent = UI.transferring_wait;
        status.className = 'status';

        const data = new FormData();
        data.append('url', url);
        data.append('custom_name', customNameInput.value.trim());
        data.append('lang', LANG);

        try {
            const res = await fetch(window.location.href, {
                method: 'POST',
                body: data
            });
            const response = await res.json();

            progressBar.classList.remove('indeterminate');

            if (response.success) {
                progressBar.style.width = '100%';
                statusText.textContent = UI.completed_title;
                fileSizeBadge.textContent = response.size || '';
                status.textContent = response.message;
                status.className = 'status success';

                directUrlInput.value = response.direct_url;
                resultLinkBox.style.display = 'flex';
            } else {
                progressBar.style.width = '0%';
                statusText.textContent = UI.error_title;
                status.textContent = response.message || UI.err_download_failed;
                status.className = 'status error';
            }
        } catch (err) {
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
        directUrlInput.select();
        navigator.clipboard.writeText(directUrlInput.value).then(() => {
            copyBtn.textContent = UI.copied_btn;
            setTimeout(() => copyBtn.textContent = UI.copy_btn, 2000);
        });
    });
}
</script>

</body>
</html>