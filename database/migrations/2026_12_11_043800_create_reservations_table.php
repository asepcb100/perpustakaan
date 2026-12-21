<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignUuid('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignUuid('book_copy_id')->nullable()->constrained('book_copies')->nullOnDelete();
            $table->timestamp('queued_at')->index();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->string('status')->default('menunggu')->index();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['book_id', 'status', 'queued_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('reservations'); }
};
