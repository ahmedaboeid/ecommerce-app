<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Login;

use Illuminate\Http\Request;
use Auth;

class AuthController extends Controller
{
    public function login(){
        return view('front.auth.login');
    }
    public function loginSubmit(Request $request){
        $credentails=$request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4'
        ],[
            'email.email' => 'password and email are not correct.',
            'email.required' => 'An email address is required',
            'password.min' => 'password and email are not correct.',
            'password.password' => 'password and email are not correct.'
        ]);
        if(!Auth::attempt($credentails)){
        return back()->withErrors(['password'=>'password and email are not correct.']);
        }
        return redirect()->route('products.index');
    }

    public function register(){
        return view('front.auth.register');
    }

    public function createUser(Request $request){
        $data=$request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:4'
        ]);
        User::create($data);
        return redirect()->route('auth.login');
    }


    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.login');
    }
}
