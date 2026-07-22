<?php

namespace App\Http\Controllers\Managers;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UserUpdateRequest;
use App\Http\Requests\User\StoreUser;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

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

        if($currentRole && (!$roleEnum || in_array($roleEnum, [UserRole::ADMIN, UserRole::MANAGER]))){
            abort(403, 'Unauthorized action.');
        }

        // Собираем статистику для главного экрана
        $stats = [
            'students_count' => User::where('role', UserRole::STUDENT->value)->count(),
            'teachers_count' => User::where('role', UserRole::TEACHER->value)->count(),
        ];

        $users = collect();
        $roleTitle = '';

        if ($roleEnum) {

            $users = User::where('role', $roleEnum->value)->orderBy('id','desc')->get();
            $roleTitle = match($roleEnum) {
                UserRole::STUDENT => 'Студенты',
                UserRole::TEACHER => 'Преподаватели',
                default => '',
            };
        }

        return view('manager.dashboard.index', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function store(StoreUser $request){

        $data = $request->validated();
        $roleEnum = UserRole::tryFrom($data['role']);


        if (in_array($roleEnum, [UserRole::ADMIN, UserRole::MANAGER])) {
            abort(403, 'У вас нет прав на создание пользователей с этой ролью.');
        }

        $this->userService->createUser($data);

        return redirect()->route('manager.dashboard')->with('success', 'Пользователь успешно добавлен');
    }

    public function destroy($id){

        $user = User::findOrFail($id);
        try {
            $this->userService->deleteUser($user);
            return back()->with('success', 'Пользователь успешно удален');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(UserUpdateRequest $request, $id){
        $user = User::findOrFail($id);
        $data = $request->validated();
        $roleEnum = UserRole::tryFrom($data['role']);

        if (in_array($roleEnum, [UserRole::ADMIN, UserRole::MANAGER])) {
            abort(403, 'Вы не можете назначать эту роль.');
        }

        $this->userService->updateUser($user, $data);

        return redirect()->route('manager.dashboard')->with('success', 'Данные пользователя успешно обновлены');
    }


    public function edit($id){
        $user = User::findOrFail($id);
        return view('manager.dashboard.edit', compact('user'));
    }

}
