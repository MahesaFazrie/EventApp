<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;
    // Placeholder field yang nantinya akan diizinkan mass-assignment
    protected $fillable = ['title', 'description', 'date', 'location', 'capacity'];

    // Cast data tipe date agar menjadi object Carbon secara otomatis
    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function registrations()
    {
        // 1 event bisa memiliki banyak pendaftar
        return $this->hasMany(EventRegistration::class);
    }
}
