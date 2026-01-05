<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Notifications\Action;
use Filament\Actions\Action;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Notifications\Actions\Action as NotificationAction;

class PostStatusChanged extends Notification
{
   use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct( 
        public ?string $postId=null,
        public string $postTitle,
        public string $status,
        public ?string $byUser = null)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // return ['mail'];
         return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable)
    {
        return FilamentNotification::make()
            ->title($this->getTitle())
            ->body($this->getMessage())
            ->icon($this->getIcon())
            ->color($this->getColor())
            ->persistent()
             ->actions($this->action())
            ->toDatabase();
    }

    protected function action(){
            if( $this->status=='published'){
                return [
                    Action::make('View Post')
                            ->button()
                            ->color('success')
                            ->url(route('filament.admin.resources.posts.view', $this->postId), shouldOpenInNewTab: true),
                ];
            }else{
                return [
                    Action::make('Edit Now')
                            ->button()
                            ->color('danger')
                            ->url(route('filament.admin.resources.posts.edit', $this->postId), shouldOpenInNewTab: true),
                ];
            }
    }
     protected function getTitle(): string
    {
        return match ($this->status) {
            'published' => 'Post Published 🎉',
            'approved' => 'Post Approved 🎉',
            'rejected'  => 'Post Rejected ❌',
            default     => 'Post Status Updated',
        };
    }

    protected function getMessage(): string
    {
        return match ($this->status) {
            'published' =>
                "Your post '{$this->postTitle}' has been published.",
            'approved' =>
                "Your post '{$this->postTitle}' has been approved.",
            'rejected' =>
                "Your post '{$this->postTitle}' was rejected. Please review and resubmit.",
            default =>
                "The status of '{$this->postTitle}' has changed.",
        };
    }

    protected function getIcon(): string
    {
        return match ($this->status) {
            'published'=>'heroicon-o-clipboard-document-check', 
            'approved' => 'heroicon-o-check-badge',
            'rejected' => 'heroicon-o-x-circle',
             default => 'heroicon-o-bell',
        };
    }

protected function getColor(): string
{
    return match ($this->status) {
        'approved', 'published' => 'success',
        'rejected' => 'danger',
        default => 'gray',
    };
}

}
