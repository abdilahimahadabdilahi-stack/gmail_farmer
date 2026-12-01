<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'social_tiktok',
        'social_youtube',
        'social_instagram',
        'social_facebook',
    ];

    public function up(): void
    {
        foreach ($this->columns as $column) {
            if (! Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    $table->text($column)->nullable()->after('phone');
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->columns as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
