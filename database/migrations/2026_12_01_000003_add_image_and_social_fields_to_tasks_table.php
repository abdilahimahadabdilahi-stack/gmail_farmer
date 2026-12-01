<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('tasks', 'proof_image')) {
                $table->string('proof_image')->nullable()->after('proof_url');
            }

            if (! Schema::hasColumn('tasks', 'platform')) {
                $table->string('platform')->nullable()->after('account_code');
            }

            if (! Schema::hasColumn('tasks', 'social_task_id')) {
                $table->foreignId('social_task_id')->nullable()->after('platform')->constrained('social_tasks')->nullOnDelete();
            }

            if (! Schema::hasColumn('tasks', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('rejection_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'social_task_id')) {
                $table->dropConstrainedForeignId('social_task_id');
            }

            foreach (['proof_image', 'platform', 'completed_at'] as $column) {
                if (Schema::hasColumn('tasks', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
