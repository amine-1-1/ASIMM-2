<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_uses_the_admin_login_route(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee(route('admin.login.store'), false);
    }

    public function test_admin_can_sign_in_and_reaches_event_management(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.events.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_cannot_sign_in_through_admin_login(): void
    {
        $member = User::factory()->create([
            'password' => Hash::make('correct-password'),
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $member->email,
                'password' => 'correct-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    private function createAdmin(): User
    {
        $role = Role::create(['name' => 'admin', 'label' => 'Administrateur']);
        $admin = User::factory()->create([
            'password' => Hash::make('correct-password'),
        ]);
        $admin->role()->associate($role);
        $admin->save();

        return $admin;
    }
}
