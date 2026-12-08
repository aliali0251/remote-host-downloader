# ⚡ Remote URL to Host Downloader

**A lightweight, single-file PHP server-to-server downloader with a bilingual English/Persian interface.**

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4.svg)](https://www.php.net/)
[![Languages](https://img.shields.io/badge/UI-English%20%7C%20Persian-06b6d4.svg)](#)

[🇬🇧 English](#english) · [🇮🇷 فارسی](#فارسی)

---

## English

Paste a direct file URL and let your hosting server fetch the file directly. This avoids downloading the file to your computer and uploading it again.

### Features
- **Server-to-server transfer:** The hosting server retrieves the remote file.
- **Bilingual interface:** English and Persian with RTL/LTR layout support.
- **File manager:** List, open, copy links to, and delete downloaded files.
- **Transfer options:** Custom filename, subdirectory, Referer, and User-Agent.
- **SHA-256 hash:** Calculates and displays the downloaded file's hash. It does not compare the hash against a trusted publisher checksum.
- **Configurable limits:** Access PIN and maximum file size.
- **Security controls:** CSRF tokens, session ID regeneration after login, public-IP destination validation, pinned DNS resolution, and no automatic redirect following.

### Installation
1. Download `downloader.php`.
2. Edit the `$CONFIG` array near the top of the file. Set a long, unique `access_pin`.
3. Upload the file to a PHP 8.0+ host with the cURL extension enabled.
4. Open the script and enter a direct file URL. Redirecting URLs are intentionally rejected; use the final URL.

### Important security notes
- The default `access_pin` is empty. **Do not expose the script publicly until you set a strong PIN.**
- Files are stored in `downloads/`; generated direct links are public by design. Do not store private files there unless you add server-level access controls.
- The generated `.htaccess` rules apply only on compatible Apache configurations. They are not a substitute for storing sensitive files outside the web root.
- Redirects are not followed to reduce redirect-based SSRF risk. Only use this tool on hosting accounts you own or are authorized to administer.
- Security controls reduce risk but are not a guarantee that a deployment is secure. Review your hosting configuration before public use.

---

## فارسی

این ابزار یک اسکریپت PHP تک‌فایلی است. لینک مستقیم فایل را وارد می‌کنید تا سرور هاست آن را مستقیماً از مبدا دریافت کند؛ بنابراین لازم نیست فایل ابتدا روی رایانه شما دانلود و سپس دوباره آپلود شود.

### امکانات
- انتقال مستقیم فایل از سرور مبدا به هاست
- رابط دوزبانه فارسی و انگلیسی با پشتیبانی RTL/LTR
- مدیریت فایل‌ها: مشاهده، باز کردن، کپی لینک و حذف
- تعیین نام فایل، پوشه فرعی، Referer و User-Agent
- محاسبه و نمایش هش SHA-256 فایل (بدون مقایسه با هش مرجع ناشر)
- تعیین رمز ورود و سقف حجم فایل
- کنترل‌های امنیتی شامل CSRF، تغییر شناسه نشست پس از ورود، بررسی IP عمومی، تثبیت DNS و دنبال نکردن خودکار Redirect

### نصب
1. فایل `downloader.php` را دریافت کنید.
2. آرایه `$CONFIG` را در ابتدای فایل ویرایش و برای `access_pin` یک رمز طولانی و اختصاصی تعیین کنید.
3. فایل را روی هاستی با PHP نسخه 8 یا بالاتر و افزونه cURL آپلود کنید.
4. لینک مستقیم فایل را وارد کنید. لینک‌های دارای Redirect عمداً پذیرفته نمی‌شوند؛ URL نهایی فایل را وارد کنید.

### نکات امنیتی مهم
- مقدار پیش‌فرض `access_pin` خالی است. **تا قبل از تعیین رمز قوی، اسکریپت را در دسترس عموم قرار ندهید.**
- فایل‌ها در پوشه `downloads/` ذخیره می‌شوند و لینک مستقیم آن‌ها عمومی است. برای فایل خصوصی، باید محدودیت دسترسی در سطح وب‌سرور اضافه کنید.
- قوانین `.htaccess` فقط در پیکربندی‌های سازگار Apache اعمال می‌شوند و جایگزین ذخیره فایل حساس خارج از web root نیستند.
- برای کاهش خطر SSRF از طریق Redirect، تغییرمسیرها دنبال نمی‌شوند. فقط روی هاستی استفاده کنید که مالک آن هستید یا مجوز مدیریت آن را دارید.
- این کنترل‌ها ریسک را کاهش می‌دهند، اما تضمین امنیت کامل نیستند؛ پیش از انتشار عمومی، تنظیمات هاست را بررسی کنید.

## License

MIT — see [LICENSE](LICENSE).
