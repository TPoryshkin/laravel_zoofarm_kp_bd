#!/bin/bash
# Відновлення БД zoofarm з резервної копії: ./restore.sh [файл.sql.gz]
# Без аргументу відновлюється найновіша копія. Виконується адміністратором (root).
set -eo pipefail
DIR=${BACKUP_DIR:-/var/backups/zoofarm}
FILE=${1:-$(ls -1t "$DIR"/zoofarm_*.sql.gz | head -n 1)}
sha256sum -c "$FILE.sha256"                    # перевірка контрольної суми
gunzip -c "$FILE" | mysql ${MYSQL_OPTS:--u root}
echo "$(date '+%F %T') restored from $FILE"
