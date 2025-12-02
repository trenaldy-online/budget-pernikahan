<x-app-layout>
    <div class="min-h-screen bg-[#FDFBF7] text-gray-800 font-sans pb-20">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                
                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2 mb-4 shadow-sm" role="alert">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 shadow-sm" role="alert">
                        <strong class="font-bold">Gagal Menyimpan!</strong>
                        <ul class="mt-1 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            
            <div class="flex justify-between items-end mb-8 border-b border-gray-200 pb-6">
                <div>
                    <h2 class="text-3xl font-serif font-bold tracking-tight text-gray-900">Acara Lamaran</h2>
                    <p class="text-gray-500 mt-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y') ?? 'Tanggal Belum Set' }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-400 uppercase tracking-widest font-semibold">Status Anggaran</span>
                    @php
                        $persenPakai = $event->total_budget > 0 ? ($totalPlan / $event->total_budget) * 100 : 0;
                        // Warna Bar: Emas jika aman, Merah jika over
                        $warnaBar = $persenPakai > 100 ? 'bg-red-500' : 'bg-[#D4AF37]';
                    @endphp
                    <div class="flex items-center gap-3 mt-1">
                        <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="{{ $warnaBar }} h-full" style="width: {{ min($persenPakai, 100) }}%"></div>
                        </div>
                        <span class="text-sm font-bold {{ $persenPakai > 100 ? 'text-red-500' : 'text-[#B8860B]' }}">
                            {{ number_format($persenPakai, 0) }}%
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden group hover:border-[#D4AF37] transition duration-300">
                    <div class="absolute right-0 top-0 p-3 opacity-10">
                        <svg class="w-16 h-16 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    
                    <div class="flex justify-between items-start relative z-10">
                        <div>
                            <p class="text-gray-400 text-xs uppercase font-semibold tracking-wider">Pagu Anggaran</p>
                            <h3 class="text-2xl font-bold mt-1 text-gray-800">Rp {{ number_format($event->total_budget / 1000000, 1) }} Jt</h3>
                        </div>
                        
                        <a href="{{ route('events.edit', $event->id) }}" class="text-gray-400 hover:text-[#D4AF37] transition p-1 rounded-md hover:bg-gray-50" title="Ubah Anggaran">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-gray-400 text-xs uppercase font-semibold tracking-wider">Total Rencana</p>
                    <h3 class="text-2xl font-bold mt-1 text-[#C5A059]">Rp {{ number_format($totalPlan / 1000000, 1) }} Jt</h3> <p class="text-xs text-gray-500 mt-1">Realisasi: <span class="text-gray-800 font-medium">Rp {{ number_format($totalReal / 1000000, 1) }} Jt</span></p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-gray-400 text-xs uppercase font-semibold tracking-wider">Sisa Budget</p>
                    <h3 class="text-2xl font-bold mt-1 {{ $sisaBudget < 0 ? 'text-red-500' : 'text-emerald-600' }}">
                        Rp {{ number_format($sisaBudget / 1000000, 1) }} Jt
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $sisaBudget < 0 ? 'Over Budget!' : 'Masih Aman' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-lg sticky top-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2 text-gray-800">
                            <span class="w-1 h-6 bg-[#D4AF37] rounded-full"></span>
                            Input Pengeluaran
                        </h3>
                        
                        <form action="{{ route('expenses.store', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nama Item</label>
                                <input type="text" name="title" required placeholder="Cth: Cincin Kawin" 
                                       class="w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-800 px-3 py-2 text-sm focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                                <div class="flex gap-2">
                                    <select name="category_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-800 px-3 py-2 text-sm focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    
                                    <button type="button" 
                                            onclick="const modal = document.getElementById('categoryModal'); modal.classList.remove('hidden'); modal.classList.add('flex');"
                                            class="bg-gray-100 hover:bg-[#D4AF37] hover:text-white text-gray-600 px-3 rounded-lg transition border border-gray-200" 
                                            title="Tambah Kategori Baru">
                                        +
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Rencana Biaya (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-gray-400 text-sm">Rp</span>
                                    <input type="text" 
                                        name="planned_amount" 
                                        required 
                                        class="rupiah-input w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-800 pl-10 pr-3 py-2 text-sm focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition"
                                        placeholder="0"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Upload Bukti / Struk (Opsional)</label>
                                <input type="file" name="proof_file" class="block w-full text-xs text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-lg file:border-0
                                    file:text-xs file:font-semibold
                                    file:bg-gray-100 file:text-[#B8860B]
                                    hover:file:bg-[#D4AF37] hover:file:text-white transition
                                    cursor-pointer"
                                >
                                @error('proof_file')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#B8860B] text-white font-medium py-2.5 rounded-lg transition shadow-md flex justify-center items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Simpan Data
                            </button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-lg mt-6 sticky top-[450px]">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2 text-gray-800">
                            <span class="w-1 h-6 bg-emerald-500 rounded-full"></span>
                            Checklist Kegiatan
                        </h3>

                        <form action="{{ route('tasks.store', $event->id) }}" method="POST" class="flex gap-2 mb-4">
                            @csrf
                            <input type="text" name="title" required placeholder="Tugas baru..." 
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg text-gray-800 px-3 py-2 text-sm focus:ring-1 focus:ring-emerald-500 transition">
                            <button type="submit" class="bg-gray-100 hover:bg-emerald-500 hover:text-white text-gray-600 p-2 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </form>

                        <div class="space-y-2 max-h-60 overflow-y-auto pr-1 custom-scrollbar">
                            @forelse($tasks as $task)
                            <div class="group flex items-center justify-between p-3 rounded-lg border border-gray-100 bg-gray-50 hover:border-gray-300 transition">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" 
                                           onchange="toggleTask({{ $task->id }})" 
                                           {{ $task->is_completed ? 'checked' : '' }}
                                           class="w-5 h-5 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500 cursor-pointer">
                                    
                                    <span id="task-text-{{ $task->id }}" class="text-sm {{ $task->is_completed ? 'text-gray-400 line-through' : 'text-gray-700' }}">
                                        {{ $task->title }}
                                    </span>
                                </div>
                                
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                            </div>
                            @empty
                            <p class="text-xs text-center text-gray-400 py-4">Belum ada tugas.</p>
                            @endforelse
                        </div>
                    </div>

                    <script>
                        function toggleTask(id) {
                            fetch(`/tasks/${id}/toggle`, {
                                method: 'PATCH',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                const textElement = document.getElementById(`task-text-${id}`);
                                if (data.is_completed) {
                                    textElement.classList.add('line-through', 'text-gray-400');
                                    textElement.classList.remove('text-gray-700');
                                } else {
                                    textElement.classList.remove('line-through', 'text-gray-400');
                                    textElement.classList.add('text-gray-700');
                                }
                            });
                        }
                    </script>

                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl border border-gray-100 shadow-lg overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                            <h3 class="text-lg font-bold text-gray-800">Rincian Belanja</h3>
                            <span class="bg-[#D4AF37] text-xs text-white px-2 py-1 rounded font-medium">{{ $event->expenses->count() }} Item</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="bg-gray-100 text-xs uppercase font-semibold text-gray-500">
                                    <tr>
                                        <th class="px-6 py-4">Item & Kategori</th>
                                        <th class="px-6 py-4">Plan</th>
                                        <th class="px-6 py-4">Actual</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($event->expenses as $expense)
                                    <tr class="hover:bg-gray-50 transition group">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900 flex items-center gap-2">
                                                {{ $expense->title }}

                                                @if($expense->proof_file)
                                                    <a href="{{ asset('storage/' . $expense->proof_file) }}" target="_blank" class="text-[#D4AF37] hover:text-[#B8860B]" title="Lihat Bukti">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-400">{{ $expense->category->name ?? 'Uncategorized' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-[#C5A059] font-medium">
                                            Rp {{ number_format($expense->planned_amount) }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-800">
                                            Rp {{ number_format($expense->actual_amount) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusColor = match($expense->payment_status) {
                                                    'lunas' => 'bg-green-100 text-green-700 border-green-200',
                                                    'dp' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                                    'batal' => 'bg-red-100 text-red-700 border-red-200',
                                                    default => 'bg-gray-100 text-gray-500 border-gray-200',
                                                };
                                            @endphp
                                            <span class="px-2 py-1 rounded text-xs border {{ $statusColor }} font-medium">
                                                {{ ucfirst($expense->payment_status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <a href="{{ route('expenses.edit', $expense->id) }}" class="text-[#D4AF37] hover:text-[#B8860B] transition text-xs font-bold">Edit</a>
                                            
                                            <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" enctype="multipart/form-data" class="inline-block" onsubmit="return confirm('Hapus item ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 hover:text-red-600 transition text-xs opacity-0 group-hover:opacity-100">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                            Belum ada pengeluaran. Yuk mulai input!
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <div id="categoryModal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black bg-opacity-40 backdrop-blur-sm">
        <div class="bg-white rounded-xl border border-gray-200 shadow-2xl w-full max-w-md p-6 transform transition-all scale-100">
            
            <h3 class="text-lg font-bold text-gray-800 mb-4">Buat Kategori Baru</h3>
            
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-xs font-medium text-gray-500 mb-2">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Keamanan / Pawang Hujan" 
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg text-gray-900 px-4 py-3 focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition">
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="const modal = document.getElementById('categoryModal'); modal.classList.add('hidden'); modal.classList.remove('flex');" 
                            class="text-gray-500 hover:text-gray-700 px-4 py-2 transition text-sm">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#D4AF37] hover:bg-[#B8860B] text-white font-bold py-2 px-4 rounded-lg shadow-md transition text-sm">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
    const inputs = document.querySelectorAll('.rupiah-input');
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
    inputs.forEach(input => {
        input.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value);
        });
    });
</script>