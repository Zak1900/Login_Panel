<?php

namespace App\Http\Controllers\Managers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Validation\Rules\Enum;
class ManagersController extends Controller
{
    public function index(Request $request)
    {
        $currentRole = $request->get('role');

        $roleEnum = UserRole::tryFrom($currentRole);

        if($currentRole && (!$roleEnum || in_array($roleEnum, [UserRole::Admin, UserRole::Manager]))){
            abort(403, 'Unauthorized action.');
        }

        // Собираем статистику для главного экрана
        $stats = [
            'students_count' => User::where('role', UserRole::Student->value)->count(),
            'teachers_count' => User::where('role', UserRole::Teacher->value)->count(),
        ];

        $users = collect();
        $roleTitle = '';

        if ($roleEnum) {

            $users = User::where('role', $roleEnum->value)->orderBy('id','desc')->get();
            $roleTitle = match($roleEnum) {
                UserRole::Student => 'Студенты',
                UserRole::Teacher => 'Преподаватели',
                default => '',
            };
        }

        return view('manager.dashboard.index', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeUser(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'login' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3',
            'role' => ['required', new Enum(UserRole::class)],
        ]);

        User::create([
            'name' => $data['name'],
            'login' => $data['email'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => $data['role'],
        ]);
        return redirect()->route('manager.dashboard')->with('success','Пользовотел добавлень');
    }


    public function destroyUser($id){

        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Вы не можете удалить самого себя!');
        }
        $user->delete();
        return back()->with('success', 'Пользователь успешно удален');
    }

    public function updateUser(Request $request, $id){
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'login' => 'required|string|max:255|unique:users,login,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:3', // Сделали nullable, чтобы пароль менять было не обязательно
            'role' => ['required', new Enum(UserRole::class)],
        ]);

        $user->name = $data['name'];
        $user->login = $data['login'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if(!empty($data['password'])){
            $user->password = bcrypt($data['password']);
        }

        $user->save();

        return redirect('manager.dashboard')->with('success', 'Данные пользователя успешно обновлены');


    }

    public function editUser($id){
        $user = User::findOrFail($id);
        return view('manager.dashboard.edit', compact('user'));
    }

}
