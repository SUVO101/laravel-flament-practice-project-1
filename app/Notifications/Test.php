<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class Test extends Notification
{
    public function __construct(
        public string $postTitle,
        public string $status,
        public ?string $byUser = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // 🔥 ONLY THIS METHOD — NO toArray(), NO toMail()
    public function toDatabase(object $notifiable)
    {
        return FilamentNotification::make()
            ->title($this->getTitle())
            ->body($this->getMessage())
            ->icon('heroicon-o-bell')
            ->color($this->getColor())
            ->persistent()
            ->toDatabase(); // ⚠️ THIS ADDS format=filament
    }

    protected function getTitle(): string
    {
        return match ($this->status) {
            'approved'  => 'Post Approved 🎉',
            'rejected'  => 'Post Rejected ❌',
            'published' => 'Post Published 🚀',
            default     => 'Post Status Updated',
        };
    }

    protected function getMessage(): string
    {
        return "Your post '{$this->postTitle}' status changed to {$this->status}.";
    }

    protected function getColor(): string
    {
        return match ($this->status) {
            'approved', 'published' => 'success',
            'rejected' => 'danger',
            default    => 'gray',
        };
    }
}
