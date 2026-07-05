<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_short_link_redirects_to_original_url(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create([
            'user_id' => $user->id,
            'short_code' => 'abc1234',
            'original_url' => 'https://example.com',
        ]);

        $response = $this->get('/abc1234');

        $response->assertRedirect('https://example.com', 302);
    }

    public function test_click_count_is_incremented(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create([
            'user_id' => $user->id,
            'short_code' => 'abc1235',
            'clicks_count' => 0,
        ]);

        $this->get('/abc1235');

        $this->assertDatabaseHas('links', [
            'id' => $link->id,
            'clicks_count' => 1,
        ]);
    }

    public function test_click_is_recorded(): void
    {
        $user = User::factory()->create();
        $link = Link::factory()->create([
            'user_id' => $user->id,
            'short_code' => 'abc1236',
        ]);

        $this->get('/abc1236');

        $this->assertDatabaseHas('clicks', [
            'link_id' => $link->id,
            'ip_address' => '127.0.0.1',
        ]);
    }

    public function test_inactive_link_returns_404(): void
    {
        $user = User::factory()->create();
        Link::factory()->create([
            'user_id' => $user->id,
            'short_code' => 'abc1237',
            'is_active' => false,
        ]);

        $response = $this->get('/abc1237');

        $response->assertNotFound();
    }

    public function test_nonexistent_code_returns_404(): void
    {
        $response = $this->get('/zzzzzzz');

        $response->assertNotFound();
    }
}
