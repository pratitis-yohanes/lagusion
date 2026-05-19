<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->integer('number')->unique();
            $table->string('title');
            $table->text('lyrics');
            $table->string('author')->nullable();
            $table->string('bible_reference')->nullable();
            $table->string('key_signature')->nullable();
            $table->integer('verse_count')->default(1);
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('audio_url')->nullable();
            $table->timestamps();
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            // Add PostgreSQL full-text search vector column
            DB::statement("ALTER TABLE songs ADD COLUMN search_vector tsvector GENERATED ALWAYS AS (
                setweight(to_tsvector('indonesian', coalesce(title, '')), 'A') ||
                setweight(to_tsvector('indonesian', coalesce(lyrics, '')), 'B')
            ) STORED");

            DB::statement("CREATE INDEX songs_search_idx ON songs USING GIN(search_vector)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
