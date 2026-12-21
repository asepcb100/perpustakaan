<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_write_off_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('write_off_id')->constrained('book_write_offs')->cascadeOnDelete();
            $table->foreignUuid('book_copy_id')->constrained('book_copies')->restrictOnDelete();
            $table->string('condition')->nullable();
            $table->decimal('book_value', 12, 2)->nullable();
            $table->string('reason')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['write_off_id', 'book_copy_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('book_write_off_items'); }
};
