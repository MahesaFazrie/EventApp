<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                        Event Saya <span class="text-2xl">🎟️</span>
                    </h2>
                    <p class="text-slate-500">Daftar event yang telah kamu daftarkan.</p>
                </div>
                
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($registrations as $reg)
                    <div class="border border-slate-200 p-6 rounded-2xl hover:border-indigo-300 hover:shadow-md transition bg-slate-50 relative overflow-hidden group">
                        <!-- Decorative bg -->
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
                    @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-slate-200 border-dashed">
                        <div class="text-4xl mb-4">🎫</div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Belum ada tiket</h3>
                        <p class="text-slate-500 mb-6">Kamu belum terdaftar di event apa pun saat ini.</p>
                        <a href="{{ route('events.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2.5 rounded-lg transition shadow-lg shadow-indigo-600/20">
                            Mulai Eksplorasi Event
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
