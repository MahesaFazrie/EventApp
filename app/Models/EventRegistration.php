<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    protected $fillable = ['user_id', 'event_id', 'status'];

    public function user()
    {
        // Pendaftaran ini milik 1 user
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        // Pendaftaran ini untuk 1 event
        return $this->belongsTo(Event::class);
    }
}
