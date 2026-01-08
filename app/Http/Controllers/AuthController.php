<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginView() {
        return view('auth.login');
    }

    public function registerView() {
        return view('auth.register');
    }

    public function login(Request $request)
{
    $credentials = $request->only('email','password');

    if (Auth::attempt($credentials)) {

        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            return redirect('/admin');
        }

        return redirect('/');
    }

    return back()->with('error','Email atau password salah');
}

    public function register(Request $request) {
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=> $request->role ?? 'user'
        ]);

        return redirect('/login');
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}

