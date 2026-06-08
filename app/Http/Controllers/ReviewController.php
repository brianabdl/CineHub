<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Movie $movie): RedirectResponse
    {
        $movie->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->safe()->only(['rating', 'body']),
        );

        return back()->with('success', 'Review saved');
    }
}
