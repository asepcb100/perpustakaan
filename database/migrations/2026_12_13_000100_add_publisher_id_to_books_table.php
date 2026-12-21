<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->foreignUuid('publisher_id')->nullable()->after('author')->constrained('publishers')->nullOnDelete();
        });

        $now = now();
        $names = DB::table('books')
            ->whereNotNull('publisher')
            ->where('publisher', '!=', '')
            ->distinct()
            ->pluck('publisher');

        foreach ($names as $name) {
            DB::table('publishers')->insert([
                'id' => (string) Str::uuid(),
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $publisherIds = DB::table('publishers')->pluck('id', 'name');

        foreach (DB::table('books')->whereNotNull('publisher')->where('publisher', '!=', '')->get() as $book) {
            DB::table('books')->where('id', $book->id)->update([
                'publisher_id' => $publisherIds[$book->publisher] ?? null,
            ]);
        }

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('publisher');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('publisher')->nullable()->after('author');
        });

        $publisherNames = DB::table('publishers')->pluck('name', 'id');

        foreach (DB::table('books')->whereNotNull('publisher_id')->get() as $book) {
            DB::table('books')->where('id', $book->id)->update([
                'publisher' => $publisherNames[$book->publisher_id] ?? null,
            ]);
        }

        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['publisher_id']);
            $table->dropColumn('publisher_id');
        });
    }
};
