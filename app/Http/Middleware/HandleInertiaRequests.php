<?php

namespace App\Http\Middleware;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => [
                'toast' => $this->flashToast($request),
            ],
            'navGenres' => Cache::remember(
                'nav.genres',
                now()->addHour(),
                fn () => Genre::query()->orderBy('name')->get(['name', 'slug', 'color_key'])->toArray(),
            ),
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }

    /**
     * Map session flash keys to the {type, message} shape the toast system expects.
     *
     * @return array{type: string, message: string}|null
     */
    private function flashToast(Request $request): ?array
    {
        foreach (['success', 'error', 'warning', 'info'] as $type) {
            if ($message = $request->session()->get($type)) {
                return ['type' => $type, 'message' => $message];
            }
        }

        return null;
    }
}
