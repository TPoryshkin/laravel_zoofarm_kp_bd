<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'viewer'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|min:8',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);
        return $this->attempt(fn () => User::create($data), 'Користувача створено', '/users');
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        return $this->attempt(fn () => $user->update($data), 'Користувача оновлено', '/users');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['db' => 'Не можна видалити власний обліковий запис.']);
        }
        return $this->attempt(fn () => $user->delete(), 'Користувача видалено', '/users');
    }
}
