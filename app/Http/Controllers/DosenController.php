<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DosenController extends Controller
{
    function form()
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa menambah Dosen!');
            return redirect()->route('index');
        }

        return view('tambahdosen');
    }

    function tambah(Request $request)
    {

        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa menambah Dosen!');
            return redirect()->route('index');
        }

        $request->validate([
            'name' => 'required'
        ]);

        Lecturer::create($request->all());

        Session::flash('message', 'Dosen Sudah Ditambahkan!');

        return redirect()->route('index');
    }

    public function edit($id)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa mengedit Dosen!');
            return redirect()->route('index');
        }

        $lecturer = Lecturer::where('id', $id)->first();
        return view('editdosen', compact('lecturer'));
    }

    function update(Request $request, $id)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa mengedit Dosen!');
            return redirect()->route('index');
        }

        $request->validate([
            'name' => 'required'
        ]);

        Lecturer::where('id', $id)->update($request->only(['name']));

        Session::flash('message', 'Dosen Sudah Di Edit!');

        return redirect()->route('index');
    }

    function delete($id)
    {
        if (!session('adminlogin')) {
            Session::flash('message2', 'Hanya admin yg bisa menghapus Dosen!');
            return redirect()->route('index');
        }

        Lecturer::where('id', $id)->delete();

        Session::flash('message2', 'Dosen sudah dihapus');
        return redirect()->route('index');
    }
}
