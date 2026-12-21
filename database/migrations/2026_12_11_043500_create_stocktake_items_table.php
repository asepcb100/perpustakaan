<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stocktake_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('stocktake_id')->constrained('stocktakes')->cascadeOnDelete();
            $table->foreignUuid('book_copy_id')->constrained('book_copies')->restrictOnDelete();
            $table->string('expected_location')->nullable();
            $table->string('found_location')->nullable();
            $table->string('expected_condition')->nullable();
            $table->string('found_condition')->nullable();
            $table->boolean('is_matched')->default(false)->index();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['stocktake_id', 'book_copy_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('stocktake_items'); }
};
