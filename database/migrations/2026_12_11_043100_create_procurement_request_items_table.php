<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('procurement_request_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('procurement_requests')->cascadeOnDelete();
            $table->foreignUuid('book_id')->nullable()->constrained('books')->nullOnDelete();
            $table->string('title');
            $table->string('isbn', 30)->nullable();
            $table->string('publisher')->nullable();
            $table->unsignedInteger('qty_requested');
            $table->decimal('est_price', 12, 2)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('procurement_request_items'); }
};
