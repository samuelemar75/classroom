#!/bin/bash
set -e

# Crea le cartelle exercises se non esistono (volume montato potrebbe non averle)
mkdir -p /var/www/html/classroom/exercises/classe3
mkdir -p /var/www/html/classroom/exercises/classe4
mkdir -p /var/www/html/classroom/exercises/classe5

# Dai i permessi di scrittura ad Apache su tutto classroom/
# (solo exercises/ e i json ? non tutta la webroot)
chown -R www-data:www-data /var/www/html/classroom/exercises
chmod -R 775 /var/www/html/classroom/exercises

# state.json nella root classroom/
touch /var/www/html/classroom/state.json 2>/dev/null || true
chown www-data:www-data /var/www/html/classroom/state.json 2>/dev/null || true
chmod 664 /var/www/html/classroom/state.json 2>/dev/null || true

exec "$@"