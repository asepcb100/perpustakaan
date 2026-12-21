<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('book_copy_id')->constrained('book_copies')->restrictOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('movement_type')->index();
            $table->string('from_location')->nullable();
            $table->string('to_location')->nullable();
            $table->string('from_condition')->nullable();
            $table->string('to_condition')->nullable();
            $table->foreignUuid('loan_item_id')->nullable()->constrained('loan_items')->nullOnDelete();
            $table->uuid('receipt_id')->nullable()->index();
            $table->uuid('write_off_id')->nullable()->index();
            $table->text('notes')->nullable();
            $table->timestamp('occurred_at')->useCurrent()->index();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['book_copy_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_movements');
    }
};
