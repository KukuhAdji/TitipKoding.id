<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->string('slug', 160)->unique();
            $table->string('category', 20)->default('web');
            $table->text('summary');
            $table->jsonb('tech_stack')->default('[]');
            $table->text('screenshot_path');
            $table->text('demo_url')->nullable();
            $table->smallInteger('year')->default(2026);
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestampsTz();

            $table->index(['is_published', 'sort_order']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
                DO $$
                BEGIN
                    IF NOT EXISTS (
                        SELECT 1 FROM pg_constraint
                        WHERE conname = 'projects_category_check'
                        AND conrelid = 'public.projects'::regclass
                    ) THEN
                        ALTER TABLE public.projects
                        ADD CONSTRAINT projects_category_check CHECK (category IN ('web', 'mobile'));
                    END IF;
                END $$;
            SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
