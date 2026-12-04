<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_employee_can_create_a_ticket(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $category = TicketCategory::factory()->create();

        $response = $this->actingAs($employee, 'sanctum')->postJson('/api/tickets', [
            'subject' => 'My laptop will not boot',
            'description' => 'The laptop shows a black screen on startup.',
            'category_id' => $category->id,
            'priority' => 'high',
        ]);

        $response->assertCreated()->assertJsonPath('created_by', $employee->id);
        $this->assertDatabaseHas('tickets', ['subject' => 'My laptop will not boot', 'status' => 'open']);
    }

    public function test_an_employee_cannot_see_another_employees_ticket(): void
    {
        $owner = User::factory()->create(['role' => 'employee']);
        $other = User::factory()->create(['role' => 'employee']);
        $ticket = Ticket::factory()->create(['created_by' => $owner->id]);

        $response = $this->actingAs($other, 'sanctum')->getJson("/api/tickets/{$ticket->id}");

        $response->assertStatus(403);
    }

    public function test_an_employee_cannot_assign_or_change_status_of_a_ticket(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $ticket = Ticket::factory()->create(['created_by' => $employee->id]);

        $response = $this->actingAs($employee, 'sanctum')->putJson("/api/tickets/{$ticket->id}", [
            'status' => 'resolved',
            'assigned_to' => $itStaff->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_it_staff_can_assign_prioritize_and_resolve_a_ticket(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $ticket = Ticket::factory()->create(['status' => 'open']);

        $response = $this->actingAs($itStaff, 'sanctum')->putJson("/api/tickets/{$ticket->id}", [
            'assigned_to' => $itStaff->id,
            'priority' => 'urgent',
            'status' => 'resolved',
        ]);

        $response->assertOk()->assertJsonPath('status', 'resolved');
        $this->assertNotNull($response->json('resolved_at'));
    }

    public function test_it_staff_can_comment_on_any_ticket(): void
    {
        $itStaff = User::factory()->create(['role' => 'it_staff']);
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($itStaff, 'sanctum')->postJson("/api/tickets/{$ticket->id}/comments", [
            'body' => 'Looking into this now.',
            'is_internal' => true,
        ]);

        $response->assertCreated()->assertJsonPath('is_internal', true);
    }

    public function test_an_employee_comment_is_never_internal(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $ticket = Ticket::factory()->create(['created_by' => $employee->id]);

        $response = $this->actingAs($employee, 'sanctum')->postJson("/api/tickets/{$ticket->id}/comments", [
            'body' => 'Any update?',
            'is_internal' => true,
        ]);

        $response->assertCreated()->assertJsonPath('is_internal', false);
    }
}
