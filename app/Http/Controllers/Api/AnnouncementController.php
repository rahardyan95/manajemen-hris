<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * List active announcements.
     */
    public function index(Request $request)
    {
        $announcements = Announcement::active()
            ->with('author')
            ->latest('published_at')
            ->paginate($request->input('per_page', 10));

        $items = collect($announcements->items())->map(function ($announcement) {
            return [
                'id' => $announcement->id,
                'title' => $announcement->title,
                'content' => $announcement->content,
                'priority' => $announcement->priority,
                'published_at' => $announcement->published_at?->toISOString(),
                'expires_at' => $announcement->expires_at?->toISOString(),
                'author' => $announcement->author?->name,
                'is_active' => $announcement->is_active,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'announcements' => $items,
                'pagination' => [
                    'current_page' => $announcements->currentPage(),
                    'last_page' => $announcements->lastPage(),
                    'per_page' => $announcements->perPage(),
                    'total' => $announcements->total(),
                ],
            ],
        ]);
    }

    /**
     * Get announcement detail.
     */
    public function show(Announcement $announcement)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $announcement->id,
                'title' => $announcement->title,
                'content' => $announcement->content,
                'priority' => $announcement->priority,
                'published_at' => $announcement->published_at?->toISOString(),
                'expires_at' => $announcement->expires_at?->toISOString(),
                'author' => $announcement->author?->name,
                'is_active' => $announcement->is_active,
            ],
        ]);
    }
}
