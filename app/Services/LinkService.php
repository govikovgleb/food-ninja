<?php

namespace App\Services;

use App\Generators\ShortCodeGenerator;
use App\Models\Link;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class LinkService
{
    public function __construct(
        private ShortCodeGenerator $generator,
        private UrlNormalizer $normalizer,
    ) {}

    public function create(User $user, string $originalUrl): Link
    {
        $normalizedUrl = $this->normalizer->normalize($originalUrl);
        $shortCode = $this->generator->generate();

        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => $normalizedUrl,
            'short_code' => $shortCode,
        ]);

        Cache::forget("user:{$user->id}:stats");

        return $link;
    }

    public function delete(Link $link): bool
    {
        $userId = $link->user_id;
        $deleted = $link->delete();

        Cache::forget("short:{$link->short_code}");
        Cache::forget("user:{$userId}:stats");

        return $deleted;
    }

    public function toggleActive(Link $link): Link
    {
        $link->update(['is_active' => !$link->is_active]);
        Cache::forget("short:{$link->short_code}");

        return $link;
    }
}
