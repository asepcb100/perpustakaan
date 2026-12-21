<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignUuid('shelf_id')->nullable()->constrained('shelves')->nullOnDelete();
            $table->string('title');
            $table->string('isbn', 30)->nullable()->unique();
            $table->string('author')->nullable();
            $table->string('publisher')->nullable();
            $table->string('place_of_publication')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('edition')->nullable();
            $table->string('subject')->nullable();
            $table->string('language', 30)->nullable();
            $table->unsignedInteger('pages')->nullable();
            $table->string('classification_code', 50)->nullable()->index();
            $table->string('source')->default('lokal')->index();
            $table->string('format')->default('cetak')->index();
            $table->string('grade_level')->nullable()->index();
            $table->string('cover_url')->nullable();
            $table->string('file_url')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->boolean('is_reference')->default(false)->index();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['title']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
