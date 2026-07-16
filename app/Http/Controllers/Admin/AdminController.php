<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Validation\Rules\Enum;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $currentRole = $request->get('role');
        $roleEnum = UserRole::tryFrom($currentRole);



        $stats = [
            'total_users' => \App\Models\User::count(),
            'managers_count' => \App\Models\User::where('role', UserRole::Manager->value)->count(),
            'teachers_count' => \App\Models\User::where('role', UserRole::Teacher->value)->count(),
            'students_count' => \App\Models\User::where('role', UserRole::Student->value)->count(),
        ];


        $users = null;
        $roleTitle = '';
        if($roleEnum){
            $users = User::where('role', $roleEnum->value)->orderBy('id','desc')->get();
            $roleTitle = match($roleEnum) {
                UserRole::Manager => 'Менеджеры',
                UserRole::Teacher => 'Учителя',
                UserRole::Student => 'Студенты',
                default => ''
            };
        }

        return view('admin.dashboard', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeUser(Request $request){
        $data = request()->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'login' => 'required|string|max:255|unique:users,login',
            'role' => ['required', new Enum(UserRole::class)],
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:4'
        ]);

        User::create([
            'name' => $data['name'],
            'login' => $data['login'],
            'role' => $data['role'],
            'email' => $data['email'],
            'password' => bcrypt($data['password'])
        ]);
        return redirect('/admin/dashboard')->with('success', 'Пользовотел Добавлен ');
    }

    public function destroyUser($id)
    {

        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Вы не можете удалить самого себя!');
        }
        $user->delete();
        return back()->with('success', 'Пользователь успешно удален');
    }

    public function editUser($id){
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    public function updateUser(Request $request, $id){
        $user = User::findOrFail($id);

        $data = request()->validate([
            'name' => 'required|string|max:255,'.$user->id,
            'login' => 'required|string|max:255,'.$user->id,
            'role' => ['required', new Enum(UserRole::class)],
            'email' => 'required|string|email|max:255,'.$user->id,
            'password' => 'required|string|min:4'

        ]);

        $user->name = $data['name'];
        $user->login = $data['login'];
        $user->role = $data['role'];
        $user->email = $data['email'];

        if(!empty($data['password'])){

            $user->password = bcrypt($data['password']);
        }

        $user->save();

        return redirect('/admin/dashboard')->with('success', 'Данные пользователя успешно обновлены');

    }
}
