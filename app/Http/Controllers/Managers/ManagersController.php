<?php

namespace App\Http\Controllers\Managers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ManagersController extends Controller
{
    public function index(Request $request)
    {
        $currentRole = $request->get('role');

        // Безопасность: разрешаем менеджеру смотреть только студентов и учителей
        if ($currentRole && !in_array($currentRole, ['student', 'teacher'])) {
            abort(403, 'Доступ запрещен');
        }

        // Собираем статистику для главного экрана
        $stats = [
            'students_count' => \App\Models\User::where('role', 'student')->count(),
            'teachers_count' => \App\Models\User::where('role', 'teacher')->count(),
        ];

        // Инициализируем пустую коллекцию, чтобы Blade никогда не ругался на null
        $users = collect();
        $roleTitle = '';

        if ($currentRole === 'student') {
            $users = \App\Models\User::where('role', 'student')->orderBy('id', 'desc')->get();
            $roleTitle = 'Студенты';
        } elseif ($currentRole === 'teacher') {
            $users = \App\Models\User::where('role', 'teacher')->orderBy('id', 'desc')->get();
            $roleTitle = 'Преподаватели';
        }

        return view('manager.dashboard.index', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeUser(Request $request){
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
        return redirect()->route('manager.dashboard')->with('success','Пользовотел добавлень');
    }
}
