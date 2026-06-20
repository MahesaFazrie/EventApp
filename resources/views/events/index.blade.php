<x-app-layout>
    <!-- Header Section -->
    <div class="bg-[#0f172a] pt-12 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-white mb-2 flex items-center gap-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Semua Event
            </h2>
            <p class="text-slate-300 ml-11">Temukan dan daftarkan dirimu ke event yang kamu minati</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col md:flex-row gap-4 items-center">
            <!-- Search -->
            <div class="relative w-full md:w-80">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="searchInput" class="w-full pl-10 pr-4 py-2 bg-white border border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-full text-sm text-slate-700 placeholder-slate-400 outline-none transition" placeholder="Cari event...">
            </div>
            
            <!-- Filters -->
            <div class="flex flex-wrap gap-2 w-full md:w-auto" id="filterContainer">
                <button data-filter="Semua" class="filter-btn bg-indigo-600 text-white px-5 py-1.5 rounded-full text-sm font-medium transition">Semua</button>
                <button data-filter="Teknologi" class="filter-btn border border-slate-200 text-slate-500 hover:bg-slate-50 px-5 py-1.5 rounded-full text-sm font-medium transition">Teknologi</button>
                <button data-filter="Desain" class="filter-btn border border-slate-200 text-slate-500 hover:bg-slate-50 px-5 py-1.5 rounded-full text-sm font-medium transition">Desain</button>
                <button data-filter="Bisnis" class="filter-btn border border-slate-200 text-slate-500 hover:bg-slate-50 px-5 py-1.5 rounded-full text-sm font-medium transition">Bisnis</button>
                <button data-filter="Pendidikan" class="filter-btn border border-slate-200 text-slate-500 hover:bg-slate-50 px-5 py-1.5 rounded-full text-sm font-medium transition">Pendidikan</button>
                <button data-filter="Online" class="filter-btn border border-slate-200 text-slate-500 hover:bg-slate-50 px-5 py-1.5 rounded-full text-sm font-medium transition">Online</button>
            </div>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="eventsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($events as $index => $event)
                    @php
                        // Variasi warna untuk card dummy
                        $colors = [
                            ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'badge' => 'Teknologi', 'icon' => '🚀'],
                            ['bg' => 'bg-pink-50', 'text' => 'text-pink-600', 'badge' => 'Desain', 'icon' => '🎨'],
                            ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'badge' => 'Bisnis', 'icon' => '💼'],
                            ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'badge' => 'Pendidikan', 'icon' => '📚'],
                            ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'badge' => 'Online', 'icon' => '🌐'],
                        ];
                        $theme = $colors[$index % count($colors)];
                        
                        // Hitung sisa hari
                        $daysLeft = now()->diffInDays($event->date, false);
                        if ($daysLeft > 0) {
                            $daysText = $daysLeft . ' hari lagi';
                            $daysIcon = '⏳';
                        } else {
                            $daysText = 'Sudah lewat';
                            $daysIcon = '⌛';
                        }
                        
                        // Cek Kuota
                        $capacityText = $event->capacity > 0 ? $event->capacity : '∞';
                    @endphp
                    
                    <div class="event-card border border-slate-100 rounded-2xl overflow-hidden hover:shadow-xl hover:shadow-slate-200/50 transition duration-300 bg-white flex flex-col h-full" data-title="{{ strtolower($event->title) }}" data-category="{{ $theme['badge'] }}">
                        <div class="{{ $theme['bg'] }} h-40 flex items-center justify-center text-6xl">
                            {{ $theme['icon'] }}
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <span class="{{ $theme['text'] }} {{ $theme['bg'] }} px-3 py-1 rounded-full text-xs font-semibold self-start mb-4">
                                {{ $theme['badge'] }}
                            </span>
                            <h3 class="text-lg font-bold text-slate-900 mb-4 leading-snug">{{ $event->title }}</h3>
                            
                            <div class="space-y-2.5 mt-auto mb-6">
                                <div class="flex items-center gap-2.5 text-slate-500 text-sm">
                                    <svg class="w-4 h-4 text-pink-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                    <span class="truncate">{{ $event->location ?? 'Lokasi belum ditentukan' }}</span>
                                </div>
                                <div class="flex items-center gap-2.5 text-slate-500 text-sm">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span>{{ $event->date->format('d M Y • H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center gap-2.5 text-slate-500 text-sm">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <span>{{ $event->registrations()->count() }} / {{ $capacityText }} peserta</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                                <div class="flex items-center gap-1.5 text-amber-700 bg-amber-50 px-3 py-1.5 rounded-md text-xs font-semibold">
                                    <span>{{ $daysIcon }}</span> {{ $daysText }}
                                </div>
                                <a href="{{ route('events.show', $event->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-lg text-sm transition shadow-sm">
                                    Daftar
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-slate-200 border-dashed">
                        <div class="text-5xl mb-4">📭</div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Belum ada event</h3>
                        <p class="text-slate-500">Saat ini belum ada event yang tersedia untuk didaftar.</p>
                    </div>
                @endforelse
            </div>
            
            <!-- Empty State (Hidden by default) -->
            <div id="emptyState" class="hidden text-center py-24">
                <div class="text-xl text-slate-500 flex items-center justify-center gap-2">
                    <span>🤔</span> Tidak ada event yang cocok dengan pencarianmu.
                </div>
            </div>
        </div>
    </div>

    <!-- Script for Dynamic Search & Filter -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.event-card');
            const emptyState = document.getElementById('emptyState');
            const eventsGrid = document.getElementById('eventsGrid');
            
            let currentFilter = 'Semua';
            
            // Handle Filter Click
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Update active button styling
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-indigo-600', 'text-white', 'shadow-sm', 'shadow-indigo-200');
                        b.classList.add('border', 'border-slate-200', 'text-slate-500', 'hover:bg-slate-50');
                    });
                    
                    btn.classList.remove('border', 'border-slate-200', 'text-slate-500', 'hover:bg-slate-50');
                    btn.classList.add('bg-indigo-600', 'text-white', 'shadow-sm', 'shadow-indigo-200');
                    
                    currentFilter = btn.getAttribute('data-filter');
                    filterEvents();
                });
            });
            
            // Handle Search Input
            searchInput.addEventListener('input', filterEvents);
            
            function filterEvents() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;
                
                cards.forEach(card => {
                    const title = card.getAttribute('data-title');
                    const category = card.getAttribute('data-category');
                    
                    const matchesSearch = title.includes(searchTerm);
                    const matchesCategory = currentFilter === 'Semua' || category === currentFilter;
                    
                    if (matchesSearch && matchesCategory) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                if (visibleCount === 0 && cards.length > 0) {
                    emptyState.classList.remove('hidden');
                    eventsGrid.classList.add('hidden');
                } else {
                    emptyState.classList.add('hidden');
                    eventsGrid.classList.remove('hidden');
                }
            }
        });
    </script>
</x-app-layout>
