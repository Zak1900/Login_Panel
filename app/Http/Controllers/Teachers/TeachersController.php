<?php

namespace App\Http\Controllers\Teachers;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UserUpdateRequest;
use App\Http\Requests\User\StoreUser;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class TeachersController extends Controller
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

        if($currentRole && $roleEnum !== UserRole::STUDENT){
            abort(403, 'Доступ запрещен');
        }

        $stats = [
            'students_count' => User::where('role', UserRole::STUDENT->value)->count(),
        ];

        $users = null;
        $roleTitle = '';
        if ($roleEnum === UserRole::STUDENT) {
            $users = User::where('role', UserRole::STUDENT->value)->orderBy('id', 'desc')->get();
            $roleTitle = 'Студенты';
        }

        return view('teacher.dashboard.index', compact('stats', 'users', 'currentRole', 'roleTitle'));
    }

    public function storeStudent(StoreUser $request)
    {
        $data = $request->validated();
        $data['role'] = UserRole::STUDENT->value;


        $this->userService->createUser($data);

        return redirect()->route('teacher.dashboard')->with('success', 'Студент добавлен');
    }
}
