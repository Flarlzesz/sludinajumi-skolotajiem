-- Mācītava: pamata shēma. Visas tabulas glabājas shēmā "app",
-- ko Supabase Data API neatklāj (piekļuve tikai caur PHP serveri).

CREATE TABLE cities (
    id      SERIAL PRIMARY KEY,
    name    TEXT NOT NULL,
    slug    TEXT NOT NULL UNIQUE,
    lat     NUMERIC(8,5),
    lng     NUMERIC(8,5),
    sort    INT NOT NULL DEFAULT 0
);

CREATE TABLE subjects (
    id         SERIAL PRIMARY KEY,
    name       TEXT NOT NULL,
    slug       TEXT NOT NULL UNIQUE,
    icon       TEXT NOT NULL DEFAULT 'school',
    color      TEXT NOT NULL DEFAULT 'ink',
    category   TEXT NOT NULL DEFAULT 'Citi',
    is_popular BOOLEAN NOT NULL DEFAULT false,
    sort       INT NOT NULL DEFAULT 0
);

CREATE TABLE levels (
    id    SERIAL PRIMARY KEY,
    name  TEXT NOT NULL,
    slug  TEXT NOT NULL UNIQUE,
    sort  INT NOT NULL DEFAULT 0
);

CREATE TABLE users (
    id            SERIAL PRIMARY KEY,
    role          TEXT NOT NULL CHECK (role IN ('student', 'tutor', 'admin')),
    name          TEXT NOT NULL,
    email         TEXT NOT NULL,
    password_hash TEXT NOT NULL,
    avatar        TEXT,
    phone         TEXT,
    city_id       INT REFERENCES cities(id) ON DELETE SET NULL,
    created_at    TIMESTAMPTZ NOT NULL DEFAULT now(),
    last_seen_at  TIMESTAMPTZ
);
CREATE UNIQUE INDEX users_email_unique ON users (lower(email));

CREATE TABLE tutor_profiles (
    user_id            INT PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    slug               TEXT NOT NULL UNIQUE,
    headline           TEXT,
    bio                TEXT,
    video_url          TEXT,
    languages          TEXT[] NOT NULL DEFAULT '{lv}',
    teaches_in_person  BOOLEAN NOT NULL DEFAULT false,
    teaches_at_student BOOLEAN NOT NULL DEFAULT false,
    teaches_online     BOOLEAN NOT NULL DEFAULT true,
    area_label         TEXT,
    address            TEXT,
    travel_radius_km   INT,
    offers_trial       BOOLEAN NOT NULL DEFAULT false,
    package_discount   INT NOT NULL DEFAULT 0 CHECK (package_discount BETWEEN 0 AND 50),
    experience_years   INT,
    is_verified        BOOLEAN NOT NULL DEFAULT false,
    is_featured        BOOLEAN NOT NULL DEFAULT false,
    status             TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('draft', 'active', 'paused')),
    wizard_step        INT NOT NULL DEFAULT 1,
    avg_rating         NUMERIC(2,1) NOT NULL DEFAULT 0,
    reviews_count      INT NOT NULL DEFAULT 0,
    lessons_count      INT NOT NULL DEFAULT 0,
    response_minutes   INT NOT NULL DEFAULT 120,
    created_at         TIMESTAMPTZ NOT NULL DEFAULT now(),
    updated_at         TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX tutor_profiles_status_idx ON tutor_profiles (status, avg_rating DESC);

-- Sludinājums = viens priekšmets, ko skolotājs māca (ar savām cenām un līmeņiem)
CREATE TABLE listings (
    id          SERIAL PRIMARY KEY,
    tutor_id    INT NOT NULL REFERENCES tutor_profiles(user_id) ON DELETE CASCADE,
    subject_id  INT NOT NULL REFERENCES subjects(id),
    description TEXT,
    status      TEXT NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'draft', 'paused')),
    price_45    NUMERIC(6,2),
    price_60    NUMERIC(6,2) NOT NULL,
    price_90    NUMERIC(6,2),
    views_count INT NOT NULL DEFAULT 0,
    sort        INT NOT NULL DEFAULT 0,
    created_at  TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE (tutor_id, subject_id)
);
CREATE INDEX listings_subject_idx ON listings (subject_id, status);

CREATE TABLE listing_levels (
    listing_id INT NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
    level_id   INT NOT NULL REFERENCES levels(id) ON DELETE CASCADE,
    PRIMARY KEY (listing_id, level_id)
);

CREATE TABLE education (
    id          SERIAL PRIMARY KEY,
    tutor_id    INT NOT NULL REFERENCES tutor_profiles(user_id) ON DELETE CASCADE,
    title       TEXT NOT NULL,
    institution TEXT NOT NULL,
    year_from   INT,
    year_to     INT,
    sort        INT NOT NULL DEFAULT 0
);

