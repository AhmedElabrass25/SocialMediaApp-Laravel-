<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class FollowerController extends Controller
{
    public function getFollowers($userId)
    {
        $user = User::findOrFail($userId);
        $followers = $user->followers()->select('users.id', 'users.name', 'users.avatar')->get();
        return response()->json(['followers' => $followers], 200);
    }
    public function getFollowings($userId)
    {
        $user = User::findOrFail($userId);
        $followings = $user->following()->select('users.id', 'users.name', 'users.avatar')->get();
        return response()->json(['followings' => $followings], 200);
    }
    public function toggleFollow($userId)
    {
        $user = auth()->user();
        if ($user->id == $userId) {
            return response()->json(['message' => 'You cannot follow yourself'], 400);
        }
        // Toggle follow/unfollow
        $result = $user->following()->toggle($userId);
        $following = count($result['attached']) > 0;
        $followingsCount = $user->following()->count();
        $followersCount = $user->followers()->count();
        return response()->json([
            'message' => $following ? 'User followed successfully' : 'User unfollowed successfully',
            'user_id' => $userId,
            'following' => $following,
            'followersCount' => $followersCount,
            'followingsCount' => $followingsCount
        ], 200);
    }
}
