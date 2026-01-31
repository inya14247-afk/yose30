<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // ======================
    // REGISTER VIEW
    // ======================
    public function registerView()
    {
        return view('register');
    }

    // ======================
    // LOGIN VIEW
    // ======================
    public function loginView()
    {
        return view('login');
    }

    // ======================
    // REGISTER PROCESS
    // ======================
    public function registerStore(Request $r)
    {
        $r->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:5'
        ]);

        User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password)
        ]);

        return redirect('/login')->with('success','Register berhasil!');
    }

    // ======================
    // LOGIN PROCESS
    // ======================
    public function loginProcess(Request $r)
    {
        $u = User::where('email',$r->email)->first();

        if(!$u || !Hash::check($r->password,$u->password)){
            return back()->with('error','Login gagal');
        }

        Session::put('user',$u);

        return redirect('/');
    }

    // ======================
    // LOGOUT
    // ======================
    public function logout()
    {
        Session::forget('user');
        return redirect('/');
    }
}
