<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $stories = Story::where('status', 'public')->latest()->get();

        $favoriteStories = auth()->check()
            ? auth()->user()->favorites()->with('story')->get()->pluck('story')
            : collect();

        $recentUsers = User::latest()->take(5)->get();

        return view('welcome', compact('stories', 'favoriteStories', 'recentUsers'));
    }

}
