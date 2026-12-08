<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    //show login form
    public function loginForm()
    {
        return view("auth.login");
    }
    //show register form
    public function registerForm()
    {
        return view("auth.register");
    }

    public function home(){
        return view("dashboard.index");
    }

    //register a user and redirect to login form

    public function register(Request $request)
    {
        // dd($request->all());

        $data = $request->validate([
            'name' => ['required', "min:3", "string", "max:255"],
            'email' => ['required', "email", "unique:users,email"],
            'password' => ['required',  'confirmed']
        ]);

        User::create([

            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        return redirect()->route("show_login_form")->with("success", "User reugistered successfully");
    }

    // log in the user


    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => ['required', "email"],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

             return redirect()->intended(route('home_page'));
        }

          return redirect()->back()->with("error", "Authentication failed");
    }
}
