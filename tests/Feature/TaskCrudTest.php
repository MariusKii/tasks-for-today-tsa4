<?php

namespace Tests\Feature;

use App\Mail\TaskCompleted;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $changes = []): array
    {
        return array_merge(['title' => 'Prepare TSA4 demo', 'task_date' => '2026-11-28', 'status' => 'pending'], $changes);
    }

    public function test_guests_cannot_access_any_management_action(): void
    {
        $task = Task::factory()->create();
        $this->get('/tasks/create')->assertRedirect('/login');
        $this->get("/tasks/$task->id/edit")->assertRedirect('/login');
        $this->post('/tasks', $this->data())->assertRedirect('/login');
        $this->put("/tasks/$task->id", $this->data(['status' => 'done']))->assertRedirect('/login');
        $this->patch("/tasks/$task->id", $this->data())->assertRedirect('/login');
        $this->delete("/tasks/$task->id")->assertRedirect('/login');
        $this->assertDatabaseCount('tasks', 1);
        $this->assertSame('pending', $task->fresh()->status);
        $this->assertFalse($task->fresh()->is_archived);
    }

    public function test_authenticated_user_can_create_view_and_edit_task(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/tasks/create')->assertOk();
        $this->post('/tasks', $this->data(['is_archived' => true, 'user_id' => 999]))->assertSessionHasNoErrors();
        $task = Task::firstOrFail();
        $this->assertSame($user->id, $task->user_id);
        $this->assertFalse($task->is_archived);
        $this->get("/tasks/$task->id")->assertOk()->assertSee('Prepare TSA4 demo');
        $this->get("/tasks/$task->id/edit")->assertOk();
        $this->put("/tasks/$task->id", $this->data(['title' => 'Updated task']))->assertRedirect("/tasks/$task->id");
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated task']);
    }

    public function test_invalid_submissions_are_rejected_and_original_data_is_preserved(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/tasks', [])->assertSessionHasErrors(['title', 'task_date', 'status']);
        $this->post('/tasks', $this->data(['title' => str_repeat('a', 256), 'task_date' => '2026-02-30', 'status' => 'completed']))->assertSessionHasErrors(['title', 'task_date', 'status']);
        $this->assertDatabaseCount('tasks', 0);
        $task = Task::factory()->create();
        $this->put("/tasks/$task->id", $this->data(['title' => ' ', 'status' => 'invalid']))->assertSessionHasErrors(['title', 'status']);
        $this->assertSame('pending', $task->fresh()->status);
    }

    public function test_archive_preserves_record_and_excludes_it_from_public_pages(): void
    {
        $task = Task::factory()->create(['title' => 'Archived secret task']);
        $this->actingAs(User::factory()->create())->delete("/tasks/$task->id")->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_archived' => true]);
        $this->get('/')->assertDontSee('Archived secret task');
        $this->get('/tasks')->assertDontSee('Archived secret task');
        $this->get("/tasks/$task->id")->assertNotFound();
        $this->get("/tasks/$task->id/edit")->assertNotFound();
        $this->put("/tasks/$task->id", $this->data())->assertNotFound();
        $this->delete("/tasks/$task->id")->assertNotFound();
    }

    public function test_pending_to_done_sends_one_completion_email_to_configured_recipient(): void
    {
        Mail::fake();
        config(['tasks.completion_recipient' => 'group@example.test']);
        $task = Task::factory()->create();
        $this->actingAs(User::factory()->create())->put("/tasks/$task->id", $this->data(['status' => 'done']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'done']);
        Mail::assertSent(TaskCompleted::class, fn ($mail) => $mail->task->id === $task->id && $mail->task->status === 'done' && $mail->hasTo('group@example.test'));
        Mail::assertSentCount(1);
    }

    public function test_editing_done_task_does_not_resend_email_but_recompletion_does(): void
    {
        Mail::fake();
        $task = Task::factory()->create(['status' => 'done']);
        $this->actingAs(User::factory()->create())->put("/tasks/$task->id", $this->data(['title' => 'Renamed', 'status' => 'done']));
        Mail::assertNothingSent();
        $this->put("/tasks/$task->id", $this->data(['status' => 'pending']));
        Mail::assertNothingSent();
        $this->put("/tasks/$task->id", $this->data(['status' => 'done']));
        $this->put("/tasks/$task->id", $this->data(['status' => 'done']));
        Mail::assertSentCount(1);
    }

    public function test_creation_and_archiving_do_not_send_completion_email(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create())->post('/tasks', $this->data(['status' => 'done']));
        $task = Task::firstOrFail();
        $this->delete("/tasks/$task->id");
        Mail::assertNothingSent();
    }

    public function test_email_template_escapes_task_title_and_includes_details(): void
    {
        $task = Task::factory()->create(['title' => '<script>unsafe</script>', 'status' => 'done']);
        (new TaskCompleted($task))->assertSeeInHtml('&lt;script&gt;unsafe&lt;/script&gt;', false)->assertSeeInHtml('Done')->assertSeeInHtml(route('tasks.show', $task));
    }

    public function test_mail_failure_leaves_task_saved_and_displays_honest_warning(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('Test transport unavailable'));
        $task = Task::factory()->create();
        $this->actingAs(User::factory()->create())->put("/tasks/$task->id", $this->data(['status' => 'done']))->assertSessionHas('warning');
        $this->assertSame('done', $task->fresh()->status);
    }

    public function test_public_profile_does_not_expose_first_registered_accounts_details(): void
    {
        User::factory()->create(['email' => 'private-account@example.test']);
        $this->get('/profile')->assertOk()->assertDontSee('private-account@example.test');
        $this->get('/account')->assertRedirect('/login');
    }

    public function test_all_registered_members_can_manage_the_shared_board(): void
    {
        $task = User::factory()->create()->tasks()->create($this->data());
        $this->actingAs(User::factory()->create())->get("/tasks/$task->id/edit")->assertOk();
        $this->put("/tasks/$task->id", $this->data(['title' => 'Group contribution']))->assertSessionHasNoErrors();
        $this->assertSame('Group contribution', $task->fresh()->title);
    }

    public function test_account_deletion_preserves_shared_tasks(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create($this->data());
        $this->actingAs($user)->delete('/account', ['password' => 'password'])->assertRedirect('/');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'user_id' => null]);
    }
}
