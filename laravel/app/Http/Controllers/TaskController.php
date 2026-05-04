<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task; // Pastikan Model Task diimport

class TaskController extends Controller
{
    public function store(Request $request)
    {
        // Menyimpan data tugas baru ke database
        Task::create([
            'task_name' => $request->task_name
        ]);

        return redirect()->back(); // Kembali ke halaman utama
    }
}