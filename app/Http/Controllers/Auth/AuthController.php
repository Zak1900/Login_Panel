<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $result = $request->validate([
            'name' => 'required|string',
            'password' => 'required|string'
        ]);
     if (Auth::attempt($result)) {
            $request->session()->regenerate();


            $user = Auth::user();

            return match($user->role) {
                'admin'   => redirect()->route('admin.dashboard'),
                'student' => redirect()->route('student.dashboard'),
                'teacher' => redirect()->route('teacher.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                default   => redirect('/'),
            };
        }

        // Если пароль не подошел к существующему пользователю
        return redirect('/')->withErrors(['name' => "Неверный логин или пароль."]);
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
