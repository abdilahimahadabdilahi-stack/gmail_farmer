<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('tasks', 'account_password')) {
                $table->text('account_password')->nullable()->after('account_code');
            }

            if (! Schema::hasColumn('tasks', 'hold_credited')) {
                $table->boolean('hold_credited')->default(false)->after('reward_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'account_password')) {
                $table->dropColumn('account_password');
            }

            if (Schema::hasColumn('tasks', 'hold_credited')) {
                $table->dropColumn('hold_credited');
            }
        });
    }
};
