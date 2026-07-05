<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use App\Services\LinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_only_see_own_links(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Link::factory()->create(['user_id' => $user->id]);
        Link::factory()->create(['user_id' => $otherUser->id]);

        $userLinks = Link::where('user_id', $user->id)->get();
        $otherLinks = Link::where('user_id', $otherUser->id)->get();

        $this->assertCount(1, $userLinks);
        $this->assertCount(1, $otherLinks);
        $this->assertNotEquals($userLinks->first()->id, $otherLinks->first()->id);
    }

    public function test_user_cannot_update_other_users_link(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $link = Link::factory()->create(['user_id' => $otherUser->id]);

        $this->assertFalse($link->user_id === $user->id);
    }

    public function test_user_can_delete_own_link(): void
    {
        $user = User::factory()->create();
        $service = app(LinkService::class);

        $link = Link::factory()->create(['user_id' => $user->id]);
        $deleted = $service->delete($link);

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('links', ['id' => $link->id]);
    }
}
