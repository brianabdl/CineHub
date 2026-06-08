<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovieCardResource;
use App\Http\Resources\MyReviewResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $watchlist = $user->watchlist()
            ->with('genres')
            ->orderByDesc('watchlists.created_at')
            ->get();

        $reviews = $user->reviews()
            ->with('movie')
            ->latest()
            ->get();

        return Inertia::render('account', [
            'watchlist' => MovieCardResource::collection($watchlist),
            'reviews' => MyReviewResource::collection($reviews),
            'stats' => [
                'watchlist' => $watchlist->count(),
                'reviews' => $reviews->count(),
            ],
        ]);
    }
}
