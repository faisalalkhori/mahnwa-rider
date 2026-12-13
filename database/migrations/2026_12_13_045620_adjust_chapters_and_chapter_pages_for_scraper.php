<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            if (! Schema::hasColumn('chapters', 'chapter_id')) {
                $table->string('chapter_id')->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('chapters', 'prev_chapter_id')) {
                $table->string('prev_chapter_id')->nullable()->after('views');
            }
            if (! Schema::hasColumn('chapters', 'next_chapter_id')) {
                $table->string('next_chapter_id')->nullable()->after('prev_chapter_id');
            }
        });

        Schema::table('chapter_pages', function (Blueprint $table) {
            if (! Schema::hasColumn('chapter_pages', 'chapter_id')) {
                $table->string('chapter_id')->nullable()->index()->after('id');
            }
            if (! Schema::hasColumn('chapter_pages', 'page_number')) {
                $table->unsignedInteger('page_number')->default(1)->after('chapter_id');
            }
            if (! Schema::hasColumn('chapter_pages', 'image_url')) {
                $table->text('image_url')->nullable()->after('page_number');
            }
            if (! Schema::hasColumn('chapter_pages', 'width')) {
                $table->unsignedInteger('width')->nullable()->after('image_url');
            }
            if (! Schema::hasColumn('chapter_pages', 'height')) {
                $table->unsignedInteger('height')->nullable()->after('width');
            }
        });
    }

    public function down(): void
    {
        Schema::table('chapter_pages', function (Blueprint $table) {
            foreach (['chapter_id', 'page_number', 'image_url', 'width', 'height'] as $col) {
                if (Schema::hasColumn('chapter_pages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('chapters', function (Blueprint $table) {
            foreach (['chapter_id', 'prev_chapter_id', 'next_chapter_id'] as $col) {
                if (Schema::hasColumn('chapters', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};