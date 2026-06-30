<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Task;
use App\Models\User;

class TaskUpdatedNotification extends Notification
{
    use Queueable;

    public $task;
    public $causer;
    public $actionMessage;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task, User $causer, string $actionMessage)
    {
        $this->task = $task;
        $this->causer = $causer;
        $this->actionMessage = $actionMessage; // e.g. "sent a comment on your task", "updated the status of"
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id'   => $this->task->project_id,
            'project_name' => $this->task->title, // Use task title as project_name to reuse the UI component cleanly
            'creator_id'   => $this->causer->id,
            'creator_name' => $this->causer->first_name . ' ' . $this->causer->last_name,
            'creator_pic'  => $this->causer->profile_picture,
            'message'      => $this->actionMessage,
            'action_url'   => route('tasks.show', $this->task),
        ];
    }
}
