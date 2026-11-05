#!/bin/sh
# Menjalankan website di http://localhost:8000 (butuh PHP 8.0+)
echo "Website berjalan di http://localhost:8000  (Admin: /admin, user: admin, pass: admin123)"
php -S localhost:8000 -t public
