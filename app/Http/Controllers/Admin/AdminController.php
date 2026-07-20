<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use App\Services\UserService;
use Illuminate\Validation\Rules\Enum;
use App\Http\Requests\Request\UserStore;

class AdminController extends Controller
{
    protected UserService $userService;
    public function __construct(UserService $userService){
        $this->userService = $userService;
    }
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

    public function storeUser(UserStore $request){

        $this->userService->createUser($request->validated());
        return redirect('/admin/dashboard')->with('success', 'Пользователь добавлен');
    }

    public function destroyUser($id)
    {

        $user = User::findOrFail($id);
        try{
            $this->userService->deleteUser($user);
            return back()->with('success', 'Пользователь успешно удален');
        } catch(\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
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
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'required|string|min:4'

        ]);

        $this->userService->updateUser($user, $data);
        return redirect('/admin/dashboard')->with('success', 'Данные пользователя успешно обновлены');

    }
}
