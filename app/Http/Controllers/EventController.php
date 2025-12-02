<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense;

class EventController extends Controller
{
    public function lamaran()
{
    $userId = Auth::id();

    $event = Event::where('user_id', $userId)
                  ->where('type', 'lamaran')
                  ->with('expenses.category')
                  ->first();

    // BARU: Ambil semua kategori milik user ini
    $categories = \App\Models\ExpenseCategory::where('user_id', $userId)->get();

    // Hitung ringkasan
    $totalPlan = $event ? $event->expenses->sum('planned_amount') : 0;
    $totalReal = $event ? $event->expenses->sum('actual_amount') : 0;
    $sisaBudget = ($event ? $event->total_budget : 0) - $totalPlan;

    // Load tasks terbaru di atas
    $tasks = $event ? $event->tasks()->latest()->get() : collect([]);

    // BARU: Tambahkan 'categories' ke dalam compact
    return view('events.lamaran', compact('event', 'totalPlan', 'totalReal', 'sisaBudget', 'categories', 'tasks'));
}
// Fungsi untuk menyimpan pengeluaran
public function storeExpense(\Illuminate\Http\Request $request, Event $event)
    {
        $request->merge([
            'planned_amount' => str_replace('.', '', $request->planned_amount)
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:expense_categories,id',
            'planned_amount' => 'required|numeric|min:0',
            // Validasi File: Maksimal 2MB, harus Gambar atau PDF
            'proof_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240', 
        ]);

        // LOGIKA UPLOAD FILE BARU
        $filePath = null;
        if ($request->hasFile('proof_file')) {
            // Simpan ke folder 'public/receipts'
            $filePath = $request->file('proof_file')->store('receipts', 'public');
        }

        $event->expenses()->create([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'planned_amount' => $validated['planned_amount'],
            'actual_amount' => 0,
            'payment_status' => 'rencana',
            'proof_file' => $filePath, // Simpan alamat file
        ]);

        return back()->with('success', 'Pengeluaran berhasil ditambahkan!');
    }
// 1. Tampilkan Halaman Edit
    public function editExpense(Expense $expense)
    {
        // Pastikan yang diedit adalah milik user yang login (Keamanan)
        if ($expense->event->user_id !== Auth::id()) {
            abort(403);
        }

        // Ambil kategori untuk dropdown
        $categories = \App\Models\ExpenseCategory::where('user_id', Auth::id())->get();

        return view('events.edit-expense', compact('expense', 'categories'));
    }

    // 2. Proses Update Data
public function updateExpense(\Illuminate\Http\Request $request, Expense $expense)
    {
        $request->merge([
            'planned_amount' => str_replace('.', '', $request->planned_amount),
            'actual_amount' => str_replace('.', '', $request->actual_amount), // Bersihkan realisasi juga
        ]);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:expense_categories,id',
            'planned_amount' => 'required|numeric|min:0',
            'actual_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:rencana,dp,lunas,batal',
            'proof_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        // Ambil data lama dulu
        $dataToUpdate = $validated;
        
        // Cek jika ada file baru diupload
        if ($request->hasFile('proof_file')) {
            // Hapus file lama jika ada (agar server tidak penuh)
            if ($expense->proof_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($expense->proof_file)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($expense->proof_file);
            }
            
            // Upload file baru
            $dataToUpdate['proof_file'] = $request->file('proof_file')->store('receipts', 'public');
        } else {
            // Jika tidak upload baru, jangan ubah kolom proof_file (hapus dari array update)
            unset($dataToUpdate['proof_file']);
        }

        $expense->update($dataToUpdate);

        $redirectRoute = $expense->event->type == 'lamaran' ? 'events.lamaran' : 'events.pernikahan';
        return redirect()->route($redirectRoute)->with('success', 'Data berhasil diperbarui!');
    }

    // 3. Proses Hapus Data
    public function destroyExpense(Expense $expense)
    {
        if ($expense->event->user_id !== Auth::id()) {
            abort(403);
        }

        $expense->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus!');
    }

    public function pernikahan()
    {
        $userId = Auth::id();

        // Bedanya cuma di sini: where('type', 'pernikahan')
        $event = Event::where('user_id', $userId)
                      ->where('type', 'pernikahan')
                      ->with('expenses.category')
                      ->first();

        // Ambil kategori
        $categories = \App\Models\ExpenseCategory::where('user_id', $userId)->get();

        // Hitung-hitungan (Sama persis)
        $totalPlan = $event ? $event->expenses->sum('planned_amount') : 0;
        $totalReal = $event ? $event->expenses->sum('actual_amount') : 0;
        $sisaBudget = ($event ? $event->total_budget : 0) - $totalPlan;

        // Load tasks terbaru di atas
        $tasks = $event ? $event->tasks()->latest()->get() : collect([]);

        // Kita arahkan ke view 'events.pernikahan'
        return view('events.pernikahan', compact('event', 'totalPlan', 'totalReal', 'sisaBudget', 'categories', 'tasks'));
    }

