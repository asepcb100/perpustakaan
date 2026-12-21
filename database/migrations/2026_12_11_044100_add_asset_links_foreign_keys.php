<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('book_copies', function (Blueprint $table) {
            $table->foreign('receipt_item_id')->references('id')->on('book_receipt_items')->nullOnDelete();
        });
        Schema::table('book_movements', function (Blueprint $table) {
            $table->foreign('receipt_id')->references('id')->on('book_receipts')->nullOnDelete();
            $table->foreign('write_off_id')->references('id')->on('book_write_offs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('book_movements', function (Blueprint $table) {
            $table->dropForeign(['receipt_id']);
            $table->dropForeign(['write_off_id']);
        });
        Schema::table('book_copies', function (Blueprint $table) {
            $table->dropForeign(['receipt_item_id']);
        });
    }
};
