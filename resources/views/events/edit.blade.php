<x-app-layout>
    <div class="min-h-screen bg-[#0B0B0F] text-white font-sans py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ url()->previous() }}" class="flex items-center text-gray-400 hover:text-white transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>

            <div class="bg-[#18181C] rounded-xl border border-[#2D2D3A] overflow-hidden shadow-2xl">
                <div class="bg-[#1F1F23] px-8 py-6 border-b border-[#2D2D3A]">
                    <h2 class="text-xl font-bold text-white">Pengaturan Acara: {{ ucfirst($event->type) }}</h2>
                    <p class="text-sm text-gray-400 mt-1">Ubah pagu anggaran, tanggal, dan lokasi acara.</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('events.update', $event->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Pagu Anggaran (Total Budget)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-500">Rp</span>
                                
                                <input type="text" 
                                    name="total_budget" 
                                    id="budgetInput"
                                    value="{{ old('total_budget', number_format($event->total_budget, 0, ',', '.')) }}" 
                                    required 
                                    class="w-full bg-[#0B0B0F] border border-[#2D2D3A] rounded-lg text-green-400 font-bold pl-10 pr-4 py-3 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition text-lg"
                                    placeholder="0"
                                >
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Batas maksimal pengeluaran yang Anda rencanakan.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Tanggal Acara</label>
                            <input type="date" name="date" value="{{ old('date', $event->date) }}" required 
                                   class="w-full bg-[#0B0B0F] border border-[#2D2D3A] rounded-lg text-white px-4 py-3 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Lokasi / Venue</label>
                            <input type="text" name="location" value="{{ old('location', $event->location) }}" placeholder="Contoh: Rumah Pihak Wanita / Gedung Serbaguna"
                                   class="w-full bg-[#0B0B0F] border border-[#2D2D3A] rounded-lg text-white px-4 py-3 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Catatan Event</label>
                            <textarea name="notes" rows="3" class="w-full bg-[#0B0B0F] border border-[#2D2D3A] rounded-lg text-white px-4 py-3 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition">{{ old('notes', $event->notes) }}</textarea>
                        </div>

                        <div class="pt-6 border-t border-[#2D2D3A] flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg shadow-indigo-500/30 transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    const budgetInput = document.getElementById('budgetInput');

    // Fungsi untuk memformat angka dengan titik (Ribuan)
    function formatRupiah(angka) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split   = number_string.split(','),
            sisa    = split[0].length % 3,
            rupiah  = split[0].substr(0, sisa),
            ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        return rupiah;
    }

    // Jalankan fungsi saat user mengetik
    budgetInput.addEventListener('keyup', function(e) {
        budgetInput.value = formatRupiah(this.value);
    });
</script>