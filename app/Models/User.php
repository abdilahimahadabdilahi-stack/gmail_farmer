<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

#[Fillable(['name', 'username', 'email', 'phone', 'social_tiktok', 'social_youtube', 'social_instagram', 'social_facebook', 'password', 'role', 'status', 'active_balance', 'hold_balance', 'referral_code', 'referred_by'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active_balance' => 'decimal:2',
            'hold_balance' => 'decimal:2',
        ];
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function socialLinks(): Collection
    {
        return collect([
            'TikTok' => $this->social_tiktok,
            'YouTube' => $this->social_youtube,
            'Instagram' => $this->social_instagram,
            'Facebook' => $this->social_facebook,
        ])
            ->filter(fn (?string $url) => filled($url))
            ->map(fn (string $url, string $platform) => (object) [
                'platform' => $platform,
                'url' => $url,
            ])
            ->values();
    }

    public function scopeWithSocialLinks($query)
    {
        return $query->where(function ($query) {
            foreach (['social_tiktok', 'social_youtube', 'social_instagram', 'social_facebook'] as $column) {
                $query->orWhere(function ($inner) use ($column) {
                    $inner->whereNotNull($column)->where($column, '!=', '');
                });
            }
        });
    }
}
