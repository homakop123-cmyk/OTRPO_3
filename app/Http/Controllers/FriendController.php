<?php

namespace App\Http\Controllers;

use App\Events\FriendAdded;
use App\Models\User;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    /**
     * Добавить пользователя в друзья.
     */
    public function store(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('status', 'Нельзя добавить в друзья самого себя');
        }

        $request->user()->friends()->syncWithoutDetaching([$user->id]);

        FriendAdded::dispatch($request->user(), $user);

        return back()->with('status', 'Пользователь добавлен в друзья');
    }

    /**
     * Убрать пользователя из друзей.
     */
    public function destroy(Request $request, User $user)
    {
        $request->user()->friends()->detach($user->id);

        return back()->with('status', 'Пользователь убран из друзей');
    }
}
