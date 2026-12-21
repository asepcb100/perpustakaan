<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_visits')) {
            return;
        }

        Schema::table('site_visits', function (Blueprint $table) {
            if (! Schema::hasColumn('site_visits', 'member_id')) {
                $table->foreignUuid('member_id')->nullable()->after('user_id')->constrained('members')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_visits')) {
            return;
        }

        Schema::table('site_visits', function (Blueprint $table) {
            if (Schema::hasColumn('site_visits', 'member_id')) {
                $table->dropConstrainedForeignId('member_id');
            }
        });
    }
};
