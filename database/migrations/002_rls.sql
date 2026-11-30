-- Otrs aizsardzības slānis: ieslēdzam RLS bez politikām visām tabulām.
-- Ja kāds kādreiz atklātu shēmu "app" Supabase Data API, anon/authenticated lomas neko neredzēs.
-- Tabulu īpašnieks (PHP savienojums) RLS neietekmē.
DO $$
DECLARE t record;
BEGIN
    FOR t IN SELECT tablename FROM pg_tables WHERE schemaname = 'app' LOOP
        EXECUTE format('ALTER TABLE app.%I ENABLE ROW LEVEL SECURITY', t.tablename);
    END LOOP;
END $$;
