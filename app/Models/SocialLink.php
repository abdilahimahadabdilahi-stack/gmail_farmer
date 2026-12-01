<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class SocialLink extends Model
{
    protected $fillable = [
        'platform',
        'url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public static function displayLinks(): Collection
    {
        if (! Schema::hasTable('social_links')) {
            return collect(config('site.social', []))
                ->filter()
                ->map(fn (string $url, string $platform) => new self([
                    'platform' => ucfirst($platform),
                    'url' => $url,
                    'sort_order' => 0,
                    'is_active' => true,
                ]))
                ->values();
        }

        return static::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('platform')
            ->get();
    }
}
