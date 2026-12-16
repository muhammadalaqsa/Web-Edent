<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Mencatat pengunjung unik per hari (guest maupun user login). */
class TrackVisit
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && ! $request->expectsJson() && ! $request->ajax()
            && ! $request->is('admin*', 'webhooks*', 'up')) {
            $key = $request->session()->get('vid');
            if (! $key) {
                $key = Str::uuid()->toString();
                $request->session()->put('vid', $key);
            }

            Visit::firstOrCreate(
                ['visitor_key' => $key, 'visited_on' => today()->toDateString()],
                ['user_id' => $request->user()?->id, 'path' => Str::limit($request->path(), 250, '')]
            );
        }

        return $next($request);
    }
}
