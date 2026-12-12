<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manhwa_id')->constrained('manhwas')->cascadeOnDelete();
            $table->decimal('chapter_number', 8, 2);
            $table->string('title')->nullable();
            $table->string('slug');
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('released_at')->nullable();
            $table->timestamps();

            $table->unique(['manhwa_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
