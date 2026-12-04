<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_employee_cannot_register_an_asset(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $response = $this->actingAs($employee, 'sanctum')->postJson('/api/assets', [
            'asset_tag' => 'AST-00001',
            'name' => 'Dell Latitude 5440',
            'type' => 'hardware',
        ]);

        $response->assertStatus(403);
    }

    public function test_it_staff_can_register_an_asset(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);

        $response = $this->actingAs($itStaff, 'sanctum')->postJson('/api/assets', [
            'asset_tag' => 'AST-00001',
            'name' => 'Dell Latitude 5440',
            'type' => 'hardware',
        ]);

        $response->assertCreated()->assertJsonPath('status', 'available');
    }

    public function test_an_asset_can_be_assigned_and_returned(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $employee = User::factory()->create(['role' => 'employee']);
        $asset = Asset::factory()->create(['status' => 'available']);

        $assign = $this->actingAs($itStaff, 'sanctum')->postJson("/api/assets/{$asset->id}/assign", [
            'user_id' => $employee->id,
        ]);
        $assign->assertCreated();
        $this->assertDatabaseHas('assets', ['id' => $asset->id, 'status' => 'assigned']);

        $return = $this->actingAs($itStaff, 'sanctum')->postJson("/api/assets/{$asset->id}/unassign");
        $return->assertOk();
        $this->assertDatabaseHas('assets', ['id' => $asset->id, 'status' => 'available']);
    }

    public function test_an_already_assigned_asset_cannot_be_reassigned_directly(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $employee = User::factory()->create(['role' => 'employee']);
        $asset = Asset::factory()->create(['status' => 'assigned']);

        $response = $this->actingAs($itStaff, 'sanctum')->postJson("/api/assets/{$asset->id}/assign", [
            'user_id' => $employee->id,
        ]);

        $response->assertStatus(422);
    }
}
