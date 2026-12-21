<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('loan_item_id')->constrained('loan_items')->cascadeOnDelete();
            $table->unsignedInteger('late_days')->default(0);
            $table->decimal('rate_applied', 12, 2)->default(0);
            $table->decimal('admin_fee', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('due_date_ref')->nullable();
            $table->boolean('is_paid')->default(false)->index();
            $table->timestamp('paid_at')->nullable();
            $table->foreignUuid('paid_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('waived_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
