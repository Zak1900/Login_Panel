<?php

namespace App\Http\Controllers\Teachers;

use App\Http\Controllers\Controller;
use Couchbase\Role;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Validation\Rules\Enum;
class TeachersController extends Controller
{
    public function index(Request $request)
    {
        $currentRole = $request->get('role');
        $roleEnum = UserRole::tryFrom($currentRole);

        if($currentRole && $roleEnum !== UserRole::Student){
            abort(403, 'Доступ запрещен');
        }

        $stats = [
            'students_count' => User::where('role', UserRole::Student->value)->count(),
        ];

        $users = null;
        $roleTitle = '';
        if ($roleEnum === UserRole::Student) {
            $users = User::where('role', UserRole::Student->value)->orderBy('id', 'desc')->get();
            $roleTitle = 'Студенты';
        }

        return view('teacher.dashboard.index', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeStudent(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'login' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3',
            'role' => ['required', new Enum(UserRole::class)],
        ]);

            User::create([
                'name' => $data['name'],
                'login' => $data['login'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => $data['role'],
            ]);
            return redirect()->route('teacher.dashboard')->with('success', 'Студент добавлен');
    }
}
