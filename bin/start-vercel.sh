#!/bin/sh
set -eu
# Server startup only. Never perform migrations, seeds, or credential provisioning.
export APACHE_RUN_DIR=/tmp/bizstock-apache/run
export APACHE_LOCK_DIR=/tmp/bizstock-apache/lock
export APACHE_PID_FILE=/tmp/bizstock-apache/apache.pid
mkdir -p "$APACHE_RUN_DIR" "$APACHE_LOCK_DIR"
if [ "${DB_TARGET:-}" = postgres17 ]; then
    export DB_TLS_CA=/var/www/bizstock/certs/supabase-ca.crt
    unset DB_TLS_CA_PEM
elif [ -n "${DB_TLS_CA_PEM:-}" ]; then
    umask 077
    printf '%s\n' "$DB_TLS_CA_PEM" > /tmp/bizstock-db-ca.pem
    export DB_TLS_CA=/tmp/bizstock-db-ca.pem
    unset DB_TLS_CA_PEM
else
    export DB_TLS_CA="${DB_TLS_CA:-/etc/ssl/certs/ca-certificates.crt}"
fi
exec apache2-foreground
