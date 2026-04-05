<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }



public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $user = DB::table('users')->where('username', $request->username)->first();

    if (!$user) {
        return back()->with('error', 'Username tidak ditemukan!');
    }

    // cek hash password
    if (!Hash::check($request->password, $user->password)) {
        return back()->with('error', 'Password salah!');
    }

    // set session
    session([
    'login' => true,
    'id_user' => $user->id,
    'username' => $user->username
]);


    return redirect('/admin/statistik')->with('success', 'Login berhasil!');

}
public function logout()
{
    session()->flush(); // hapus semua session
    return redirect('/')->with('success', 'Logout berhasil!');
}


}
