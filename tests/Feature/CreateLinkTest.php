<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_create_link(): void
    {
        $user = User::factory()->create();
        $service = app(LinkService::class);

        $link = $service->create($user, 'https://example.com');

        $this->assertDatabaseHas('links', [
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
        ]);
        $this->assertNotNull($link->short_code);
        $this->assertEquals(7, strlen($link->short_code));
    }

    public function test_short_code_is_generated_with_7_characters(): void
    {
        $user = User::factory()->create();
        $service = app(LinkService::class);

        $link = $service->create($user, 'https://example.com');

        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]{7}$/', $link->short_code);
    }

    public function test_url_is_normalized_with_https(): void
    {
        $user = User::factory()->create();
        $service = app(LinkService::class);

        $link = $service->create($user, 'example.com');

        $this->assertEquals('https://example.com', $link->original_url);
    }

    public function test_blocked_schemes_are_rejected(): void
    {
        $user = User::factory()->create();
        $service = app(LinkService::class);

        $this->expectException(\InvalidArgumentException::class);
        $service->create($user, 'javascript:alert(1)');
    }
}
