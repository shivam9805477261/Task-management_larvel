<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_change_user_role(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($superAdmin)
            ->post("/admin/users/{$client->id}/role", [
                'role' => 'employee',
                'task_permission' => 'view',
            ])
            ->assertRedirect();

        $this->assertSame('employee', $client->fresh()->role);
        $this->assertSame('view', $client->fresh()->task_permission);
    }

    public function test_admin_cannot_change_user_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($admin)
            ->post("/admin/users/{$client->id}/role", [
                'role' => 'employee',
                'task_permission' => 'edit',
            ])
            ->assertForbidden();

        $this->assertSame('client', $client->fresh()->role);
    }

    public function test_super_admin_cannot_remove_own_super_admin_role(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($superAdmin)
            ->post("/admin/users/{$superAdmin->id}/role", [
                'role' => 'employee',
                'task_permission' => 'edit',
            ])
            ->assertRedirect();

        $this->assertSame('super_admin', $superAdmin->fresh()->role);
    }
}
