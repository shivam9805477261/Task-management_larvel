<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_delete_another_user(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($superAdmin)
            ->post("/admin/users/{$employee->id}/delete")
            ->assertRedirect();

        $this->assertDatabaseMissing('users', [
            'id' => $employee->id,
        ]);
    }

    public function test_admin_cannot_delete_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($admin)
            ->post("/admin/users/{$employee->id}/delete")
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
        ]);
    }

    public function test_super_admin_cannot_delete_themselves(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($superAdmin)
            ->post("/admin/users/{$superAdmin->id}/delete")
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $superAdmin->id,
        ]);
    }
}
