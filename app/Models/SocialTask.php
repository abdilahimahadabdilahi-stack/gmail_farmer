<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialTask extends Model
{
    protected $fillable = [
        'platform',
        'title',
        'description',
        'action_url',
        'reward_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'reward_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
