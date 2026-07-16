<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\UserRole;
use App\Http\Requests\Request\AuthRequest;
class AuthController extends Controller
{
    public function index() {
        return view('auth.login');
    }

    public function login(AuthRequest $request) {
        $result = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string'
        ]);
     if (Auth::attempt($result)) {
            $request->session()->regenerate();


            $user = Auth::user();

            return match($user->role) {
                UserRole::Admin   => redirect()->route('admin.dashboard'),
                UserRole::Student => redirect()->route('student.dashboard'),
                UserRole::Teacher => redirect()->route('teacher.dashboard'),
                UserRole::Manager => redirect()->route('manager.dashboard'),
                default           => redirect('/'),
            };
        }

        return back()->withErrors(['login' => "Неверный логин или пароль."])->withInput();
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
