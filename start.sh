#!/bin/bash
set -e

# Render assigns dynamic $PORT (default to 10000 if unset)
PORT="${PORT:-10000}"

echo "==> [Render Setup] Configuring Apache for dynamic port: $PORT"

# Update Apache port listening configuration
sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf 2>/dev/null || true
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:$PORT>/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/sites-enabled/000-default.conf 2>/dev/null || true

if ! grep -q "Listen $PORT" /etc/apache2/ports.conf; then
    echo "Listen $PORT" >> /etc/apache2/ports.conf
fi

# Apply Reverse Proxy & Port 10000 redirect fixes
cat << 'EOF' > /etc/apache2/conf-available/reverse-proxy-fix.conf
# Prevent Apache from appending internal port 10000 on redirects behind Render reverse proxy
ServerName localhost
UseCanonicalName Off
UseCanonicalPhysicalPort Off

<Directory /var/www/html>
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
    DirectoryIndex index.php index.html
</Directory>
EOF

a2enconf reverse-proxy-fix

# Ensure AllowOverride All in apache2.conf
sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf 2>/dev/null || true

echo "==> [Render Setup] Starting Apache in foreground on port $PORT..."
exec apache2-foreground
