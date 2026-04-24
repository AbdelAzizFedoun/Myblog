<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Post $post)
    {
        $like = Like::where('post_id', $post->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $message = 'Like removed!';
        } else {
            Like::create([
                'post_id' => $post->id,
                'user_id' => Auth::id(),
            ]);
            $message = 'Post liked!';
        }

        if (request()->wantsJson()) {
            return response()->json([
                'liked' => !$like,
                'likes_count' => $post->likesCount(),
                'message' => $message,
            ]);
        }

        return redirect()->route('dashboard')->with('success', $message);
    }
}