    public function summary()
    {
        $userId = Auth::id();

        // 1. Ambil Semua Event
        $events = Event::where('user_id', $userId)->with('expenses.category')->get();

        // 2. Hitung GLOBAL
        $totalBudget = $events->sum('total_budget');
        $totalPlan = $events->flatMap->expenses->sum('planned_amount');
        $totalActual = $events->flatMap->expenses->sum('actual_amount');
        $sisaBudget = $totalBudget - $totalPlan;

        // 3. Hitung SPESIFIK: LAMARAN
        $lamaran = $events->where('type', 'lamaran')->first();
        $lamaranStats = [
            'budget' => $lamaran ? $lamaran->total_budget : 0,
            'plan' => $lamaran ? $lamaran->expenses->sum('planned_amount') : 0,
            'actual' => $lamaran ? $lamaran->expenses->sum('actual_amount') : 0,
        ];
        $lamaranStats['sisa'] = $lamaranStats['budget'] - $lamaranStats['plan'];
        $lamaranStats['persen'] = $lamaranStats['budget'] > 0 ? ($lamaranStats['plan'] / $lamaranStats['budget']) * 100 : 0;

        // 4. Hitung SPESIFIK: PERNIKAHAN
        $nikah = $events->where('type', 'pernikahan')->first();
        $nikahStats = [
            'budget' => $nikah ? $nikah->total_budget : 0,
            'plan' => $nikah ? $nikah->expenses->sum('planned_amount') : 0,
            'actual' => $nikah ? $nikah->expenses->sum('actual_amount') : 0,
        ];
        $nikahStats['sisa'] = $nikahStats['budget'] - $nikahStats['plan'];
        $nikahStats['persen'] = $nikahStats['budget'] > 0 ? ($nikahStats['plan'] / $nikahStats['budget']) * 100 : 0;

        // 5. Data Donut Chart (Kategori)
        $expensesByCategory = \App\Models\Expense::whereHas('event', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->with('category')
        ->get()
        ->groupBy('category.name')
        ->map(function ($group) {
            return $group->sum('planned_amount');
        });

        $chartLabels = $expensesByCategory->keys();
        $chartValues = $expensesByCategory->values();

        // --- 6. LOGIKA CHART GARIS (History Per MINGGU berdasarkan WAKTU UPDATE) ---
        // Kita ambil data pengeluaran (Actual)
        $weeklyExpenses = \App\Models\Expense::whereHas('event', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->where('actual_amount', '>', 0) // Hanya yang sudah ada realisasinya (sudah dibayar/diupdate)
            
            // UBAH DI SINI: Gunakan 'updated_at' agar grafik bergerak saat data diedit
            ->selectRaw("DATE_FORMAT(updated_at, 'W%u %Y') as week_label, SUM(actual_amount) as total") 
            ->groupBy('week_label')
            
            // Urutkan berdasarkan waktu update terlama ke terbaru
            ->orderByRaw('MIN(updated_at) ASC') 
            ->get();

        // Siapkan array untuk ChartJS
        if ($weeklyExpenses->isEmpty()) {
            // Data Dummy Kosong (biar grafik tidak error jika belum ada data realisasi)
            $lineChartLabels = ['W1', 'W2', 'W3', 'W4'];
            $lineChartValues = [0, 0, 0, 0];
        } else {
            $lineChartLabels = $weeklyExpenses->pluck('week_label'); // Hasil: ["W48 2025", "W49 2025"]
            $lineChartValues = $weeklyExpenses->pluck('total');
        }
        // -----------------------------------------------------

        return view('summary', compact(
            'totalBudget', 'totalPlan', 'totalActual', 'sisaBudget', 
            'chartLabels', 'chartValues',
            'lamaran', 'lamaranStats',
            'nikah', 'nikahStats',
            'lineChartLabels', 'lineChartValues'
        ));
    }

    // 1. Tampilkan Form Edit Event
    public function edit(Event $event)
    {
        // Pastikan user hanya mengedit event miliknya sendiri
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        return view('events.edit', compact('event'));
    }

    // 2. Simpan Perubahan
    public function update(\Illuminate\Http\Request $request, Event $event)
    {
        // Kita buang semua titik (.) dari input sebelum divalidasi
        // Jadi "10.000.000" akan menjadi "10000000" (murni angka)
        $request->merge([
            'total_budget' => str_replace('.', '', $request->total_budget)
        ]);

        // Validasi input
        $validated = $request->validate([
            'total_budget' => 'required|numeric|min:0',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Update database
        $event->update($validated);

        // Redirect kembali ke halaman yang sesuai (Lamaran/Pernikahan)
        $routeTarget = $event->type == 'lamaran' ? 'events.lamaran' : 'events.pernikahan';

        return redirect()->route($routeTarget)->with('success', 'Pengaturan acara berhasil diperbarui!');
    }
    
    public function storeCategory(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:expense_categories,name,NULL,id,user_id,' . Auth::id(),
        ]);

        \App\Models\ExpenseCategory::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => 'Dibuat manual via web',
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }
}