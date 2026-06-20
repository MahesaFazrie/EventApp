<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $event = \App\Models\Event::findOrFail($eventId);
        
        // Cek jika sudah pernah mendaftar
        $alreadyRegistered = \App\Models\EventRegistration::where('user_id', auth()->id())
                                ->where('event_id', $event->id)
                                ->exists();
                                
        if ($alreadyRegistered) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        // Cek kuota (capacity 0 berarti tidak terbatas)
        if ($event->capacity > 0 && $event->registrations()->count() >= $event->capacity) {
            return back()->with('error', 'Mohon maaf, kuota pendaftar untuk event ini sudah penuh.');
        }

        // Simpan pendaftaran
        \App\Models\EventRegistration::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'status' => 'registered'
        ]);

        // Kirim email konfirmasi (Gunakan try catch agar tidak error jika SMTP belum di set)
        try {
            \Illuminate\Support\Facades\Mail::to(auth()->user())->send(new \App\Mail\EventRegisteredMail($event->title));
        } catch (\Exception $e) {
            // Abaikan error email di tahap ini
        }
        
        return redirect()->route('my-events.index')
                         ->with('success', 'Berhasil mendaftar ke event!');
    }
}
