<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUser;
use App\Http\Requests\Request\UpdateRequestUser;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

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
            'managers_count' => \App\Models\User::where('role', UserRole::MANAGER->value)->count(),
            'teachers_count' => \App\Models\User::where('role', UserRole::TEACHER->value)->count(),
            'students_count' => \App\Models\User::where('role', UserRole::STUDENT->value)->count(),
        ];


        $users = null;
        $roleTitle = '';
        if($roleEnum){
            $users = User::where('role', $roleEnum->value)->orderBy('id','desc')->get();
            $roleTitle = match($roleEnum) {
                UserRole::MANAGER => 'Менеджеры',
                UserRole::TEACHER => 'Учителя',
                UserRole::STUDENT => 'Студенты',
                default => ''
            };
        }

        return view('admin.dashboard', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function store(StoreUser $request){

        $this->userService->createUser($request->validated());
        return redirect('/admin/dashboard')->with('success', 'Пользователь добавлен');
    }

    public function destroy($id)
    {

        $user = User::findOrFail($id);
        try{
            $this->userService->deleteUser($user);
            return back()->with('success', 'Пользователь успешно удален');
        } catch(\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($id){
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    public function update(UpdateRequestUser $request, $id){
        $user = User::findOrFail($id);
        $data = $request->validated();
        $this->userService->updateUser($user, $data);
        return redirect('/admin/dashboard')->with('success', 'Данные пользователя успешно обновлены');

    }
}
