<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $registrations = $user->eventRegistrations()->with('event')->latest()->get();
        
        $totalJoined = $registrations->count();
        $totalConfirmed = $registrations->where('status', 'registered')->count(); // Assuming registered is confirmed for now
        $totalUpcoming = $registrations->filter(function($reg) {
            return $reg->event->date > now();
        })->count();

        return view('dashboard.index', compact('registrations', 'totalJoined', 'totalConfirmed', 'totalUpcoming'));
    }

    public function myEvents()
    {
        $registrations = auth()->user()->eventRegistrations()->with('event')->latest()->get();
        return view('events.my-events', compact('registrations'));
    }
}
