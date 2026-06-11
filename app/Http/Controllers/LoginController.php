<?php

namespace App\Http\Controllers;

use App\Models\Akun_pengguna;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    function form()
    {
        if (session('berhasilLogin')) {
            Session::flash('message2', 'Anda Sudah login!');
            return redirect()->back();
        }

        return view('login');
    }

    function login(Request $request)
    {
        if (session('berhasilLogin')) {
            Session::flash('message2', 'Anda Sudah login!');
            return redirect()->back();
        }

        $request->validate([
            'username' => 'required',
            'password' => 'required',

        ]);

        $username = $request->username;
        $password = $request->password;

        $pengguna = Akun_pengguna::where('username', $username)->first();

        if ($pengguna && Hash::check($password, $pengguna->password)) {

            if ($pengguna->admin === 'yes') {
                session(['adminlogin' => true]);
                Session::flash('message', 'Selamat datang admin :) ');
            } else {
                Session::flash('message', 'Anda Berhasil Login !');
            }

            session(['berhasilLogin' => true]);
            session(['user_id' => $pengguna->id]);
            session(['user_name' => $pengguna->username]);


            return redirect()->route('index');
        } else {
            return back()->with('message2', 'Login gagal, periksa kembali username dan password.')->withInput();
        }
    }

    function logout()
    {
        if (!session('berhasilLogin')) {
            Session::flash('message2', 'Anda belum login!');
            return redirect()->back();
        }

        session()->flush();
        Session::flash('message', 'Anda berhasil logout!');
        return redirect()->route('index');
    }
}
