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
    ['visitor_key' => $visitorKey, 'visited_on' => today()],
    ['user_id' => auth()->id(), 'path' => $request->path()]
);
        }

        return $next($request);
    }
}
