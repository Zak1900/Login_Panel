<?php

namespace App\Http\Controllers\Teachers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\UserRole;
use App\Services\UserService;
use Illuminate\Validation\Rules\Enum;
use App\Http\Requests\Request\UserUpdateRequest;
use App\Http\Requests\Request\UserStore;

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

    public function storeStudent(UserStore $request)
    {
        $data = $request->validated();
        $data['role'] = UserRole::Student->value;


        $this->userService->createUser($data);

        return redirect()->route('teacher.dashboard')->with('success', 'Студент добавлен');
    }
}
