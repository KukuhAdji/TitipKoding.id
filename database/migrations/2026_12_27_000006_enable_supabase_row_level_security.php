<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // Lock down all public tables against Supabase Data API (anon/authenticated).
        // Laravel reads through its server-side Postgres connection, not PostgREST.
        DB::statement(<<<'SQL'
            DO $$
            DECLARE
                tbl TEXT;
                target_tables TEXT[] := ARRAY[
                    'advantages',
                    'services',
                    'projects',
                    'team_members',
                    'site_settings',
                    'users',
                    'password_reset_tokens',
                    'sessions',
                    'cache',
                    'cache_locks',
                    'jobs',
                    'job_batches',
                    'failed_jobs',
                    'migrations'
                ];
            BEGIN
                FOREACH tbl IN ARRAY target_tables LOOP
                    IF to_regclass('public.' || tbl) IS NOT NULL THEN
                        EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', tbl);
                        IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'anon') THEN
                            EXECUTE format('REVOKE ALL ON TABLE public.%I FROM anon', tbl);
                        END IF;
                        IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'authenticated') THEN
                            EXECUTE format('REVOKE ALL ON TABLE public.%I FROM authenticated', tbl);
                        END IF;
                    END IF;
                END LOOP;
            END $$;
        SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(<<<'SQL'
            DO $$
            DECLARE
                tbl TEXT;
                target_tables TEXT[] := ARRAY[
                    'advantages',
                    'services',
                    'projects',
                    'team_members',
                    'site_settings'
                ];
            BEGIN
                FOREACH tbl IN ARRAY target_tables LOOP
                    IF to_regclass('public.' || tbl) IS NOT NULL THEN
                        EXECUTE format('ALTER TABLE public.%I DISABLE ROW LEVEL SECURITY', tbl);
                    END IF;
                END LOOP;
            END $$;
        SQL);
    }
};
