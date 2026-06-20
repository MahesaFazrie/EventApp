<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Edit Event</h2>
                    <p class="text-slate-500 text-sm mt-1">Perbarui informasi event di bawah ini.</p>
                </div>
                
                <form action="{{ route('admin.events.update', $event->id) }}" method="POST" class="flex flex-col gap-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2">Judul Event</label>
                        <input type="text" name="title" class="w-full border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" value="{{ old('title', $event->title) }}" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2">Waktu Pelaksanaan</label>
                        <input type="datetime-local" name="date" class="w-full border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2">Kuota Peserta <span class="text-xs font-normal text-slate-400 ml-1">(Isi 0 jika tidak terbatas)</span></label>
                        <input type="number" name="capacity" class="w-full border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" value="{{ old('capacity', $event->capacity) }}" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-2">Deskripsi Detail</label>
                        <textarea name="description" class="w-full border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm h-40 resize-none" required>{{ old('description', $event->description) }}</textarea>
                    </div>
                    
                    <div class="mt-4 pt-6 border-t border-slate-100 flex items-center justify-end gap-4">
                        <a href="{{ route('admin.events.index') }}" class="text-slate-500 font-medium hover:text-slate-800 transition px-4 py-2">
                            Batal
                        </a>
                        <button type="submit" class="bg-indigo-600 text-white font-medium px-8 py-2.5 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
