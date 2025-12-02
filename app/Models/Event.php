<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Izinkan kolom ini diisi massal
    protected $guarded = ['id']; 

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // Relasi ke Tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}