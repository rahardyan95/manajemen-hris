<?php

namespace App\Events;

use App\Models\Announcement;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AnnouncementPublished implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Announcement $announcement,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('announcements'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'announcement' => [
                'id' => $this->announcement->id,
                'title' => $this->announcement->title,
                'content' => $this->announcement->content,
                'priority' => $this->announcement->priority,
                'published_at' => $this->announcement->published_at?->toISOString(),
                'author' => $this->announcement->author?->name,
            ],
            'message' => 'Pengumuman baru: ' . $this->announcement->title,
        ];
    }

    public function broadcastAs(): string
    {
        return 'announcement.published';
    }
}
