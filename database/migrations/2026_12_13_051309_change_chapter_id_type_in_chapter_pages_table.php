<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chapter_pages', function (Blueprint $table) {
            $table->dropForeign('chapter_pages_chapter_id_foreign');
        });

        Schema::table('chapter_pages', function (Blueprint $table) {
            $table->string('chapter_id', 100)->nullable()->change();
        });

        Schema::table('chapter_pages', function (Blueprint $table) {
            $table->foreign('chapter_id', 'chapter_pages_chapter_id_foreign')
                ->references('chapter_id')
                ->on('chapters')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('chapter_pages', function (Blueprint $table) {
            $table->dropForeign('chapter_pages_chapter_id_foreign');
        });

        Schema::table('chapter_pages', function (Blueprint $table) {
            $table->unsignedBigInteger('chapter_id')->nullable()->change();
        });

        Schema::table('chapter_pages', function (Blueprint $table) {
            $table->foreign('chapter_id', 'chapter_pages_chapter_id_foreign')
                ->references('id')
                ->on('chapters')
                ->cascadeOnDelete();
        });
    }
};