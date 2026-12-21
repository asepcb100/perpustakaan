<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->foreignUuid('book_copy_id')->constrained('book_copies')->restrictOnDelete();
            $table->date('due_date')->index();
            $table->date('due_date_original')->nullable();
            $table->date('returned_at')->nullable();
            $table->foreignUuid('returned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('renewal_count')->default(0);
            $table->string('status')->default('dipinjam')->index();
            $table->string('return_condition')->nullable();
            $table->text('adjust_note')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['loan_id', 'book_copy_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_items');
    }
};
