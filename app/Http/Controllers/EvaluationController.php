<?php

// app/Http/Controllers/EvaluationController.php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $topStories = Story::with(['author', 'category'])
                        ->withCount('evaluations')
                        ->orderByDesc('evaluations_count')
                        ->take(5)
                        ->get();

        return view('stories.trending', compact('topStories'));
    }
}
