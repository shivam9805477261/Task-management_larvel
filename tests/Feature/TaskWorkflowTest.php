<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TaskWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task_with_multiple_assignees(): void
    {
        Notification::fake();

        $creator = User::factory()->create(['role' => 'admin']);
        $lead = User::factory()->create(['role' => 'team_lead']);
        $employees = User::factory()->count(2)->create(['role' => 'employee']);

        $response = $this->actingAs($creator)->post('/task/store', [
            'title' => 'Prepare sprint report',
            'description' => 'Collect updates from all teams.',
            'status' => 'Pending',
            'priority' => 'High',
            'category' => 'Reporting',
            'due_date' => now()->addDay()->format('Y-m-d'),
            'team_lead_id' => $lead->id,
            'assignee_ids' => $employees->pluck('id')->all(),
        ]);

        $response->assertRedirect('/dashboard');

        $task = Task::first();

        $this->assertSame('Prepare sprint report', $task->title);
        $this->assertSame($creator->id, $task->creator_id);
        $this->assertSame($lead->id, $task->team_lead_id);
        $this->assertCount(2, $task->assignees);
        $this->assertDatabaseCount('task_user', 2);

        Notification::assertSentTo($lead, TaskAssignedNotification::class);
        Notification::assertSentTo($employees, TaskAssignedNotification::class);
    }

    public function test_completed_task_cannot_be_edited(): void
    {
        $user = User::factory()->create(['role' => 'employee']);
        $task = Task::create([
            'user_id' => $user->id,
            'creator_id' => $user->id,
            'title' => 'Locked task',
            'description' => 'Already done.',
            'status' => 'Completed',
            'priority' => 'Medium',
            'completed_at' => now(),
        ]);

        $this->actingAs($user)->post("/task/update/{$task->id}", [
            'title' => 'Changed',
            'description' => 'Changed',
            'status' => 'Completed',
            'priority' => 'Medium',
        ])->assertForbidden();
    }

    public function test_view_permission_can_open_task_but_cannot_update_it(): void
    {
        $user = User::factory()->create([
            'role' => 'employee',
            'task_permission' => 'view',
        ]);

        $task = Task::create([
            'user_id' => $user->id,
            'creator_id' => $user->id,
            'title' => 'Visible task',
            'description' => 'Can be opened, not edited.',
            'status' => 'Pending',
            'priority' => 'Medium',
        ]);

        $this->actingAs($user)
            ->get("/task/edit/{$task->id}")
            ->assertOk()
            ->assertSee('View Task');

        $this->actingAs($user)->post("/task/update/{$task->id}", [
            'title' => 'Changed',
            'description' => 'Changed',
            'status' => 'Pending',
            'priority' => 'Medium',
        ])->assertForbidden();
    }

    public function test_client_only_sees_attached_tasks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);

        $visibleTask = Task::create([
            'user_id' => $admin->id,
            'creator_id' => $admin->id,
            'client_id' => $client->id,
            'title' => 'Client project',
            'description' => 'Visible to attached client.',
            'status' => 'Pending',
            'priority' => 'Medium',
        ]);

        Task::create([
            'user_id' => $admin->id,
            'creator_id' => $admin->id,
            'client_id' => $otherClient->id,
            'title' => 'Other client project',
            'description' => 'Not visible to this client.',
            'status' => 'Pending',
            'priority' => 'Medium',
        ]);

        $response = $this->actingAs($client)->get('/dashboard');

        $response->assertOk();
        $response->assertSee($visibleTask->title);
        $response->assertDontSee('Other client project');
    }
}
