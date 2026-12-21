<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_receipts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('receipt_number', 40)->unique();
            $table->date('received_at');
            $table->string('source')->default('pembelian');
            $table->string('supplier')->nullable();
            $table->string('invoice_no', 60)->nullable();
            $table->date('purchased_at')->nullable();
            $table->foreignUuid('funding_source_id')->nullable()->constrained('funding_sources')->nullOnDelete();
            $table->string('donor_name')->nullable();
            $table->foreignUuid('received_by')->constrained('users')->restrictOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('book_receipts'); }
};
