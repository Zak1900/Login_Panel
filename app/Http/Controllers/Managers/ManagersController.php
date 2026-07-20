<?php

namespace App\Http\Controllers\Managers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use App\Services\UserService;
use Illuminate\Validation\Rules\Enum;
use App\Http\Requests\Request\UserStore;
use App\Http\Requests\Request\UserUpdateRequest;
class ManagersController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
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

    public function storeUser(UserStore $request){

        $data = $request->validated();
        $roleEnum = UserRole::tryFrom($data['role']);


        if (in_array($roleEnum, [UserRole::Admin, UserRole::Manager])) {
            abort(403, 'У вас нет прав на создание пользователей с этой ролью.');
        }

        $this->userService->createUser($data);

        return redirect()->route('manager.dashboard')->with('success', 'Пользователь успешно добавлен');
    }

    public function destroyUser($id){

        $user = User::findOrFail($id);
        try {
            $this->userService->deleteUser($user);
            return back()->with('success', 'Пользователь успешно удален');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateUser(UserUpdateRequest $request, $id){
        $user = User::findOrFail($id);
        $data = $request->validated();
        $roleEnum = UserRole::tryFrom($data['role']);

        if (in_array($roleEnum, [UserRole::Admin, UserRole::Manager])) {
            abort(403, 'Вы не можете назначать эту роль.');
        }

        $this->userService->updateUser($user, $data);

        return redirect()->route('manager.dashboard')->with('success', 'Данные пользователя успешно обновлены');
    }


    public function editUser($id){
        $user = User::findOrFail($id);
        return view('manager.dashboard.edit', compact('user'));
    }

}
