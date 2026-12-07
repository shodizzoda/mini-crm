<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserCreateRequest $request)
    {
        $data = $request->validated();
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);
        return redirect()->route('users.index')->with('success', 'Пользователь успешно создан!');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserUpdateRequest $request, User $user)
    {

        $data = $request->validated();

        if (Auth::id() === $user->id) {
            unset($data['role']);
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'] ?? $user->getOriginal('password'),
            'role' => $data['role'] ?? $user->getOriginal('role'),
        ]);

        return redirect()->route('users.index')->with('success', 'Пользователь редактирован!');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Нельзя удалить самого себя');
        }
        
        // if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 2) {
        // //     return redirect()->route('users.index')->with('error', 'Нельзя удалить последнего администратора.');
        // // }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Пользователь удалён');
    }
}
