<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_write_offs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('document_number', 60)->unique();
            $table->date('proposed_at');
            $table->date('approved_at')->nullable();
            $table->string('reason')->nullable();
            $table->string('status')->default('draft')->index();
            $table->foreignUuid('proposed_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('total_value', 14, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('book_write_offs'); }
};
