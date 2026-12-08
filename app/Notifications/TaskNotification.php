<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Task $task,
        public string $type,
        public string $actorName,
        public ?string $extra = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'type' => $this->type, // assigned | status_updated | attachment_uploaded
            'actor_name' => $this->actorName,
            'extra' => $this->extra,
        ];
    }
}