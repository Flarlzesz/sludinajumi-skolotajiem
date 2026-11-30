# Mācītava — privātskolotāju sludinājumi

Platforma, kurā skolēni un vecāki atrod privātskolotājus, rezervē nodarbības un sarakstās, bet skolotāji publicē sludinājumus.

**Tehnoloģijas:** PHP 8.3 (pašu MVC bez ietvara) · vaniļas JavaScript (ES moduļi) · PostgreSQL (lokāli Docker, produkcijā Supabase) · Tailwind CSS 3 · Docker → Render.

---

## Funkcijas

- **Meklēšana:** priekšmets, līmenis, pilsēta vai tiešsaiste, cena, vērtējums, pieejamība, valoda. Filtri strādā bez lapas pārlādes, ir kartes skats (Leaflet + OSM) un SEO URL, piem., `/skolotaji/matematika/riga`.
- **Skolotāja profils:** cenas, izglītība, atsauksmes un rezervācijas kartīte ar reāliem brīvajiem laikiem (14 dienas uz priekšu, bez pārklāšanās).
- **Rezervācijas:** skolēns pieprasa laiku, skolotājs to apstiprina vai noraida. Nodarbību var pievienot kalendāram (`.ics`), un pēc nodarbības skolēns var atstāt atsauksmi.
- **Ziņas:** sarunas starp skolotāju un skolēnu. Jaunās ziņas tiek pārbaudītas ik 5 s, un ir nelasīto ziņu skaitītāji.
- **Skolēnu pieprasījumi:** skolēns publicē, ko meklē, un skolotāji atsaucas. Atsaucoties automātiski tiek izveidota saruna.
- **Skolotāja panelis:** KPI, skatījumu grafiks, rezervācijas, 5 soļu sludinājuma vednis ar priekšskatījumu un automātisku melnraksta saglabāšanu, atsauksmes.
- **Administrācija:** skolotāju „Pārbaudīts” un „Izcelts” statusi, atsauksmju slēpšana, ziņojumi par sludinājumiem.
- **Drošība:** CSRF, PDO prepared statements, XSS aizsardzība ar `e()`, bcrypt paroles, ielogošanās mēģinājumu limits, CSP galvenes, sesijas datubāzē, attēlu pārkodēšana ar GD.

## Lokālā izstrāde

Nepieciešams: PHP 8.3 (`pdo_pgsql`, `gd`, `intl`), Node 20+, Docker.

```bash
# 1. Datubāze (PostgreSQL 16 konteinerī, ports 54329)
docker run -d --name macitava-db -e POSTGRES_USER=macitava -e POSTGRES_PASSWORD=macitava \
  -e POSTGRES_DB=macitava -p 54329:5432 --restart unless-stopped postgres:16-alpine

# 2. Konfigurācija
cp .env.example .env        # lokāli atkomentē DB_* rindas un iestati APP_DEBUG=true

# 3. Atkarības, CSS, DB
npm install
npm run build:css           # vai: npm run watch:css
php bin/migrate.php
php bin/seed.php            # demo dati

# 4. Serveris
php -S localhost:8000 -t public public/index.php
```

Izmantojot ServBay vai Apache, *document root* jānorāda uz mapi `public/`.

**Demo konti** (parole `demo1234`, tikai lokāli):

| Loma | E-pasts |
|---|---|
| Skolotājs (Laura Bērziņa) | `skolotajs@macitava.lv` |
| Skolēns (Roberts Kalējs) | `skolens@macitava.lv` |
| Administrators | `admin@macitava.lv` |

**Noderīgas komandas:**

```bash
bash bin/smoke-test.sh                 # pārbauda visas lapas visām lomām
php bin/migrate.php --fresh && php bin/seed.php   # datubāze no jauna (tikai lokāli)
cd bin/build-video && npm install && node render.mjs   # hero video no jauna (vajag Chrome + ffmpeg)
```

## Publicēšana: Supabase + Render

### 1. Supabase (datubāze un attēli)

1. Izveido projektu vietnē [supabase.com](https://supabase.com). Reģions: **Central EU (Frankfurt)**. Saglabā datubāzes paroli.
2. **Connect → Connection string → Session pooler** (IPv4). Nokopē URI un pievieno beigās `?sslmode=require`:
   `postgresql://postgres.<projekts>:<parole>@aws-0-eu-central-1.pooler.supabase.com:5432/postgres?sslmode=require`
3. **Storage → New bucket:** nosaukums `avatars`, atzīmē **Public bucket**.
4. **Project Settings → API:** nokopē `Project URL` un `service_role` atslēgu.

> Visas tabulas atrodas shēmā `app`, ko Supabase Data API neatklāj. Papildus tām ir ieslēgts RLS bez politikām, tāpēc publiskā `anon` atslēga datiem netiek klāt.

### 2. GitHub

Ievieto šo repozitoriju GitHub (ieteicams privāti).

### 3. Render

1. **New → Blueprint** → izvēlies repozitoriju. Render nolasīs `render.yaml`.
2. Aizpildi vides mainīgos:
   - `APP_URL` = `https://<tavs-serviss>.onrender.com`
   - `DATABASE_URL` = Supabase Session pooler URI
   - `SUPABASE_URL`, `SUPABASE_SERVICE_KEY`
   - `ADMIN_EMAIL`, `ADMIN_PASSWORD` — tavs administratora konts
   - `SEED_PASSWORD` *(nav obligāti)* — parole demo kontiem `skolotajs@macitava.lv` un `skolens@macitava.lv`
3. **Apply.** Pirmajā startā konteiners izpilda migrācijas un, ja datubāze ir tukša, ielādē demo datus (`SEED_DEMO=false` to izslēdz).
4. Pēc katra `git push` uz `main` Render publicē jauno versiju automātiski.

**Bezmaksas plānu ierobežojumi:**
- Render serviss pēc ~15 min neaktivitātes „aizmieg”, un pirmā ielāde tad aizņem ~30–60 s.
- Supabase projekts tiek pauzēts pēc ~7 dienām bez aktivitātes. To var atjaunot ar vienu klikšķi.
- Dublējumi: `DATABASE_URL=… bash bin/backup.sh`.

## Struktūra

```
public/            index.php (front controller), assets/ (css, js, img, video), uploads/
app/Core/          Router, Request, View, Controller, Database, Session, Auth, Csrf, Validator, Uploader, Mailer…
app/Controllers/   publiskās lapas, Dashboard/*, Admin/*
app/Models/        Tutor, Booking, Review, StudentRequest, Conversation, Favorite, Taxonomy
app/Views/         layouts/, partials/, home/, search/, tutor/, requests/, dashboard/, wizard/, messages/, auth/, pages/, admin/
config/            app.php, routes.php
database/          migrations/*.sql, seeds/data.php
bin/               migrate.php, seed.php, smoke-test.sh, backup.sh, build-video/ (hero animācija)
docker/            Apache, PHP un starta skripts
_stitch/           sākotnējie Stitch dizaini (atsaucei, netiek publicēti)
```
