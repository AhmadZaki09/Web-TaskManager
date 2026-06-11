<?php

namespace App\Http\Controllers;

use App\Models\Akun_pengguna;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class DaftarController extends Controller
{
    function form()
    {
        return view('daftar');
    }

    function daftar(Request $request)
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z0-9]+$/',
            ],
            'password' => 'required|string|min:6',
        ]);

        Akun_pengguna::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        Session::flash('message', 'Akun Anda berhasil Dibuat');

        return redirect()->route('login');
    }
}
