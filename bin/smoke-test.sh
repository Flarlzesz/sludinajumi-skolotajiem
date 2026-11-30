#!/usr/bin/env bash
# Ātrā pārbaude: visas galvenās lapas un plūsmas atgriež gaidīto statusu.
#   bash bin/smoke-test.sh [http://localhost:8000]
BASE="${1:-http://localhost:8000}"
JAR="$(mktemp)"
FAIL=0

check() { # metode url gaidītais_kods [dati]
  local code
  if [ "$1" = "GET" ]; then
    code=$(curl -s -o /tmp/smoke_body -w '%{http_code}' -b "$JAR" -c "$JAR" "$BASE$2")
  else
    code=$(curl -s -o /tmp/smoke_body -w '%{http_code}' -b "$JAR" -c "$JAR" -X POST --data "$4&_token=$(token)" "$BASE$2")
  fi
  if [ "$code" = "$3" ]; then printf '  ✓ %-4s %-55s %s\n' "$1" "$2" "$code"
  else printf '  ✗ %-4s %-55s %s (gaidīts %s)\n' "$1" "$2" "$code" "$3"; FAIL=1; grep -o '<pre[^>]*>[^<]*' /tmp/smoke_body | head -3; fi
}
token() { curl -s -b "$JAR" -c "$JAR" "$BASE/kontakti" | grep -o 'name="csrf-token" content="[^"]*"' | sed 's/.*content="//;s/"//'; }
login() { curl -s -o /dev/null -b "$JAR" -c "$JAR" -X POST --data-urlencode "email=$1" --data "password=demo1234&_token=$(token)" "$BASE/ienakt"; }
logout() { curl -s -o /dev/null -b "$JAR" -c "$JAR" -X POST --data "_token=$(token)" "$BASE/iziet"; }

echo "Viesis:"
for u in / /skolotaji /skolotaji/matematika /skolotaji/matematika/riga "/skolotaji?vieta=tiessaiste" "/skolotaji/fizika?skats=karte" /prieksmeti \
         /skolotajs/laura-berzina-22 "/skolotajs/laura-berzina-22/atsauksmes?no=3" /api/skolotajs/laura-berzina-22/laiki /pieprasijumi /pieprasijumi/1 \
         /ka-tas-strada /skolotajiem /par-mums /buj /kontakti /noteikumi /privatums /sikdatnes /ienakt /registreties /aizmirsu-paroli /sitemap.xml /robots.txt /healthz; do
  check GET "$u" 200
done
check GET /skolotajs/neeksiste 404
check GET /panelis 302
echo "Skolēns:"
login skolens@macitava.lv
for u in /panelis /panelis/rezervacijas /panelis/zinas /panelis/izlase /panelis/pieprasijumi /panelis/iestatijumi /pieprasijumi/jauns; do check GET "$u" 200; done
check GET /panelis/sludinajums 403
check GET /admin 403
logout
echo "Skolotājs:"
login skolotajs@macitava.lv
for u in /panelis /panelis/sludinajumi /panelis/rezervacijas /panelis/pieprasijumi /panelis/zinas /panelis/atsauksmes /panelis/iestatijumi \
         /panelis/sludinajums/1 /panelis/sludinajums/2 /panelis/sludinajums/3 /panelis/sludinajums/4 /panelis/sludinajums/5; do check GET "$u" 200; done
check GET /pieprasijumi/jauns 403
logout
echo "Administrators:"
login admin@macitava.lv
for u in /admin "/admin?cilne=atsauksmes" "/admin?cilne=zinojumi"; do check GET "$u" 200; done
logout
rm -f "$JAR" /tmp/smoke_body
[ $FAIL = 0 ] && echo "Viss kārtībā ✓" || { echo "Ir kļūdas ✗"; exit 1; }
