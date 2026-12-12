<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_dashboard_shows_only_published_events(): void
    {
        $member = User::factory()->create();

        Event::create([
            'title' => 'Published event',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-10',
            'description' => 'Visible to members.',
            'is_published' => true,
        ]);
        Event::create([
            'title' => 'Draft event',
            'start_date' => '2026-11-11',
            'end_date' => '2026-11-11',
            'description' => 'Not visible to members.',
            'is_published' => false,
        ]);

        $this->actingAs($member)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Published event')
            ->assertDontSee('Draft event');
    }

    public function test_root_redirects_authenticated_members_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}
