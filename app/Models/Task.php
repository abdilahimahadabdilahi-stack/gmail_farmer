<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'proof_url',
        'proof_image',
        'account_email',
        'account_code',
        'platform',
        'social_task_id',
        'reward_amount',
        'status',
        'rejection_reason',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'reward_amount' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function socialTask()
    {
        return $this->belongsTo(SocialTask::class);
    }

    public function isClosed(): bool
    {
        return $this->completed_at !== null;
    }
}
