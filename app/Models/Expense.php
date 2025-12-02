<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $guarded = ['id'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    protected $fillable = [
    'event_id',
    'category_id',
    'title',            // <--- Pastikan ini ada
    'planned_amount',   // <--- Ini juga wajib ada
    'actual_amount',
    'payment_status',
    'payment_method',
    'vendor_name',
    'notes',
    'proof_file',
    ];
}
