<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->text('photo_path')->nullable();
            $table->text('education');
            $table->jsonb('achievements')->default('[]');
            $table->text('linkedin_url')->nullable();
            $table->text('github_url')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
