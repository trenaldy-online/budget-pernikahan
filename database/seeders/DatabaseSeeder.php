<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin User Login
        $user = User::factory()->create([
            'name' => 'Pengantin Baru',
            'email' => 'admin@nikah.com',
            'password' => bcrypt('password'), // password login
        ]);

        // 2. Bikin Kategori
        $catDekor = ExpenseCategory::create(['user_id' => $user->id, 'name' => 'Dekorasi']);
        $catMakan = ExpenseCategory::create(['user_id' => $user->id, 'name' => 'Katering']);

        // 3. Bikin Event Lamaran
        $lamaran = Event::create([
            'user_id' => $user->id,
            'name' => 'Lamaran Kita',
            'type' => 'lamaran',
            'date' => now()->addMonth(),
            'total_budget' => 15000000,
        ]);

        // 4. Bikin Pengeluaran Dummy
        Expense::create([
            'event_id' => $lamaran->id,
            'category_id' => $catMakan->id,
            'title' => 'DP Katering Enak',
            'planned_amount' => 5000000,
            'actual_amount' => 2000000,
            'payment_status' => 'dp',
        ]);
        
        // Buat Event Pernikahan juga (opsional langkah sama)
    }
}