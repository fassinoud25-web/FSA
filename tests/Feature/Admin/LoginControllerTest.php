<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_request_redirects_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_form_renders(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Connexion administration');
    }

    public function test_valid_credentials_authenticate_administrator(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@fsa.test',
            'password' => Hash::make('motdepasse123'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@fsa.test',
            'password' => 'motdepasse123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_show_error_and_keep_guest(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@fsa.test',
            'password' => Hash::make('motdepasse123'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'mauvais-mot-de-passe',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
