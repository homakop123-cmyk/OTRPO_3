<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::withCount('locomotives')->get();

        return view('users.index', ['users' => $users]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $locomotives = $user->locomotives();

        // Администратор видит и мягко удалённые объекты
        if (auth()->user()->is_admin) {
            $locomotives = $locomotives->withTrashed();
        }

        return view('users.show', ['user' => $user, 'locomotives' => $locomotives->get()]);
    }
}
