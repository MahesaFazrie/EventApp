<x-app-layout>
    <!-- Header Section -->
    <div class="bg-[#0f172a] pt-12 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-2">Halo, {{ auth()->user()->name }} 👋</h2>
                    <p class="text-slate-300">Berikut ringkasan aktivitas event kamu.</p>
                </div>
                <div>
                    <a href="{{ route('events.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm transition shadow-sm">
                        + Cari Event
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10 pb-12">
        
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Stat 1 -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center h-32">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-indigo-50 p-2 rounded-lg text-indigo-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-slate-500 text-sm font-medium">Event diikuti</span>
                </div>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $totalJoined }}</div>
            </div>
            
            <!-- Stat 2 -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center h-32">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-emerald-50 p-2 rounded-lg text-emerald-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-slate-500 text-sm font-medium">Terkonfirmasi</span>
                </div>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $totalConfirmed }}</div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center h-32">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-amber-50 p-2 rounded-lg text-amber-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-slate-500 text-sm font-medium">Mendatang</span>
                </div>
                <div class="text-3xl font-bold text-slate-900 mt-1">{{ $totalUpcoming }}</div>
            </div>
        </div>

        <!-- Section Title -->
        <div class="flex items-center justify-between mb-8 mt-16">
            <h3 class="text-lg font-bold text-slate-900">Event yang saya ikuti</h3>
            <a href="{{ route('events.index') }}" class="bg-white border border-slate-200 text-slate-600 px-4 py-1.5 rounded-full text-sm font-medium hover:bg-slate-50 transition">
                Cari event lain &rarr;
            </a>
        </div>

        <!-- Events List -->
        @if($registrations->isEmpty())
            <div class="text-center py-12">
                <p class="text-slate-500">
                    🤔 Kamu belum ikut event apapun. 
                    <a href="{{ route('events.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium transition">Cari event sekarang &rarr;</a>
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($registrations as $reg)
                <div class="border border-slate-200 p-6 rounded-2xl hover:border-indigo-300 hover:shadow-md transition bg-slate-50 relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                    
                    <div class="relative z-10">
                        <h3 class="font-bold text-xl text-slate-900 mb-2 truncate pr-8">{{ $reg->event->title }}</h3>
                        
                        <div class="flex items-center gap-2 text-slate-500 text-sm mb-4">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>{{ $reg->event->date->format('d M Y • H:i') }} WIB</span>
                        </div>
                        
                        <div class="flex items-center justify-between mt-6">
                            <span class="bg-emerald-100 text-emerald-700 font-semibold text-xs px-3 py-1 rounded-full flex items-center gap-1.5">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                                {{ ucfirst($reg->status) }}
                            </span>
                            <a href="{{ route('events.show', $reg->event->id) }}" class="text-indigo-600 font-medium hover:text-indigo-800 transition text-sm flex items-center gap-1">
                                Detail Event &rarr;
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
