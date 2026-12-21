<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_copies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('inventory_number', 60)->nullable()->unique();
            $table->string('barcode', 60)->unique();
            $table->string('qr_token', 60)->unique();
            $table->string('acquisition_type')->default('pembelian');
            $table->date('received_at')->nullable();
            $table->unsignedSmallInteger('purchase_year')->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->foreignUuid('funding_source_id')->nullable()->constrained('funding_sources')->nullOnDelete();
            $table->string('donor_name')->nullable();
            $table->uuid('receipt_item_id')->nullable()->index();
            $table->foreignUuid('shelf_id')->nullable()->constrained('shelves')->nullOnDelete();
            $table->string('condition')->default('baik')->index();
            $table->string('location')->default('di_rak')->index();
            $table->timestamp('label_printed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_copies');
    }
};
