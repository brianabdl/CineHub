<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function toggle(Request $request, Movie $movie): RedirectResponse
    {
        $changes = $request->user()->watchlist()->toggle($movie->id);

        return back()->with(
            'success',
            filled($changes['attached']) ? 'Added to your watchlist' : 'Removed from your watchlist',
        );
    }
}
