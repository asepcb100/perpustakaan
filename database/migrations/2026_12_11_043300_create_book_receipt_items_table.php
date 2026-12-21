<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_receipt_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('receipt_id')->constrained('book_receipts')->cascadeOnDelete();
            $table->foreignUuid('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignUuid('request_item_id')->nullable()->constrained('procurement_request_items')->nullOnDelete();
            $table->unsignedInteger('qty_good')->default(0);
            $table->unsignedInteger('qty_damaged')->default(0);
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->foreignUuid('shelf_id')->nullable()->constrained('shelves')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('book_receipt_items'); }
};