CREATE TABLE availability (
    id         SERIAL PRIMARY KEY,
    tutor_id   INT NOT NULL REFERENCES tutor_profiles(user_id) ON DELETE CASCADE,
    weekday    SMALLINT NOT NULL CHECK (weekday BETWEEN 1 AND 7),
    start_time TIME NOT NULL,
    end_time   TIME NOT NULL CHECK (end_time > start_time)
);
CREATE INDEX availability_tutor_idx ON availability (tutor_id, weekday);

CREATE TABLE bookings (
    id           SERIAL PRIMARY KEY,
    tutor_id     INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    student_id   INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    listing_id   INT REFERENCES listings(id) ON DELETE SET NULL,
    starts_at    TIMESTAMPTZ NOT NULL,
    duration_min INT NOT NULL CHECK (duration_min IN (30, 45, 60, 90)),
    format       TEXT NOT NULL CHECK (format IN ('online', 'in_person', 'at_student')),
    is_trial     BOOLEAN NOT NULL DEFAULT false,
    price        NUMERIC(6,2) NOT NULL DEFAULT 0,
    status       TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'declined', 'cancelled')),
    note         TEXT,
    created_at   TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX bookings_tutor_idx ON bookings (tutor_id, starts_at);
CREATE INDEX bookings_student_idx ON bookings (student_id, starts_at);

CREATE TABLE reviews (
    id            SERIAL PRIMARY KEY,
    booking_id    INT UNIQUE REFERENCES bookings(id) ON DELETE SET NULL,
    tutor_id      INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    student_id    INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    subject_label TEXT,
    rating        SMALLINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    body          TEXT NOT NULL,
    tutor_reply   TEXT,
    replied_at    TIMESTAMPTZ,
    is_hidden     BOOLEAN NOT NULL DEFAULT false,
    created_at    TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX reviews_tutor_idx ON reviews (tutor_id, created_at DESC);

CREATE TABLE student_requests (
    id             SERIAL PRIMARY KEY,
    student_id     INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    subject_id     INT NOT NULL REFERENCES subjects(id),
    level_id       INT REFERENCES levels(id),
    city_id        INT REFERENCES cities(id),
    title          TEXT NOT NULL,
    body           TEXT NOT NULL,
    format         TEXT NOT NULL DEFAULT 'any' CHECK (format IN ('online', 'in_person', 'at_student', 'any')),
    frequency      TEXT,
    preferred_time TEXT,
    budget_max     NUMERIC(6,2),
    tag            TEXT,
    status         TEXT NOT NULL DEFAULT 'open' CHECK (status IN ('open', 'closed')),
    created_at     TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX student_requests_status_idx ON student_requests (status, created_at DESC);

CREATE TABLE request_offers (
    id         SERIAL PRIMARY KEY,
    request_id INT NOT NULL REFERENCES student_requests(id) ON DELETE CASCADE,
    tutor_id   INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    message    TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE (request_id, tutor_id)
);

CREATE TABLE conversations (
    id              SERIAL PRIMARY KEY,
    tutor_id        INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    student_id      INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    last_message_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE (tutor_id, student_id)
);

CREATE TABLE messages (
    id              SERIAL PRIMARY KEY,
    conversation_id INT NOT NULL REFERENCES conversations(id) ON DELETE CASCADE,
    sender_id       INT REFERENCES users(id) ON DELETE SET NULL,
    body            TEXT NOT NULL,
    kind            TEXT NOT NULL DEFAULT 'text' CHECK (kind IN ('text', 'system')),
    read_at         TIMESTAMPTZ,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX messages_conversation_idx ON messages (conversation_id, id);

CREATE TABLE favorites (
    user_id    INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    tutor_id   INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    PRIMARY KEY (user_id, tutor_id)
);

CREATE TABLE profile_views (
    tutor_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    day      DATE NOT NULL,
    count    INT NOT NULL DEFAULT 0,
    PRIMARY KEY (tutor_id, day)
);

CREATE TABLE reports (
    id          SERIAL PRIMARY KEY,
    reporter_id INT REFERENCES users(id) ON DELETE SET NULL,
    tutor_id    INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    reason      TEXT NOT NULL,
    status      TEXT NOT NULL DEFAULT 'open' CHECK (status IN ('open', 'resolved')),
    created_at  TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE password_resets (
    email      TEXT NOT NULL,
    token_hash TEXT NOT NULL,
    expires_at TIMESTAMPTZ NOT NULL
);
CREATE INDEX password_resets_email_idx ON password_resets (lower(email));

CREATE TABLE sessions (
    id            TEXT PRIMARY KEY,
    data          TEXT NOT NULL DEFAULT '',
    last_activity INT NOT NULL
);
CREATE INDEX sessions_activity_idx ON sessions (last_activity);

CREATE TABLE rate_limits (
    key      TEXT PRIMARY KEY,
    hits     INT NOT NULL DEFAULT 0,
    reset_at TIMESTAMPTZ NOT NULL
);
