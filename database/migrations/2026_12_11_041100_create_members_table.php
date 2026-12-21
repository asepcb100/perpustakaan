<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('member_type_id')->constrained('member_types')->restrictOnDelete();
            $table->string('member_no')->unique();
            $table->string('name');
            $table->string('kind')->default('siswa')->index();
            $table->string('nis_nip')->nullable()->index();
            $table->string('class_name')->nullable()->index();
            $table->string('gender', 10)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('rfid_uid', 100)->nullable()->unique();
            $table->string('barcode', 100)->nullable()->unique();
            $table->string('qr_token', 100)->nullable()->unique();
            $table->date('membership_expires_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_group')->default(false)->index();
            $table->string('contact_person')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
