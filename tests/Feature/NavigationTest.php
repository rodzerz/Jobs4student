<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guests_dont_see_nav_login_or_register_links()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('Ielogoties');
        $response->assertDontSee('Reģistrēties');
    }

    /** @test */
    public function admin_sees_create_link_and_no_auth_links()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Pievienot vakanci');
        $response->assertDontSee('Ielogoties');
        $response->assertDontSee('Reģistrēties');
    }

    /** @test */
    public function regular_user_sees_mine_vacancies_link()
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Manas vakances');
        // make sure there is no create-vacancy link
        $response->assertDontSee('href="/vakances/create"');
    }
}
