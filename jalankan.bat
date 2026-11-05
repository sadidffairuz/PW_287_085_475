@echo off
REM Menjalankan website di http://localhost:8000 (butuh PHP 8.0+ di PATH)
echo Website berjalan di http://localhost:8000  (Admin: /admin, user: admin, pass: admin123)
echo Tekan CTRL+C untuk berhenti.
php -S localhost:8000 -t public
