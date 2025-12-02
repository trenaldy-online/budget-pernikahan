<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Simpan Tugas Baru
    public function store(Request $request, Event $event)
    {
        $request->validate(['title' => 'required|string|max:255']);

        $event->tasks()->create([
            'title' => $request->title
        ]);

        return back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    // Update Status (Dicentang/Tidak) via AJAX
    public function toggle(Task $task)
    {
        // Ubah status kebalikan dari sebelumnya
        $task->update(['is_completed' => !$task->is_completed]);

        return response()->json(['status' => 'success', 'is_completed' => $task->is_completed]);
    }

    // Hapus Tugas
    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
}