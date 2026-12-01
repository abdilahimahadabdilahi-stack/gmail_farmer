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
        'account_password',
        'platform',
        'social_task_id',
        'reward_amount',
        'hold_credited',
        'status',
        'rejection_reason',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'account_password' => 'encrypted',
            'reward_amount' => 'decimal:2',
            'hold_credited' => 'boolean',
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
