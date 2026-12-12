#!/bin/bash
# Щодобове резервне копіювання БД zoofarm (запускається cron о 02:30)
#   30 2 * * * /opt/zoofarm/backup.sh >> /var/log/zoofarm_backup.log 2>&1
set -eo pipefail
CNF=${CNF:-/etc/zoofarm/backup.cnf}          # облікові дані користувача zoo_backup (chmod 600)
DIR=${BACKUP_DIR:-/var/backups/zoofarm}       # локальний каталог копій
OFFSITE=${OFFSITE_DIR:-/mnt/offsite/zoofarm}  # другий носій / мережевий диск
KEEP_DAYS=${KEEP_DAYS:-14}
STAMP=$(date +%Y-%m-%d_%H%M)
FILE="$DIR/zoofarm_$STAMP.sql.gz"

mkdir -p "$DIR" "$OFFSITE"
mysqldump --defaults-extra-file="$CNF" --single-transaction --routines --triggers --events \
          --no-tablespaces --set-gtid-purged=OFF --databases zoofarm zoofarm_secure | gzip -9 > "$FILE"
gzip -t "$FILE"                                # перевірка цілісності архіву
sha256sum "$FILE" > "$FILE.sha256"
cp "$FILE" "$FILE.sha256" "$OFFSITE/"
find "$DIR" "$OFFSITE" -name 'zoofarm_*.sql.gz*' -mtime +"$KEEP_DAYS" -delete
echo "$(date '+%F %T') backup OK: $FILE ($(du -h "$FILE" | cut -f1))"
