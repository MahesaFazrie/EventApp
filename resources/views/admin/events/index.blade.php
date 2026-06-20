<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Manajemen Event</h2>
                        <p class="text-slate-500 text-sm mt-1">Kelola semua event yang ada di platform.</p>
                    </div>
                    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition font-medium shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Event
                    </a>
                </div>

                @if(session('success'))
                    <div class="m-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/50 text-slate-600 text-sm uppercase tracking-wider">
                                <th class="p-4 md:p-6 font-semibold">Judul Event</th>
                                <th class="p-4 md:p-6 font-semibold">Tanggal & Waktu</th>
                                <th class="p-4 md:p-6 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($events as $event)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 md:p-6 text-slate-900 font-medium">{{ $event->title }}</td>
                                <td class="p-4 md:p-6 text-slate-500">{{ $event->date->format('d M Y • H:i') }} WIB</td>
                                <td class="p-4 md:p-6 flex justify-end gap-2">
                                    <a href="{{ route('admin.events.edit', $event->id) }}" class="text-indigo-600 bg-indigo-50 px-4 py-1.5 rounded-lg font-medium hover:bg-indigo-100 transition border border-indigo-100">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini? Semua data pendaftaran terkait akan ikut terhapus.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 bg-rose-50 px-4 py-1.5 rounded-lg font-medium hover:bg-rose-100 transition border border-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-12 text-center text-slate-500">
                                    Belum ada event yang dibuat.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
