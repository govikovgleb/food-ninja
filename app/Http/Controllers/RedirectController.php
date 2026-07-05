<?php

namespace App\Http\Controllers;

use App\Jobs\RecordClick;
use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;

class RedirectController extends Controller
{
    public function __invoke(string $shortCode): RedirectResponse
    {
        $cached = Cache::remember("short:{$shortCode}", 3600, function () use ($shortCode) {
            $link = Link::where('short_code', $shortCode)
                ->where('is_active', true)
                ->select('id', 'original_url')
                ->first();

            return $link ? ['id' => $link->id, 'url' => $link->original_url] : null;
        });

        if (!$cached) {
            abort(404);
        }

        dispatch(new RecordClick(
            linkId: $cached['id'],
            ipAddress: request()->ip(),
            userAgent: request()->userAgent(),
            referer: request()->header('referer'),
        ));

        return redirect()->to($cached['url'], 302);
    }
}
