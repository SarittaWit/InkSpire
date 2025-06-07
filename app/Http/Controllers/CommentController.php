<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Story; // ✅ هذا هو السطر المهم

class CommentController extends Controller
{
    public function store(Request $request, Story $story)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'story_id' => $story->id,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment added successfully.');
    }
    public function getStoryComments($id)
    {
        $comments = Comment::where('story_id', $id)
            ->with('user') // تأكد أنك معرف العلاقة فـ الموديل
            ->get()
            ->map(function ($comment) {
                return [
                    'user' => $comment->user->username ?? 'Anonymous',
                    'content' => $comment->content,
                ];
            });

        return response()->json($comments);
    }
    public function destroy(Comment $comment)
    {
        if (auth()->id() !== $comment->user_id) {
            abort(403, 'Unauthorized');
        }
    
        $comment->delete();
    
        return back()->with('success', 'Comment deleted successfully.');
    }


}
