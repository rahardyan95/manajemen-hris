<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        $announcements = Announcement::active()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('guest.home', compact('announcements'));
    }

    public function about()
    {
        return view('guest.about');
    }

    public function careers()
    {
        return view('guest.careers');
    }

    public function contact()
    {
        return view('guest.contact');
    }
}
