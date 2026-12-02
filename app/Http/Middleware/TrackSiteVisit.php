<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $response->isSuccessful()
            && $request->routeIs('home', 'diseases.*', 'articles.*', 'quizzes.*', 'tools.*', 'pages.*')
        ) {
            $visitorHash = hash_hmac('sha256', $request->session()->getId(), (string) config('app.key'));

            SiteVisit::query()->firstOrCreate([
                'visitor_hash' => $visitorHash,
                'visited_on' => today()->toDateString(),
            ]);
        }

        return $response;
    }
}
