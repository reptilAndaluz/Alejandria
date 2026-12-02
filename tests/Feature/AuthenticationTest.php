<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible_and_disabled_auth_routes_return_not_found(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Acceder')
            ->assertDontSee('¿Olvidaste tu contraseña?');

        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $this->get('/password/reset')->assertNotFound();
        $this->get('/email/verify')->assertNotFound();
        $this->get('/password/confirm')->assertNotFound();
    }

    public function test_administrator_is_redirected_to_admin_panel_after_login(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Panel de administración');
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_edit_and_update_profile(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);

        $this->actingAs($user)
            ->get(route('home.edit'))
            ->assertOk()
            ->assertSee('Editar tus datos');

        $this->actingAs($user)
            ->put(route('home.update'), [
                'name' => 'Nombre Actualizado',
                'email' => $user->email,
                'current_password' => 'oldpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nombre Actualizado', $user->name);
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_only_administrators_can_access_admin_panel(): void
    {
        $this->get(route('admin.index'))->assertRedirect(route('login'));

        $regularUser = User::factory()->create();
        $this->actingAs($regularUser)
            ->get(route('admin.index'))
            ->assertForbidden();

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Panel de administración');
    }

    public function test_admin_user_seeder_creates_admin_user(): void
    {
        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@biblioteca.es'))->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
    }
}
