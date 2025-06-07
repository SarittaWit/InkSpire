<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // نفترض عندو علاقات مع القصص
        $stories = $user->stories ?? [];
        $favorites = $user->favorites ?? [];
        $publicStories = auth()->user()->stories()->where('status', 'public')->get();
        return view('profile.index', compact('user', 'stories', 'favorites', 'publicStories'));
    }
    public function show($id)
    {
        $user = \App\Models\User::findOrFail($id);

        $publicStories = $user->stories()
            ->where('status', 'public')
            ->latest()
            ->get();
        
        return view('profile.show', compact('user', 'publicStories'));
    }

    public function edit()
    {
        $stories = Auth::user()->stories; // Assuming User has relation 'stories'
        $allStories = auth()->user()->stories;

        return view('profile.edit', compact('stories','allStories'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'username' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('avatar')) {
            // حذف الصورة القديمة
            if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar)) {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }

            $file = $request->file('avatar');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('avatars', $filename, 'public');
            $user->avatar = $filename;
        }

        $user->username = $request->username;
        $user->bio = $request->bio;
        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully.');
    }
}
