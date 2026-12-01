<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserSocialLinkController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('dashboard.social-links', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'social_tiktok' => ['nullable', 'url', 'max:2048'],
            'social_youtube' => ['nullable', 'url', 'max:2048'],
            'social_instagram' => ['nullable', 'url', 'max:2048'],
            'social_facebook' => ['nullable', 'url', 'max:2048'],
        ]);

        $request->user()->update([
            'social_tiktok' => filled($validated['social_tiktok'] ?? null) ? $validated['social_tiktok'] : null,
            'social_youtube' => filled($validated['social_youtube'] ?? null) ? $validated['social_youtube'] : null,
            'social_instagram' => filled($validated['social_instagram'] ?? null) ? $validated['social_instagram'] : null,
            'social_facebook' => filled($validated['social_facebook'] ?? null) ? $validated['social_facebook'] : null,
        ]);

        return redirect()->route('social-links.edit')->with('success', 'Your social media links have been saved.');
    }
}
