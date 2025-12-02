<x-app-layout>
    <div class="min-h-screen bg-[#FDFBF7] text-gray-800 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-serif font-bold tracking-tight text-gray-900">Analytical Board</h2>
                    <p class="text-gray-500 text-sm mt-1">Ringkasan cepat performa keuangan seluruh acara</p>
                </div>
                <button class="bg-white border border-gray-200 hover:border-[#D4AF37] text-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm">
                    Filter Data
                </button>
            </div>

            <h3 class="text-lg font-bold text-gray-700 mb-4 px-1">Total Gabungan (Semua Acara)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div><p class="text-gray-400 text-xs uppercase tracking-wider font-semibold">Total Pagu</p><h3 class="text-xl font-bold mt-1 text-gray-800">Rp {{ number_format($totalBudget / 1000000, 1) }} Jt</h3></div>
                        <span class="bg-green-50 text-green-700 text-xs px-2 py-1 rounded border border-green-100">Fixed</span>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div><p class="text-gray-400 text-xs uppercase tracking-wider font-semibold">Total Rencana</p><h3 class="text-xl font-bold mt-1 text-[#C5A059]">Rp {{ number_format($totalPlan / 1000000, 1) }} Jt</h3></div>
                        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded border border-blue-100">Planned</span>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div><p class="text-gray-400 text-xs uppercase tracking-wider font-semibold">Total Realisasi</p><h3 class="text-xl font-bold mt-1 text-gray-800">Rp {{ number_format($totalActual / 1000000, 1) }} Jt</h3></div>
                        <span class="bg-yellow-50 text-yellow-700 text-xs px-2 py-1 rounded border border-yellow-100">Actual</span>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div><p class="text-gray-400 text-xs uppercase tracking-wider font-semibold">Sisa Gabungan</p><h3 class="text-xl font-bold mt-1 {{ $sisaBudget < 0 ? 'text-red-600' : 'text-emerald-600' }}">Rp {{ number_format($sisaBudget / 1000000, 1) }} Jt</h3></div>
                        <span class="bg-gray-50 text-gray-600 text-xs px-2 py-1 rounded border border-gray-200">Net</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden hover:border-[#D4AF37] transition duration-300">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <span class="w-1 h-5 bg-[#D4AF37] rounded-full"></span>
                            <h3 class="text-lg font-bold text-gray-800">Lamaran</h3>
                        </div>
                        <a href="{{ route('events.lamaran') }}" class="text-xs text-[#D4AF37] hover:underline font-semibold">Lihat Detail →</a>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Progress Anggaran</span>
                            <span class="{{ $lamaranStats['persen'] > 100 ? 'text-red-500 font-bold' : '' }}">{{ number_format($lamaranStats['persen'], 1) }}% Terpakai</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2 mb-6">
                            <div class="{{ $lamaranStats['persen'] > 100 ? 'bg-red-500' : 'bg-[#D4AF37]' }} h-2 rounded-full" style="width: {{ min($lamaranStats['persen'], 100) }}%"></div>
                        </div>

                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Budget</p>
                                <p class="font-bold text-gray-800">Rp {{ number_format($lamaranStats['budget'] / 1000000, 1) }} Jt</p>
                            </div>
                            <div class="border-l border-gray-100">
                                <p class="text-xs text-gray-400 uppercase">Plan</p>
                                <p class="font-bold text-[#C5A059]">Rp {{ number_format($lamaranStats['plan'] / 1000000, 1) }} Jt</p>
                            </div>
                            <div class="border-l border-gray-100">
                                <p class="text-xs text-gray-400 uppercase">Sisa</p>
                                <p class="font-bold {{ $lamaranStats['sisa'] < 0 ? 'text-red-500' : 'text-emerald-600' }}">Rp {{ number_format($lamaranStats['sisa'] / 1000000, 1) }} Jt</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden hover:border-[#D4AF37] transition duration-300">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <span class="w-1 h-5 bg-purple-500 rounded-full"></span> <h3 class="text-lg font-bold text-gray-800">Pernikahan</h3>
                        </div>
                        <a href="{{ route('events.pernikahan') }}" class="text-xs text-purple-600 hover:underline font-semibold">Lihat Detail →</a>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Progress Anggaran</span>
                            <span class="{{ $nikahStats['persen'] > 100 ? 'text-red-500 font-bold' : '' }}">{{ number_format($nikahStats['persen'], 1) }}% Terpakai</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2 mb-6">
                            <div class="{{ $nikahStats['persen'] > 100 ? 'bg-red-500' : 'bg-purple-500' }} h-2 rounded-full" style="width: {{ min($nikahStats['persen'], 100) }}%"></div>
                        </div>

                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Budget</p>
                                <p class="font-bold text-gray-800">Rp {{ number_format($nikahStats['budget'] / 1000000, 1) }} Jt</p>
                            </div>
                            <div class="border-l border-gray-100">
                                <p class="text-xs text-gray-400 uppercase">Plan</p>
                                <p class="font-bold text-purple-500">Rp {{ number_format($nikahStats['plan'] / 1000000, 1) }} Jt</p>
                            </div>
                            <div class="border-l border-gray-100">
                                <p class="text-xs text-gray-400 uppercase">Sisa</p>
                                <p class="font-bold {{ $nikahStats['sisa'] < 0 ? 'text-red-500' : 'text-emerald-600' }}">Rp {{ number_format($nikahStats['sisa'] / 1000000, 1) }} Jt</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center mb-6"><h3 class="text-lg font-semibold text-gray-800">Arus Pengeluaran (Global)</h3></div>
                    <div class="relative h-72 w-full"><canvas id="mainChart"></canvas></div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">Komposisi Kategori</h3>
                    <div class="flex items-center">
                        <div class="relative h-48 w-48 mx-auto">
                            <canvas id="categoryChart"></canvas>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="text-center"><span class="text-xs text-gray-400 block">Total</span><span class="text-xl font-bold text-gray-800">100%</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 space-y-3">
                        @foreach($chartLabels as $index => $label)
                            @if($index < 4)
                            <div class="flex justify-between text-sm border-b border-gray-50 pb-1">
                                <span class="text-gray-500">{{ $label }}</span>
                                <span class="text-gray-800 font-medium">Rp {{ number_format($chartValues[$index]) }}</span>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // --- CONFIG CHART GARIS (ARUS PENGELUARAN) ---
        const ctxMain = document.getElementById('mainChart').getContext('2d');
        
        let gradient = ctxMain.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(212, 175, 55, 0.4)'); 
        gradient.addColorStop(1, 'rgba(255, 255, 255, 0.0)');

        new Chart(ctxMain, {
            type: 'line',
            data: {
                // Label ini sekarang akan berisi ["W48 2025", "W49 2025", dst...]
                labels: {!! json_encode($lineChartLabels) !!}, 
                datasets: [{
                    label: 'Realisasi Mingguan (Weekly)', // Ganti label biar sesuai
                    data: {!! json_encode($lineChartValues) !!}, 
                    borderColor: '#D4AF37', 
                    backgroundColor: gradient,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#D4AF37'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#9CA3AF' } },
                    y: { 
                        grid: { color: '#F3F4F6' }, 
                        ticks: { color: '#9CA3AF' },
                        beginAtZero: true 
                    }
                }
            }
        });

        // --- CONFIG CHART DONUT (KATEGORI) ---
        const ctxCat = document.getElementById('categoryChart');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    data: {!! json_encode($chartValues) !!},
                    backgroundColor: ['#D4AF37', '#9CA3AF', '#E5E7EB', '#FCD34D', '#1F2937'], 
                    borderWidth: 0, hoverOffset: 4
                }]
            },
            options: { responsive: true, cutout: '75%', plugins: { legend: { display: false } } }
        });
    </script>
</x-app-layout>