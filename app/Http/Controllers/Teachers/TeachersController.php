<?php

namespace App\Http\Controllers\Teachers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TeachersController extends Controller
{
    public function index(Request $request)
    {
        $currentRole = $request->get('role');

        if ($currentRole && $currentRole !== 'student') {
            abort(403, 'Доступ запрещен');
        }

        $stats = [
            'students_count' => \App\Models\User::where('role', 'student')->count(),
        ];

        $users = null;
        $roleTitle = '';
        if ($currentRole === 'student') {
            $users = \App\Models\User::where('role', 'student')->orderBy('id', 'desc')->get();
            $roleTitle = 'Студенты';
        }

        return view('teacher.dashboard.index', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeStudent(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3',
            'role' => 'required',
        ]);

            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => $data['role'],
            ]);
            return redirect()->route('teacher.dashboard')->with('success', 'Студент добавлен');
    }
}
