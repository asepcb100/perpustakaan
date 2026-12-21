<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignUuid('book_id')->constrained('books')->cascadeOnDelete();
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('last_read_at')->useCurrent()->index();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('progress_percent')->nullable();
            $table->string('progress_note')->nullable();
            $table->string('source')->default('web');
            $table->timestamps();
            $table->index(['member_id', 'last_read_at']);
            $table->index(['member_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
    }
};
