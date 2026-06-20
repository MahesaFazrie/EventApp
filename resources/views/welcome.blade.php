<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'EventApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-['Inter'] text-slate-800 bg-white">
    
    <!-- Navbar -->
    <nav class="bg-[#0f172a] text-white py-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-1.5 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tight">EventApp</span>
            </div>
            
            <div class="hidden md:flex gap-6 items-center">
                <a href="#" class="bg-slate-800 text-white px-4 py-2 rounded-md font-medium text-sm">Home</a>
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white font-medium text-sm transition">Daftar Event</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-slate-300 hover:text-white px-4 py-2 border border-slate-700 rounded-md hover:bg-slate-800 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white px-4 py-2 border border-slate-700 rounded-md hover:bg-slate-800 transition">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium px-4 py-2 rounded-md transition shadow-lg shadow-indigo-600/20">Daftar Gratis</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-[#0f172a] text-white pt-20 pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-orange-400 font-semibold text-sm tracking-wider uppercase mb-6 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                Platform Event Indonesia #1
            </p>
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                Temukan & Ikuti <br>
                <span class="text-indigo-400">Event Terbaik</span> di Sekitarmu
            </h1>
            <p class="text-slate-300 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                EventApp memudahkan kamu mendaftar event, mendapat konfirmasi otomatis lewat email, dan mengelola semua jadwal dalam satu tempat.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('events.index') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-4 rounded-lg font-semibold text-lg transition shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Lihat Semua Event
                </a>
                <a href="{{ route('register') }}" class="bg-transparent border border-slate-600 text-white hover:bg-slate-800 hover:border-slate-500 px-8 py-4 rounded-lg font-semibold text-lg transition flex items-center justify-center gap-2">
                    Daftar Sekarang — Gratis
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="py-10 border-b border-[#1A2E47]" style="background-color: #1A2E47;">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-slate-600/50">
                <div>
                    <h3 class="text-4xl font-bold text-indigo-400 mb-1">{{ $stats['active_events'] }}</h3>
                    <p class="text-slate-400 text-sm font-medium">Event Aktif</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold text-indigo-400 mb-1">{{ $stats['registered_users'] }}</h3>
                    <p class="text-slate-400 text-sm font-medium">Peserta Terdaftar</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold text-indigo-400 mb-1">{{ $stats['satisfaction_rate'] }}</h3>
                    <p class="text-slate-400 text-sm font-medium">Kepuasan Pengguna</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold text-indigo-400 mb-1">{{ $stats['event_categories'] }}</h3>
                    <p class="text-slate-400 text-sm font-medium">Kategori Event</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Events Section -->
    <div class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                    Event Unggulan <span class="text-2xl">🔥</span>
                </h2>
                <p class="text-slate-500">Event pilihan yang paling banyak diminati minggu ini</p>
            </div>
            <a href="{{ route('events.index') }}" class="hidden sm:inline-flex border border-slate-300 text-slate-700 hover:bg-slate-50 hover:text-slate-900 px-5 py-2.5 rounded-lg font-medium text-sm transition items-center gap-2">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredEvents as $index => $event)
                @php
                    // Variasi warna untuk card dummy
                    $colors = [
                        ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'badge' => 'Teknologi', 'icon' => '🚀'],
                        ['bg' => 'bg-pink-50', 'text' => 'text-pink-600', 'badge' => 'Desain', 'icon' => '🎨'],
                        ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'badge' => 'Bisnis', 'icon' => '💼']
                    ];
                    $theme = $colors[$index % count($colors)];
                    
                    // Hitung sisa hari
                    $daysLeft = now()->diffInDays($event->date, false);
                    $daysText = $daysLeft > 0 ? $daysLeft . ' hari lagi' : 'Telah berlalu';
                @endphp
                
                <div class="border border-slate-200 rounded-2xl overflow-hidden hover:shadow-xl hover:shadow-slate-200/50 transition duration-300 bg-white flex flex-col h-full">
                    <div class="{{ $theme['bg'] }} h-40 flex items-center justify-center text-6xl">
                        {{ $theme['icon'] }}
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <span class="{{ $theme['text'] }} {{ $theme['bg'] }} px-3 py-1 rounded-full text-xs font-semibold self-start mb-4">
                            {{ $theme['badge'] }}
                        </span>
                        <h3 class="text-xl font-bold text-slate-900 mb-3 leading-snug">{{ $event->title }}</h3>
                        
                        <div class="space-y-2 mt-auto mb-6">
                            <div class="flex items-center gap-2 text-slate-500 text-sm">
                                <svg class="w-4 h-4 text-pink-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                <span class="truncate">{{ $event->location ?? 'Lokasi belum ditentukan' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-500 text-sm">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>{{ $event->date->format('d F Y • H:i') }} WIB</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-1.5 text-amber-600 bg-amber-50 px-3 py-1 rounded-full text-xs font-medium">
                                <span>⏳</span> {{ $daysText }}
                            </div>
                            <a href="{{ route('events.show', $event->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-lg text-sm transition">
                                Daftar
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-slate-50 rounded-2xl border border-slate-200 border-dashed">
                    <p class="text-slate-500 font-medium">Belum ada event unggulan minggu ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-slate-50 py-24 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Kenapa EventApp?</h2>
                <p class="text-slate-500 text-lg">Fitur lengkap untuk pengalaman event terbaik</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="bg-blue-50 w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-6">
                        📧
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Konfirmasi Email Otomatis</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Langsung terima email konfirmasi setelah mendaftar — tidak perlu menunggu verifikasi manual.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="bg-orange-50 w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-6">
                        📋
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Kelola Event dengan Mudah</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Admin dapat membuat, mengedit, dan menghapus event kapan saja melalui panel admin.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="bg-emerald-50 w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-6">
                        📊
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Dashboard Personal</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Pantau semua event yang kamu ikuti, status pendaftaran, dan jadwal mendatang dalam satu tampilan.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="bg-amber-50 w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-6">
                        🔒
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">Autentikasi Aman</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Sistem login berbasis Laravel Auth yang aman memastikan hanya pengguna terdaftar yang bisa mendaftar event.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#0f172a] text-slate-400 py-8 border-t border-slate-800 text-center text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            &copy; 2026 EventApp • Dibuat dengan <span class="text-red-500">❤️</span> untuk komunitas Indonesia
        </div>
    </footer>

</body>
</html>
