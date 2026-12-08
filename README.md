# ⚡ Remote URL to Host Downloader (`downloader.php`)

**Direct Server-to-Server File Transfer Tool (Bilingual: English & Persian)**  
**انتقال مستقیم فایل از لینک به هاست بدون نیاز به دانلود و آپلود مجدد**

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%208.0-777BB4.svg)](https://www.php.net/)
[![Bilingual](https://img.shields.io/badge/UI-English%20%7C%20%D9%81%D8%A7%D8%B1%D8%B3%DB%8C-06b6d4.svg)](#)

[🇬🇧 English Documentation](#-english) | [🇮🇷 مستندات فارسی](#-فارسی)

[![Latest Release](https://img.shields.io/github/v/release/aliali0251/remote-host-downloader?display_name=tag)](https://github.com/aliali0251/remote-host-downloader/releases)

## 🔐 Security Update — 1.1.0

Version **1.1.0** strengthens the downloader's browser-side security policy:

- Adds a nonce-based **Content-Security-Policy (CSP)** for the application script.
- Restricts script execution to same-origin resources and the per-response nonce; `unsafe-inline` is not enabled for scripts.
- Adds **HTTP Strict-Transport-Security (HSTS)** with a one-year max-age on HTTPS responses.
- Keeps HSTS scoped to this hostname; `includeSubDomains` and `preload` are intentionally omitted until every subdomain is confirmed HTTPS-ready.
- Adds automated response-header regression tests and PHP 8.0–8.4 CI coverage.

See [CHANGELOG.md](CHANGELOG.md) for release notes. These repository changes do not automatically update an already deployed copy on your hosting account; upload the reviewed `downloader.php` to deploy them.

---

## 🇬🇧 English

A **lightweight, single-file, open-source PHP utility** built to eliminate the slow workflow of downloading large files to your local computer and re-uploading them to your web host. Paste any direct URL, and your server fetches the file directly (**Server-to-Server**), verifies its integrity with **SHA-256**, and provides a one-click copyable direct link.

### ✨ Key Features
* **Direct Server-to-Server Transfer:** Cuts bandwidth usage and transfer time in half.
* **Modern Typography & Bilingual UI (`EN` / `FA`):** Powered by **Vazirmatn**, **Inter**, and **JetBrains Mono** with instant RTL/LTR layout switching.
* **Built-in File Manager:** View existing files inside `downloads/`, copy their direct URLs, open them in a new tab, or delete them cleanly.
* **Advanced Transfer Controls:** Optional custom filename, target subdirectory (e.g., `zips/`), custom `Referer`, and custom `User-Agent`.
* **SHA-256 Checksum:** Automatically calculates and displays the SHA-256 hash after every download.
* **Production-Ready Security:**
  * Password/PIN authentication (`access_pin`) with automatic warning banner when left empty.
  * Blocks dangerous executable file extensions (`.php`, `.phtml`, `.exe`, `.sh`, etc.).
  * SSRF protection against localhost and private network IP ranges.
  * Auto-generates `.htaccess` inside `downloads/` to disable script execution and directory indexing.

### 🚀 Installation & Configuration
1. Download `downloader.php` (or clone this repository).
2. Edit the `$CONFIG` array at the top of `downloader.php`:
   ```php
   $CONFIG = [
       'default_lang'        => 'en', // 'fa' or 'en'
       'access_pin'          => 'YourStrongPassword123',
       'download_dir'        => 'downloads',
       'max_size_mb'         => 2048,
       'enable_file_manager' => true,
       'github_url'          => 'https://github.com/aliali0251/remote-host-downloader',
   ];
   ```
3. Upload `downloader.php` to your server (requires PHP 8.0+ with `cURL` enabled).
4. Open it in your browser, paste a link, and click **Transfer to Host**.

---

## 🇮🇷 فارسی

یک اسکریپت **تک‌فایلی، سبک و متن‌باز (PHP)** برای حذف مرحله زمان‌بر «دانلود فایل روی سیستم شخصی و آپلود مجدد به هاست». کافی است لینک مستقیم فایل را وارد کنید تا سرور شما فایل را مستقیماً از مبدا دریافت کند (**Server-to-Server**)، هش **SHA-256** آن را محاسبه کند و لینک مستقیم آماده برای کپی به شما بدهد.

### ✨ ویژگی‌های کلیدی
* **انتقال مستقیم سرور به سرور:** صرفه‌جویی کامل در حجم اینترنت و نصف شدن زمان انتقال فایل.
* **تایپوگرافی مدرن و رابط دوزبانه (`FA` / `EN`):** طراحی‌شده با فونت‌های **وزیرمتن (Vazirmatn)**، **Inter** و **JetBrains Mono** همراه با تغییر آنی چیدمان راست‌به‌چپ و چپ‌به‌راست.
* **مدیریت فایل داخلی:** نمایش لیست فایل‌های دانلودشده، کپی لینک مستقیم، باز کردن در تب جدید و حذف فایل‌ها از روی هاست.
* **تنظیمات پیشرفته دانلود:** امکان تعیین نام دلخواه، پوشه فرعی (مثلاً `zips`)، هدر `Referer` و `User-Agent` اختصاصی.
* **محاسبه هش SHA-256:** نمایش کد هش فایل پس از اتمام دانلود برای اطمینان از سلامت فایل.
* **امنیت استاندارد برای انتشار عمومی:**
  * قفل رمز عبور (`access_pin`) همراه با بنر هشدار خودکار در صورت خالی بودن رمز.
  * مسدودسازی پسوندهای اجرایی خطرناک (`.php`, `.exe`, `.sh`, ...).
  * محافظت در برابر حملات `SSRF` و آی‌پی‌های داخلی شبکه.
  * ساخت خودکار فایل `.htaccess` در پوشه دانلود برای غیرفعال کردن اجرای اسکریپت‌ها.

### 🚀 نصب و راه‌اندازی
1. فایل `downloader.php` را دریافت کنید.
2. در ابتدای فایل، آرایه تنظیمات `$CONFIG` را مطابق نیاز خود ویرایش کنید:
   ```php
   $CONFIG = [
       'default_lang'        => 'fa', // 'fa' یا 'en'
       'access_pin'          => 'YourStrongPassword123',
       'download_dir'        => 'downloads',
       'max_size_mb'         => 2048,
       'enable_file_manager' => true,
       'github_url'          => 'https://github.com/aliali0251/remote-host-downloader',
   ];
   ```
3. فایل `downloader.php` را در هاست خود آپلود کنید (نیازمند PHP 8.0 به بالا و فعال بودن افزونه `cURL`).
4. آدرس فایل را در مرورگر باز کنید، لینک را پیست کنید و روی **«انتقال به هاست»** بزنید.

## 📄 License / لایسنس
This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.