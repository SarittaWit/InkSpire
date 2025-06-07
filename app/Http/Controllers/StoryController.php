<?php

// app/Http/Controllers/StoryController.php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class StoryController extends Controller
{
    public function index()
    {
        $stories = Story::with(['author', 'category'])
                ->withCount('evaluations')
                ->latest()
                ->get();

        $favoriteStories = Auth::check()
            ? Auth::user()->favorites()->with(['author', 'category'])->get()
            : collect();

        $recentUsers = User::latest()->take(3)->get();

        return view('welcome', compact('stories', 'favoriteStories', 'recentUsers'));
    }

    public function show($id)
    {
        $story = Story::with('user', 'category')->findOrFail($id);

        $suggestedStories = Story::where('id', '!=', $id)
                                ->where('category_id', $story->category_id)
                                ->where('status', 'public')
                                ->latest()
                                ->take(4)
                                ->get();

        return view('stories.show', compact('story', 'suggestedStories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('Stories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $story = new Story();
        $story->user_id = Auth::id(); // Authenticated user
        $story->title = $validated['title'];
        $story->description = $validated['description'];
        $story->category_id = $request->category_id;
        $story->status = $request->status === 'published' ? 'public' : 'drafts';
        $story->content = $validated['content'];
        $story->cover = $coverPath;
        $story->save();

        return redirect()->route('home')->with('success', 'Story created successfully!');
    }

    public function edit($id)
    {
        $story = Story::findOrFail($id);
        $categories = Category::all();
        return view('stories.edit', compact('story', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $story = Story::findOrFail($id);

        $story->title = $request->title;
        $story->description = $request->description;
        $story->category_id = $request->category_id;
        $story->content = $request->content;
        $story->status = $request->status;

        if ($request->hasFile('cover')) {
            $cover = $request->file('cover');
            $coverName = time() . '_' . $cover->getClientOriginalName();
            $cover->storeAs('public/covers', $coverName);
            $story->cover = $coverName;
        }

        $story->save();

        return redirect()->route('profile.index')->with('success', 'Story updated successfully!');
    }

    public function destroy($id)
    {
        $story = Story::findOrFail($id);

        if ($story->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $story->delete();

        return redirect()->route('profile.edit')->with('success', 'Story deleted successfully.');
    }
    public function comments($id)
    {
        $story = Story::with('comments.user')->findOrFail($id);

        $comments = $story->comments->map(function ($comment) {
            return [
                'user' => $comment->user->username,
                'body' => $comment->body,
            ];
        });

        return response()->json($comments);
    }
    public function favourite(Story $story)
    {
        $user = auth()->user();

        // تحقق إذا القصة محفوظة من قبل
        if ($user->favorites()->where('story_id', $story->id)->exists()) {
            // ممكن تحذف الحفظ (unfavourite) أو ترجع رسالة
            $user->favorites()->detach($story->id);
            return response()->json(['message' => 'Story removed from favourites']);
        }

        // حفظ القصة
        $user->favorites()->attach($story->id);
        return response()->json(['message' => 'Story added to favourites']);
    }


}
