<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Pelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TugasController extends Controller
{
    function form()
    {
        if (!session('berhasilLogin')) {
            Session::flash('message2', 'Login terlebih dahulu!');
            return redirect()->route('index');
        }

        $pelajarans = Pelajaran::all();

        return view('tambahtugas', compact('pelajarans'));
    }

    function tambah(Request $request)
    {
        if (!session('berhasilLogin')) {
            Session::flash('message2', 'Login terlebih dahulu!');
            return redirect()->route('index');
        }

        $request->validate([
            'pelajaran_id' => 'required|exists:pelajarans,id',
            'description' => 'nullable|string',
            'deadline' => 'required'
        ]);

        Task::create([
            'user_id' => session('user_id'),
            'pelajaran_id' => $request->pelajaran_id,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => 'pending',
        ]);

        Session::flash('message', 'Tugas Sudah Ditambahkan!');

        return redirect()->route('index');
    }

    function hapus($id)
    {
        if (!session('berhasilLogin')) {
            Session::flash('message2', 'Login terlebih dahulu!');
            return redirect()->route('index');
        }

        $task = Task::FindOrFail($id);
        $task->delete();
        return redirect()->back();
    }

    function selesai($id)
    {
        if (!session('berhasilLogin')) {
            Session::flash('message2', 'Login terlebih dahulu!');
            return redirect()->back();
        }

        $task = Task::FindOrFail($id);

        if ($task->status === 'pending') {
            $task->status = 'completed';
        } else {
            $task->status = 'pending';
        }

        $task->save();

        return redirect()->back()->with('message', 'Status tugas diperbarui!');
    }

    function done(Request $request)
    {
        if (!session('berhasilLogin')) {
            Session::flash('message2', 'Login terlebih dahulu!');
            return redirect()->back();
        }

        $matakuliahId = $request->matakuliah;
        $pelajaranDipilih = Pelajaran::find($matakuliahId);
        $matakuliah = $pelajaranDipilih ? $pelajaranDipilih->matakuliah : null;

        $allPelajarans = Pelajaran::all();

        if ($matakuliahId) {
            $pelajarans = Pelajaran::where('id', $matakuliahId)->get();
        } else {
            $pelajarans = collect([]);
        }
        $tasks = Task::where('status', 'completed')->where('user_id', session('user_id'))->orderBy('id', 'desc')->Paginate(5);
        return view('tugasdone', compact('tasks', 'pelajarans', 'allPelajarans', 'matakuliah'));
    }
}
