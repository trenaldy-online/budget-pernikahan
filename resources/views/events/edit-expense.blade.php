<x-app-layout>
    <div class="min-h-screen bg-[#FDFBF7] text-gray-800 font-sans py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ url()->previous() }}" class="flex items-center text-gray-500 hover:text-[#D4AF37] transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-xl">
                <div class="bg-gray-50 px-8 py-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900">Edit Pengeluaran</h2>
                    <p class="text-sm text-gray-500 mt-1">Perbarui detail anggaran atau realisasi pengeluaran.</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('expenses.update', $expense->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Nama Item</label>
                            <input type="text" name="title" value="{{ old('title', $expense->title) }}" required 
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-900 px-4 py-3 focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Kategori</label>
                            <select name="category_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-900 px-4 py-3 focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $expense->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-2">Rencana Biaya (Plan)</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3 text-gray-500">Rp</span>
                                    <input type="text" name="planned_amount" value="{{ old('planned_amount', number_format($expense->planned_amount, 0, ',', '.')) }}" required 
                                           class="rupiah-input w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-900 pl-10 pr-4 py-3 focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-2">Realisasi (Actual)</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3 text-gray-500">Rp</span>
                                    <input type="text" name="actual_amount" value="{{ old('actual_amount', number_format($expense->actual_amount, 0, ',', '.')) }}" required 
                                           class="rupiah-input w-full bg-gray-50 border border-gray-200 rounded-lg text-[#B8860B] font-bold pl-10 pr-4 py-3 focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-2">Status Pembayaran</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_status" value="rencana" class="peer sr-only" {{ $expense->payment_status == 'rencana' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center text-gray-500 hover:bg-gray-100 peer-checked:border-gray-400 peer-checked:bg-gray-200 peer-checked:text-gray-800 transition">Rencana</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_status" value="dp" class="peer sr-only" {{ $expense->payment_status == 'dp' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center text-gray-500 hover:bg-gray-100 peer-checked:border-yellow-400 peer-checked:bg-yellow-50 peer-checked:text-yellow-700 transition">DP</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_status" value="lunas" class="peer sr-only" {{ $expense->payment_status == 'lunas' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center text-gray-500 hover:bg-gray-100 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 transition">Lunas</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_status" value="batal" class="peer sr-only" {{ $expense->payment_status == 'batal' ? 'checked' : '' }}>
                                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center text-gray-500 hover:bg-gray-100 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 transition">Batal</div>
                                </label>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <label class="block text-sm font-medium text-gray-600 mb-2">Bukti Pembayaran</label>
                            @if($expense->proof_file)
                                <div class="mb-3 flex items-center gap-3">
                                    <span class="text-xs text-green-600">✓ Ada bukti tersimpan</span>
                                    <a href="{{ asset('storage/' . $expense->proof_file) }}" target="_blank" class="text-xs text-[#D4AF37] hover:underline">Lihat File</a>
                                </div>
                            @endif
                            <input type="file" name="proof_file" class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold
                                file:bg-gray-100 file:text-[#B8860B] hover:file:bg-[#D4AF37] hover:file:text-white transition cursor-pointer">
                            <p class="text-xs text-gray-400 mt-1">Upload file baru untuk mengganti yang lama.</p>
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200 mt-6">
                            <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-gray-700 transition text-sm">Batal</a>
                            <button type="submit" class="bg-[#D4AF37] hover:bg-[#B8860B] text-white font-bold py-3 px-6 rounded-lg shadow-md transition">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    const inputs = document.querySelectorAll('.rupiah-input');
    function formatRupiah(angka) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(), split = number_string.split(','), sisa = split[0].length % 3, rupiah = split[0].substr(0, sisa), ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) { separator = sisa ? '.' : ''; rupiah += separator + ribuan.join('.'); }
        return rupiah;
    }
    inputs.forEach(input => { input.addEventListener('keyup', function(e) { this.value = formatRupiah(this.value); }); });
</script>