<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 event terbaru sebagai event unggulan
        $featuredEvents = Event::latest()->take(3)->get();
        
        // Statistik (bisa diganti dengan data dinamis jika diperlukan nanti)
        $stats = [
            'active_events' => '120+',
            'registered_users' => '8.4K',
            'satisfaction_rate' => '95%',
            'event_categories' => '50+'
        ];

        return view('welcome', compact('featuredEvents', 'stats'));
    }
}
