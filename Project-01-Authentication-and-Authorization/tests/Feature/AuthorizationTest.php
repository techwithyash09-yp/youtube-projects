<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        $user = User::create([
            'name'     => $role.' Tester',
            'email'    => strtolower(str_replace(' ', '', $role)).'@example.com',
            'password' => 'password',
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_plain_user_can_open_dashboard_but_not_roles(): void
    {
        $user = $this->userWithRole('User');

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/roles')->assertForbidden();
        $this->actingAs($user)->get('/permissions')->assertForbidden();
        $this->actingAs($user)->get('/users')->assertForbidden();
    }

    public function test_manager_can_view_but_not_create(): void
    {
        $manager = $this->userWithRole('Manager');

        $this->actingAs($manager)->get('/roles')->assertOk();
        $this->actingAs($manager)->get('/roles/create')->assertForbidden();
        $this->actingAs($manager)->post('/roles', ['name' => 'Hacker'])->assertForbidden();
    }

    public function test_admin_can_create_a_role_with_permissions(): void
    {
        $admin = $this->userWithRole('Admin');

        $this->actingAs($admin)->post('/roles', [
            'name'        => 'Editor',
            'permissions' => ['view roles'],
        ])->assertRedirect(route('roles.index'));

        $this->assertTrue(Role::findByName('Editor')->hasPermissionTo('view roles'));
    }

    public function test_super_admin_passes_every_check(): void
    {
        $super = $this->userWithRole('Super Admin');

        $this->actingAs($super)->get('/permissions/create')->assertOk();
        $this->actingAs($super)->get('/roles/create')->assertOk();
    }

    public function test_admin_cannot_give_the_super_admin_role(): void
    {
        $admin = $this->userWithRole('Admin');
        $target = $this->userWithRole('User');

        $this->actingAs($admin)->put("/users/{$target->id}", ['roles' => ['Super Admin']])->assertForbidden();
        $this->assertFalse($target->fresh()->hasRole('Super Admin'));
    }

    public function test_system_role_cannot_be_deleted(): void
    {
        $super = $this->userWithRole('Super Admin');
        $manager = Role::findByName('Manager');

        $this->actingAs($super)->delete("/roles/{$manager->id}")->assertRedirect(route('roles.index'));
        $this->assertNotNull(Role::where('name', 'Manager')->first());
    }

    public function test_admin_can_create_user_with_a_role(): void
    {
        $admin = $this->userWithRole('Admin');

        $this->actingAs($admin)->post('/users', [
            'name'                  => 'Made By Admin',
            'email'                 => 'made@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'roles'                 => ['Manager'],
        ])->assertRedirect(route('users.index'));

        $this->assertTrue(User::where('email', 'made@example.com')->firstOrFail()->hasRole('Manager'));
    }

    public function test_manager_cannot_create_user(): void
    {
        $this->actingAs($this->userWithRole('Manager'))->get('/users/create')->assertForbidden();
    }
}
