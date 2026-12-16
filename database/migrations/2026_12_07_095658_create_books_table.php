
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->string('title', 255);
            $table->string('author', 150);
            $table->string('isbn', 20)->unique();
            $table->string('category', 100);
            $table->text('description')->nullable();

            $table->integer('total_copies')->default(0);
            $table->integer('available_copies')->default(0);

            $table->timestamps();

            $table->index('title');
            $table->index('author');
            $table->index('category');
        });

        // Database-level protection against invalid copy counts.
        DB::statement(
            'ALTER TABLE books
             ADD CONSTRAINT books_total_copies_nonnegative
             CHECK (total_copies >= 0)'
        );

        DB::statement(
            'ALTER TABLE books
             ADD CONSTRAINT books_available_copies_nonnegative
             CHECK (available_copies >= 0)'
        );

        DB::statement(
            'ALTER TABLE books
             ADD CONSTRAINT books_available_not_above_total
             CHECK (available_copies <= total_copies)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
