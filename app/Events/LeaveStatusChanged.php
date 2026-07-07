<?php

namespace App\Events;

use App\Models\Leave;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaveStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Leave $leave,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        // Broadcast to the employee's user channel
        $userId = $this->leave->employee?->user_id;

        if (!$userId) {
            return [];
        }

        return [
            new PrivateChannel('user.' . $userId),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        $statusText = match ($this->leave->status) {
            'disetujui' => 'Cuti Anda telah disetujui!',
            'ditolak' => 'Cuti Anda ditolak.',
            default => 'Status cuti telah diperbarui.',
        };

        return [
            'leave' => [
                'id' => $this->leave->id,
                'leave_type' => $this->leave->leave_type,
                'start_date' => $this->leave->start_date->toDateString(),
                'end_date' => $this->leave->end_date->toDateString(),
                'status' => $this->leave->status,
                'rejection_reason' => $this->leave->rejection_reason,
            ],
            'message' => $statusText,
        ];
    }

    public function broadcastAs(): string
    {
        return 'leave.status_changed';
    }
}
