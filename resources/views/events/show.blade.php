<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="bg-[#0f172a] p-8 md:p-12 text-center text-white relative">
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-4">{{ $event->title }}</h2>
                    <div class="flex flex-wrap justify-center gap-4 text-slate-300 font-medium">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $event->date->format('d F Y • H:i') }} WIB
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                            {{ $event->location ?? 'Lokasi belum ditentukan' }}
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            @if($event->capacity > 0)
                                Kuota: {{ $event->registrations()->count() }} / {{ $event->capacity }} Peserta
                            @else
                                Kuota Tidak Terbatas
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="p-8 md:p-12">
                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-8 flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="prose max-w-none mb-10">
                        <h3 class="text-xl font-bold text-slate-900 mb-4">Deskripsi Event</h3>
                        <div class="text-slate-600 leading-relaxed whitespace-pre-wrap">{{ $event->description }}</div>
                    </div>
                    
                    <form action="{{ route('events.register', $event->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-4 rounded-xl text-lg font-semibold hover:bg-indigo-500 w-full text-center shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5">
                            Daftar Event Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
