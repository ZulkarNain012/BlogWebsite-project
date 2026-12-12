
<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentController extends Controller
{
    use AuthorizesRequests;

    // Store comment (Guest + Logged-in User)
    public function store(Request $request, Post $post)
    {
        $rules = [
            'body' => 'required|string|max:1000',
        ];

        if (!auth()->check()) {
            $rules['guest_name'] = 'required|string|max:100';
        }

        $validated = $request->validate($rules);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'guest_name' => auth()->check()
                ? null
                : $validated['guest_name'],
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

    // Delete comment
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}
