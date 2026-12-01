<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $proof_url
 * @property string|null $proof_image
 * @property string|null $account_email
 * @property string|null $account_code
 * @property string|null $account_password
 * @property string|null $platform
 * @property int|null $social_task_id
 * @property string $reward_amount
 * @property bool $hold_credited
 * @property 'pending'|'approved'|'rejected' $status
 * @property string|null $rejection_reason
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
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
