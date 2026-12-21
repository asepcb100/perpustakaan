<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('visitor_name')->nullable();
            $table->string('visitor_type')->default('anggota')->index(); // anggota/tamu/rombongan
            $table->string('purpose')->nullable();
            $table->string('class_name')->nullable();
            $table->string('method')->default('manual')->index();
            $table->foreignUuid('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('visited_at')->index();
            $table->date('visit_date')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['member_id', 'visit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
