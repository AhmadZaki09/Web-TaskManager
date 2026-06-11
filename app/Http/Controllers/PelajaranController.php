<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\Pelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PelajaranController extends Controller
{
    function form()
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa menambah Matakuliah!');
            return redirect()->route('index');
        }

        $lecturers = Lecturer::all();

        return view('tambahmatkul', compact('lecturers'));
    }

    function tambah(Request $request)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa menambah Mata Kuliah!');
            return redirect()->route('index');
        }

        $request->validate([
            'matakuliah' => 'required',
            'sks' => 'required',
            'user_id' => session('user_id'),
            'lecturer_ids' => 'required|array',
            'lecturer_ids.*' => 'exists:lecturers,id'
        ]);

        $pelajaran = Pelajaran::create([
            'matakuliah' => $request->matakuliah,
            'sks' => $request->sks,
        ]);

        $pelajaran->lecturer()->attach($request->lecturer_ids);

        Session::flash('message', 'Mata Kuliah Sudah Ditambahkan!');

        return redirect()->route('index');
    }

    public function edit($id)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa mengedit mata pelajaran!');
            return redirect()->route('index');
        }

        $lecturers = Lecturer::all();
        $pelajaran = Pelajaran::where('id', $id)->first();
        return view('editmatkul', compact('pelajaran', 'lecturers'));
    }

    function update(Request $request, $id)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa mengedit mata pelajaran!');
            return redirect()->route('index');
        }

        $request->validate([
            'matakuliah' => 'required',
            'sks' => 'required',
            'user_id' => session('user_id'),
            'lecturer_ids' => 'required|array',
            'lecturer_ids.*' => 'exists:lecturers,id'
        ]);

        $pelajaran = Pelajaran::findOrFail($id);

        $pelajaran->update($request->only(['matakuliah', 'sks']));

        $pelajaran->lecturer()->sync($request->lecturer_ids);


        Session::flash('message', 'Mata Kuliah Sudah Diubah!');

        return redirect()->route('index');
    }

    function delete($id)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa menghapus mata pelajaran!');
            return redirect()->route('index');
        }

        Pelajaran::where('id', $id)->delete();

        Session::flash('message2', 'Matakuliah sudah dihapus');
        return redirect()->route('index');
    }
}
