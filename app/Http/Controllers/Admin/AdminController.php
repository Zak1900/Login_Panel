<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class AdminController extends Controller
{
    public function index(Request $request)
    {
        $currentRole = $request->get('role'); // Не ставим дефолт, чтобы сначала показывалась общая статистика


        $stats = [
            'total_users' => \App\Models\User::count(),
            'managers_count' => \App\Models\User::where('role', 'manager')->count(),
            'teachers_count' => \App\Models\User::where('role', 'teacher')->count(),
            'students_count' => \App\Models\User::where('role', 'student')->count(),
        ];


        $users = null;
        $roleTitle = '';
        if ($currentRole && in_array($currentRole, ['manager', 'teacher', 'student'])) {
            $users = \App\Models\User::where('role', $currentRole)->orderBy('id', 'desc')->get();
            $roleTitle = match($currentRole) {
                'manager' => 'Менеджеры',
                'teacher' => 'Учителя',
                'student' => 'Студенты',
            };
        }

        return view('admin.dashboard', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeUser(Request $request){
        $data = request()->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'role' => 'required|in:manager,teacher,student',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:4'
        ]);

        User::create([
            'name' => $data['name'],
            'role' => $data['role'],
            'email' => $data['email'],
            'password' => bcrypt($data['password'])
        ]);
        return redirect('/admin/dashboard')->with('success', 'User has been added');
    }

}
