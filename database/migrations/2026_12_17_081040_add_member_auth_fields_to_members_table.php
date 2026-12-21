<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            $table->string('google_id')->nullable()->unique()->after('password');
            $table->string('google_email')->nullable()->after('google_id');
            $table->string('avatar_url')->nullable()->after('google_email');
            $table->timestamp('email_verified_at')->nullable()->after('avatar_url');
            $table->rememberToken()->after('email_verified_at');
            $table->string('status', 30)->default('pending')->index()->after('remember_token');
            $table->foreignUuid('approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_note')->nullable()->after('approved_at');
            $table->timestamp('last_login_at')->nullable()->after('rejection_note');

            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn([
                'password',
                'google_id',
                'google_email',
                'avatar_url',
                'email_verified_at',
                'remember_token',
                'status',
                'approved_at',
                'rejection_note',
                'last_login_at',
            ]);
        });
    }
};
