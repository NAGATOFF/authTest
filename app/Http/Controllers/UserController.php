<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    function showLoginPage(){
        return view('login');
    }
    function showRegisterPage(){
        return view('register');
    }
    function createAcc(Request $request){
        $name = $request->input('name');
        $email = $request->input('email');
        $psw = $request->input('password');
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $psw
        ]);
        return back();
    }
    public function login(Request $request){
        $credentials = $request->only('email', 'password');
        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Invalid email or password',
            ]);
        }
        $request->session()->regenerate(); 

        return redirect()->route('posts.index');
    }
}
