
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {

            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('book_id')
                ->after('user_id')
                ->constrained('books')
                ->restrictOnDelete();

            $table->date('borrowed_at')->after('book_id');

            $table->date('due_at')->after('borrowed_at');

            $table->date('returned_at')
                ->nullable()
                ->after('due_at');

            $table->index(['user_id', 'returned_at']);
            $table->index(['book_id', 'returned_at']);
            $table->index('due_at');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropForeign(['book_id']);

            $table->dropIndex(['user_id', 'returned_at']);
            $table->dropIndex(['book_id', 'returned_at']);
            $table->dropIndex(['due_at']);

            $table->dropColumn([
                'user_id',
                'book_id',
                'borrowed_at',
                'due_at',
                'returned_at',
            ]);
        });
    }
};
