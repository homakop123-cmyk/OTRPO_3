<?php

namespace App\Listeners;

use App\Events\FriendAdded;

class AddReverseFriend
{
    /**
     * Обоюдная дружба: второй пользователь автоматически добавляет первого.
     */
    public function handle(FriendAdded $event): void
    {
        $event->friend->friends()->syncWithoutDetaching([$event->user->id]);
    }
}
