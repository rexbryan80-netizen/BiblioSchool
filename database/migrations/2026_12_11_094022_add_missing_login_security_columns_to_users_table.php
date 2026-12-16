
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addFailedAttempts = !Schema::hasColumn('users', 'failed_login_attempts');
        $addWindowStarted = !Schema::hasColumn('users', 'failed_login_window_started_at');
        $addLockedUntil = !Schema::hasColumn('users', 'locked_until');
        $addLockoutLevel = !Schema::hasColumn('users', 'lockout_level');

        Schema::table('users', function (Blueprint $table) use (
            $addFailedAttempts,
            $addWindowStarted,
            $addLockedUntil,
            $addLockoutLevel
        ) {
            if ($addFailedAttempts) {
                $table->unsignedInteger('failed_login_attempts')->default(0);
            }

            if ($addWindowStarted) {
                $table->timestamp('failed_login_window_started_at')->nullable();
            }

            if ($addLockedUntil) {
                $table->timestamp('locked_until')->nullable();
            }

            if ($addLockoutLevel) {
                $table->unsignedTinyInteger('lockout_level')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Preserve login security data when rolling back.
    }
};
