<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        $user = Auth::user();

        if ($user->role === 'admin')  return redirect('/admin/dashboard');
        if ($user->role === 'gerant') return redirect('/gerant/dashboard');
        if ($user->role === 'client') return redirect('/client/dashboard');
    }

    return back()->withErrors(['email' => 'Email ou mot de passe incorrect.']);
}
}