<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowerController extends Controller
{
    public function follow(User $user)
    {
        $currentUser = auth()->user();

        if (!$currentUser->following()->where('user_id', $user->id)->exists()) {
            $currentUser->following()->attach($user->id);
        }

        return back()->with('success', 'You are now following ' . $user->name);
    }

    // إلغاء متابعة مستخدم
    public function unfollow(User $user)
    {
        $currentUser = auth()->user();

        if ($currentUser->following()->where('user_id', $user->id)->exists()) {
            $currentUser->following()->detach($user->id);
        }

        return back()->with('success', 'You unfollowed ' . $user->name);
    }
}
