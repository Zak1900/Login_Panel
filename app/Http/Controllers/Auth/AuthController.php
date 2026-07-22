<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\UserRole;
use App\Http\Requests\Auth\AuthRequest;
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
                UserRole::ADMIN   => redirect()->route('admin.dashboard'),
                UserRole::STUDENT => redirect()->route('student.dashboard'),
                UserRole::TEACHER => redirect()->route('teacher.dashboard'),
                UserRole::MANAGER => redirect()->route('manager.dashboard'),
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
