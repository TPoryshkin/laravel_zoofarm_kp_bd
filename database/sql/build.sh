#!/bin/sh
# Повна збірка БД zoofarm
set -e
cd "$(dirname "$0")"
for f in 01_schema.sql 04_triggers.sql 02_seed.sql 03_refactoring.sql 05_routines.sql 06_events.sql 08_backup_snapshot.sql 07_security.sql; do
  echo "== $f"; mysql "$@" < "$f"
done
