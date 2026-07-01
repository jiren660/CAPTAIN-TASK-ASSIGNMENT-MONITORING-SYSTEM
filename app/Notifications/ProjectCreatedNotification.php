<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Project;
use App\Models\User;

class ProjectCreatedNotification extends Notification
{
    use Queueable;

    public $project;
    public $creator;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, User $creator)
    {
        $this->project = $project;
        $this->creator = $creator;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];
        
        if ($notifiable->notify_projects) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('projects.show', $this->project);
        
        return (new MailMessage)
            ->subject('New Project Approval Request: ' . $this->project->name)
            ->view('emails.projects.created', [
                'notifiable' => $notifiable,
                'project'    => $this->project,
                'creator'    => $this->creator,
                'url'        => $url,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id'   => $this->project->id,
            'project_name' => $this->project->name,
            'creator_id'   => $this->creator->id,
            'creator_name' => $this->creator->first_name . ' ' . $this->creator->last_name,
            'creator_pic'  => $this->creator->profile_picture,
            'message'      => 'requested approval for a new project',
            'action_url'   => route('projects.show', $this->project),
        ];
    }
}
