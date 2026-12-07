<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionsController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
       $attributes = $request->validate([
            'email' => 'required|email|min:8|max:255',
            'password' => 'required|string|min:8|max:255',
        ]);

        if (Auth::attempt($attributes)) {
            $request->session()->regenerate();

            return redirect()->intended('/')->with('success', 'You are logged in.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
            'password' => 'The provided credentials do not match our records.',
        ])
        ->withInput();
    }

    public function destroy(Request $request)
    {
        Auth::logout();


        return redirect('/')->with('success', 'You have been logged out.');
    }
}
