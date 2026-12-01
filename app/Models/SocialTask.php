<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $platform
 * @property string $title
 * @property string|null $description
 * @property string|null $action_url
 * @property string $reward_amount
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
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
