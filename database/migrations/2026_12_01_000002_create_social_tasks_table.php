<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('action_url')->nullable();
            $table->decimal('reward_amount', 8, 2)->default(0.25);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();

        DB::table('social_tasks')->insert([
            [
                'platform' => 'Instagram',
                'title' => 'Follow our Instagram page',
                'description' => 'Follow the official Instagram account, then submit this micro-task to close it.',
                'action_url' => 'https://www.instagram.com/',
                'reward_amount' => 0.25,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform' => 'Facebook',
                'title' => 'Like our Facebook page',
                'description' => 'Like the official Facebook page, then submit this micro-task to close it.',
                'action_url' => 'https://www.facebook.com/',
                'reward_amount' => 0.25,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform' => 'Telegram',
                'title' => 'Join our Telegram channel',
                'description' => 'Join the official Telegram channel, then submit this micro-task to close it.',
                'action_url' => 'https://telegram.org/',
                'reward_amount' => 0.25,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('social_tasks');
    }
};
