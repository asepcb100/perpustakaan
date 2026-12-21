<?php

use App\Models\Book;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        Book::withTrashed()->orderBy('id')->chunkById(100, function ($books) {
            $used = Book::withTrashed()->whereNotNull('slug')->pluck('slug')->all();
            $used = array_flip($used);
            foreach ($books as $book) {
                if (! empty($book->slug)) {
                    $used[$book->slug] = true;

                    continue;
                }
                $base = Str::slug($book->title ?: 'buku');
                if ($base === '') {
                    $base = 'buku';
                }
                $slug = $base;
                $counter = 2;
                while (isset($used[$slug])) {
                    $slug = $base.'-'.$counter;
                    $counter++;
                }
                $book->slug = $slug;
                $book->saveQuietly();
                $used[$slug] = true;
            }
        });

        Schema::table('books', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
