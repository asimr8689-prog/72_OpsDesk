<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_list_users(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($itStaff, 'sanctum')->getJson('/api/users')->assertStatus(403);
        $this->actingAs($admin, 'sanctum')->getJson('/api/users')->assertOk();
    }

    public function test_only_admin_can_manage_departments(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($itStaff, 'sanctum')->postJson('/api/departments', ['name' => 'R&D'])->assertStatus(403);
        $this->actingAs($admin, 'sanctum')->postJson('/api/departments', ['name' => 'R&D'])->assertCreated();
    }

    public function test_guests_cannot_access_protected_routes(): void
    {
        $this->getJson('/api/dashboard')->assertStatus(401);
    }
}
