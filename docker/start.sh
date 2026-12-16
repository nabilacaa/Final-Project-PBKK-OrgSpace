#!/bin/sh
set -e
# Platform seperti Railway/Render memberi port lewat variabel PORT
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Migrasi + data contoh (tunggu database siap, maksimal ~60 detik)
i=0
until php spark app:setup; do
  i=$((i+1)); [ "$i" -ge 12 ] && echo "Database belum siap, lanjut tanpa setup." && break
  echo "Menunggu database..."; sleep 5
done
chown -R www-data:www-data writable

exec apache2-foreground
