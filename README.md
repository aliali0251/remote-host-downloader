<div align="center">

# ⚡ Remote URL to Host Downloader (`downloader.php`)
### انتقال مستقیم فایل از لینک به هاست (بدون نیاز به دانلود و آپلود مجدد)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4.svg)](https://www.php.net/)
[![Bilingual](https://img.shields.io/badge/UI-Persian%20%2F%20English-10b981.svg)](#)

**[🇬🇧 English Documentation](#-english)** | **[🇮🇷 مستندات فارسی](#-فارسی)**

</div>

---

## 🇬🇧 English

A **lightweight, single-file, open-source PHP script** designed to eliminate the time-consuming process of downloading large files to your local machine and re-uploading them to your web host. Simply paste the direct URL, and your server will fetch the file directly (Server-to-Server) and generate a ready-to-copy direct link.

### ✨ Features
* **Direct Server-to-Server Transfer:** Saves your local bandwidth and cuts transfer time in half.
* **Bilingual UI (English / Persian):** Instant one-click language toggle (`FA` / `EN`) with automatic RTL/LTR layout switching.
* **Single-File & Zero Dependencies:** No database or Composer required—just upload `downloader.php` and run it.
* **Smart Filename Detection:** Automatically extracts the real filename from `Content-Disposition` headers or URLs, with an optional custom filename field.
* **Instant Direct Link:** Displays the final file size and a one-click copyable direct URL once completed.
* **Built-in Security:**
  * Optional PIN/Password protection (`access_pin`).
  * Blocks dangerous executable extensions (`.php`, `.exe`, `.sh`, `.phtml`, etc.).
  * SSRF protection against internal/private network requests.
  * Auto-generates an `.htaccess` inside `downloads/` to prevent script execution.

### 🚀 Installation & Usage
1. Download `downloader.php`.
2. Open the file and configure the `$CONFIG` array at the top (strongly recommended to set an `access_pin` and `default_lang`):
   ```php
   $CONFIG = [
       'default_lang' => 'en', // 'fa' or 'en'
       'access_pin'   => '123456', // Set a strong password
       'download_dir' => 'downloads',
       'max_size_mb'  => 2048,
   ];
   ```
3. Upload `downloader.php` to your web host.
4. Open the URL in your browser, paste the target file link, and click **Transfer to Host**.

---

## 🇮🇷 فارسی

یک اسکریپت **تک‌فایلی، سبک و متن‌باز (PHP)** برای حذف مرحله زمان‌بر «دانلود فایل روی سیستم شخصی و آپلود مجدد به هاست». کافی است لینک مستقیم فایل را وارد کنید تا فایل مستقیماً از سرور مبدا روی هاست شما ذخیره شود و لینک مستقیم آن را تحویل بگیرید.

### ✨ ویژگی‌ها
* **انتقال مستقیم سرور به سرور (Server-to-Server):** صرفه‌جویی کامل در حجم اینترنت و زمان شما.
* **رابط کاربری دوزبانه (فارسی / انگلیسی):** تغییر آنی زبان با یک کلیک همراه با تغییر خودکار چیدمان راست‌به‌چپ (RTL) و چپ‌به‌راست (LTR).
* **تک‌فایلی و بدون نیاز به دیتابیس:** فقط فایل `downloader.php` را روی هاست آپلود و اجرا کنید.
* **تشخیص خودکار نام فایل:** استخراج نام واقعی فایل از هدر `Content-Disposition` یا لینک، همراه با فیلد تعیین نام دلخواه.
* **لینک مستقیم آماده برای کپی:** نمایش حجم نهایی فایل و لینک مستقیم روی هاست بلافاصله پس از اتمام انتقال.
* **امنیت استاندارد برای انتشار عمومی:**
  * امکان تنظیم رمز عبور (`access_pin`) در بالای فایل.
  * مسدودسازی پسوندهای اجرایی خطرناک (`.php`, `.exe`, `.sh`, ...).
  * محافظت در برابر درخواست‌های داخلی شبکه (`SSRF Protection`).
  * ایجاد خودکار فایل `.htaccess` در پوشه `downloads/` برای جلوگیری از اجرای اسکریپت‌ها.

### 🚀 نحوه نصب و استفاده
1. فایل `downloader.php` را دانلود کنید.
2. در ابتدای فایل، بخش تنظیمات (`$CONFIG`) را ویرایش کنید (توصیه می‌شود حتماً مقدار `access_pin` را تنظیم کنید):
   ```php
   $CONFIG = [
       'default_lang' => 'fa', // 'fa' یا 'en'
       'access_pin'   => '123456', // رمز ورود به صفحه
       'download_dir' => 'downloads',
       'max_size_mb'  => 2048,
   ];
   ```
3. فایل `downloader.php` را در مسیر دلخواه هاست خود آپلود کنید.
4. آدرس فایل را در مرورگر باز کنید، لینک فایل مورد نظر را وارد کنید و روی **«انتقال به هاست»** کلیک کنید.

---

## ⚠️ Security Notice / نکات امنیتی
* **EN:** Always set a strong `access_pin` before hosting this script publicly so unauthorized users cannot fill up your server disk space.
* **FA:** قبل از قرار دادن این فایل روی هاست عمومی، حتماً متغیر `access_pin` را با یک رمز قوی تنظیم کنید تا افراد ناشناس فضای هاست شما را پر نکنند.

## 📄 License / لایسنس
Released under the **MIT License**. Free to use, modify, and distribute.