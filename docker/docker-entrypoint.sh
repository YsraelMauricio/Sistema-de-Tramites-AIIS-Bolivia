#!/bin/sh
set -e

chmod -R 777 var/cache var/logs var/sessions 2>/dev/null || true

cat > app/config/parameters.yml <<EOF
parameters:
    database_host: "${DB_HOST}"
    database_port: "${DB_PORT}"
    database_name: "${DB_NAME}"
    database_user: "${DB_USER}"
    database_password: "${DB_PASSWORD}"
    mailer_transport: smtp
    mailer_host: 127.0.0.1
    mailer_user: null
    mailer_password: null
    secret: "${SECRET}"
EOF

sed -i 's|C:\\\\xampp\\\\htdocs\\\\aiis\\\\wkhtmltox\\\\bin\\\\wkhtmltopdf.exe|/usr/bin/wkhtmltopdf|g' app/config/config.yml
sed -i 's|C:\\\\xampp\\\\htdocs\\\\aiis\\\\wkhtmltox\\\\bin\\\\wkhtmltoimage.exe|/usr/bin/wkhtmltoimage|g' app/config/config.yml

exec "$@"
