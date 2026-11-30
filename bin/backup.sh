#!/usr/bin/env bash
# Supabase bezmaksas plānā nav automātisko dublējumu — palaid šo manuāli.
#   DATABASE_URL="postgresql://..." bash bin/backup.sh
set -e
: "${DATABASE_URL:?Iestati DATABASE_URL}"
FILE="backup-$(date +%Y%m%d-%H%M).sql.gz"
pg_dump "$DATABASE_URL" --schema=app --no-owner --no-privileges | gzip > "$FILE"
echo "Saglabāts: $FILE"
