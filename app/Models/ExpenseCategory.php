<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Opsional jika pakai factory
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    // --- TAMBAHAN PENTING DI SINI ---
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'sort_order',
    ];
    // --------------------------------

    // Relasi ke User (jika belum ada)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Expenses (jika belum ada)
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category_id');
    }
}