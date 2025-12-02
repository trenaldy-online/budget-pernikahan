<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['event_id', 'title', 'is_completed'];

    // Agar checkbox nanti mengembalikan true/false, bukan 1/0
    protected $casts = [
        'is_completed' => 'boolean',
    ];
}