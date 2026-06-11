<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\Pelajaran;
use App\Models\Task;
use Illuminate\Http\Request;

class MainController extends Controller
{
    function Main()
    {
        $tasks = Task::with('pelajaran')->where('status', 'pending')->where('user_id', session('user_id'))->get();

        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();

        foreach ($tasks as $task) {

            // Pastikan dateline berupa Carbon tanggal
            $deadlineDate = $task->deadline->toDateString();

            // TEXT mata kuliah ambil dari relasi pelajaran
            $mk = $task->pelajaran->matakuliah ?? '(Tidak Ada Nama Matkul)';

            // ✔ Besok deadline
            if ($deadlineDate === $tomorrow) {
                $task->notif_msg = "Besok deadline untuk tugas: $mk";
            }

            // ✔ Hari ini deadline
            else if ($deadlineDate === $today) {
                $task->notif_msg = "Hari ini deadline untuk tugas: $mk";
            }

            // ✔ Sudah lewat deadline
            else if ($deadlineDate < $today) {
                $task->notif_msg = "Tugas $mk sudah melewati deadline!";
            }
        }


        $lecturers = Lecturer::with('pelajaran')->get();
        $pelajarans = Pelajaran::where('user_id', session('user_id'))->get();
        return view('index', compact('tasks', 'lecturers', 'pelajarans'));
    }
}
