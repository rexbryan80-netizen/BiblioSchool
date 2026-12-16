
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The table and its required columns already exist.
        // Nothing needs to be created.
    }

    public function down(): void
    {
        // Preserve the existing login_challenges table.
    }
};
