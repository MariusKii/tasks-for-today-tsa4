<?php

namespace Tests\Feature;

use App\Mail\TaskCompleted;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoApiTransport;
use Symfony\Component\Mailer\Transport\FailoverTransport;
use Tests\TestCase;

class CompletionEmailDeliveryTest extends TestCase
{
    use RefreshDatabase;

    private function complete(Task $task): TestResponse
    {
        return $this->put("/tasks/$task->id", ['title' => $task->title, 'task_date' => $task->task_date->toDateString(), 'status' => 'done']);
    }

    public function test_all_configured_group_recipients_get_private_messages_without_duplicates(): void
    {
        Mail::fake();
        config(['tasks.completion_recipients' => ['first@example.test', ' SECOND@example.test ', 'first@example.test', 'third@example.test', 'fourth@example.test']]);
        $task = Task::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->complete($task)->assertSessionHasNoErrors();
        foreach (['first', 'second', 'third', 'fourth'] as $member) {
            Mail::assertSent(TaskCompleted::class, fn ($mail) => $mail->hasTo("$member@example.test") && count($mail->to) === 1 && $mail->cc === [] && $mail->bcc === []);
        }
        Mail::assertSentCount(4);
        $this->complete($task);
        Mail::assertSentCount(4);
    }

    public function test_invalid_recipient_list_warns_without_sending_to_anyone(): void
    {
        Mail::fake();
        config(['tasks.completion_recipients' => ['member@example.test', 'invalid-address']]);
        $task = Task::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->complete($task)->assertSessionHas('warning');
        Mail::assertNothingSent();
        $this->assertSame('done', $task->fresh()->status);
    }

    public function test_log_mail_success_message_explains_where_the_notification_went(): void
    {
        Mail::fake();
        config(['mail.default' => 'log']);
        $this->actingAs(User::factory()->create());
        $this->complete(Task::factory()->create())->assertSessionHas('success', 'Task completed. Completion email recorded in the application logs.');
    }

    public function test_brevo_uses_https_api_transport_without_making_a_network_request(): void
    {
        config(['services.brevo.key' => 'test-only-api-key']);
        $this->assertInstanceOf(BrevoApiTransport::class, Mail::mailer('brevo')->getSymfonyTransport());
    }

    public function test_existing_failover_mailer_still_resolves_without_connecting(): void
    {
        $this->assertInstanceOf(FailoverTransport::class, Mail::mailer('failover')->getSymfonyTransport());
    }

    public function test_unconfigured_brevo_fails_explicitly_without_exposing_a_key(): void
    {
        config(['services.brevo.key' => null]);
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('The Brevo API key is not configured.');
        Mail::mailer('brevo');
    }
}
