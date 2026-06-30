<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Project;
use App\Models\User;

class ProjectStatusUpdatedNotification extends Notification
{
    use Queueable;

    public $project;
    public $owner;
    public $status;

    /**
     * Create a new notification instance.
     *
     * @param Project $project The project that was approved or rejected
     * @param User $owner The workspace owner who took the action
     * @param string $status 'approved' or 'rejected'
     */
    public function __construct(Project $project, User $owner, string $status)
    {
        $this->project = $project;
        $this->owner = $owner;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $statusVerb = $this->status === 'approved' ? 'approved' : 'rejected';
        
        return [
            'project_id'   => $this->project->id,
            'project_name' => $this->project->name,
            'creator_id'   => $this->owner->id,
            'creator_name' => $this->owner->first_name . ' ' . $this->owner->last_name,
            'creator_pic'  => $this->owner->profile_picture,
            'message'      => $statusVerb . ' your project request',
            'action_url'   => route('projects.show', $this->project),
        ];
    }
}
