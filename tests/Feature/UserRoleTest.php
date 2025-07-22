<?php

namespace Tests\Feature;

use App\Models\User;
use Modules\AccessManagement\Entities\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    /** @test */
    // public function create_user_with_role()
    // {
    //     $role = Role::findByName('seller');

    //     $user = User::factory()->create();
    //     $user->assignRole($role);

    //     $this->assertTrue($user->hasRole('seller'));
    // }

    /** @test */
    // public function it_can_assign_permissions_to_a_role()
    // {
    //     $role = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'api']);

    //     $permissions = [
    //         Permission::firstOrCreate(['name' => 'view stats sales', 'guard_name' => 'api']),
    //         Permission::firstOrCreate(['name' => 'comment stats sales', 'guard_name' => 'api']),
    //     ];

    //     $role->syncPermissions($permissions);

    //     $this->assertCount(2, $role->permissions);
    //     $this->assertTrue($role->hasPermissionTo('comment stats sales'));
    // }

    /** @test */
    public function user_with_permission_can_access_protected_route()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view users');

        $this->actingAs($user, 'api')
            ->getJson('/api/v1/admin/users')
            ->assertStatus(200);
    }
}
