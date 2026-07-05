<?php

namespace App\Jobs;

use App\Models\Click;
use App\Models\Link;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RecordClick implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $linkId,
        public string $ipAddress,
        public ?string $userAgent,
        public ?string $referer,
    ) {}

    public function handle(): void
    {
        $link = Link::findOrFail($this->linkId);

        $link->increment('clicks_count');

        Click::create([
            'link_id' => $this->linkId,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'referer' => $this->referer,
            'created_at' => now(),
        ]);
    }
}
