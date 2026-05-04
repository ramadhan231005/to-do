<!DOCTYPE html>
<html>
<head>
    <title>To-Do List Praktikum</title>
</head>
<body>
    <h1>Aplikasi To-Do List</h1>

    <!-- FORM UNTUK MENAMBAH TASK (Fitur Anda) -->
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input type="text" name="task_name" placeholder="Tulis tugas baru..." required>
        <button type="submit">Tambah Task</button>
    </form>

    <hr>

    <!-- BAGIAN UNTUK MENAMPILKAN & HAPUS (Fitur Rekan Anda) -->
    <ul>
        @foreach(\App\Models\Task::all() as $task)
            <li>
                {{ $task->task_name }}
                <!-- Form Hapus -->
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>