<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('reading_histories', 'last_read_at')) {
            return;
        }

        DB::statement('ALTER TABLE `reading_histories` MODIFY `id` BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE `reading_histories` DROP PRIMARY KEY');
        DB::statement('ALTER TABLE `reading_histories` MODIFY `id` CHAR(36) NOT NULL');
        DB::statement('ALTER TABLE `reading_histories` ADD PRIMARY KEY (`id`)');

        Schema::table('reading_histories', function (Blueprint $table) {
            $table->foreignUuid('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignUuid('book_id')->constrained('books')->cascadeOnDelete();
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('last_read_at')->useCurrent()->index();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('progress_percent')->nullable();
            $table->string('progress_note')->nullable();
            $table->string('source')->default('web');
            $table->index(['member_id', 'last_read_at']);
            $table->index(['member_id', 'book_id']);
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('reading_histories', 'last_read_at')) {
            return;
        }

        Schema::table('reading_histories', function (Blueprint $table) {
            $table->dropIndex(['member_id', 'last_read_at']);
            $table->dropIndex(['member_id', 'book_id']);
            $table->dropIndex(['last_read_at']);
            $table->dropConstrainedForeignId('member_id');
            $table->dropConstrainedForeignId('book_id');
            $table->dropColumn([
                'started_at',
                'last_read_at',
                'ended_at',
                'progress_percent',
                'progress_note',
                'source',
            ]);
        });

        DB::statement('ALTER TABLE `reading_histories` DROP PRIMARY KEY');
        DB::statement('ALTER TABLE `reading_histories` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE `reading_histories` ADD PRIMARY KEY (`id`)');
    }
};
