<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RecordSiteVisit
{
    private const ROUTES = [
        'home',
        'landing-page.*',
        'login',
        'member.register',
        'google.*',
        'member.dashboard',
        'member.books.*',
        'member.history.*',
        'member.profile.*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldRecord($request)) {
            return $response;
        }

        $now = now();
        $path = '/'.ltrim($request->getPathInfo(), '/');
        $ipHash = hash('sha256', ($request->ip() ?? '').config('app.key'));
        $sessionId = $request->session()->getId();
        $cacheKey = 'site-visit:'.hash('sha256', implode('|', [$path, $ipHash]));

        if (Cache::has($cacheKey)) {
            return $response;
        }

        Cache::put($cacheKey, true, $now->copy()->addMinutes(10));

        SiteVisit::create([
            'visited_at' => $now,
            'visit_date' => $now->toDateString(),
            'path' => $path,
            'route_name' => $request->route()?->getName(),
            'ip_hash' => $ipHash,
            'user_agent' => $request->userAgent() ? Str::limit($request->userAgent(), 1000) : null,
            'user_id' => Auth::guard('web')->id(),
            'member_id' => Auth::guard('member')->id(),
            'session_id' => $sessionId,
        ]);

        return $response;
    }

    private function shouldRecord(Request $request): bool
    {
        if ($request->method() !== 'GET' || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        return $request->routeIs(self::ROUTES);
    }
}
