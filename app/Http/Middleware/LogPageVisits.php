<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LogPageVisits
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only track logged-in users, and skip logout and the log page itself
        if (! Auth::check() || $request->ajax() || $request->is('admin/logout', 'admin/activity-logs')) {
            return $response;
        }

        [$module, $page] = $this->describe($request);

        // Opening a page (GET) that loaded fine
        if ($request->isMethod('get') && $response->isSuccessful()) {
            // Skip repeats, such as a page refresh
            if (session('last_visit') !== $request->path()) {
                ActivityLog::note('visited', "Opened {$module} {$page}", $module);
                session(['last_visit' => $request->path()]);
            }
        }

        // A form was submitted and saved, but nothing was actually changed
        if ($request->isMethod('post')
            && $response->isRedirection()
            && ! session()->has('errors')
            && ! ActivityLog::$changed) {
            ActivityLog::note('no_change', "Saved {$module} {$page} without any changes", $module);
        }

        return $response;
    }

    // Work out the module and page from the URL, e.g. customers/customers-edit/3
    private function describe(Request $request): array
    {
        $segments = $request->segments();

        // Ignore the "admin" prefix when naming the module
        if (($segments[0] ?? '') === 'admin') {
            array_shift($segments);
        }

        $module   = Str::headline($segments[0] ?? 'Dashboard');
        $last     = $segments[1] ?? $segments[0] ?? '';

        $page = match (true) {
            str_contains($last, 'add')  => 'add page',
            str_contains($last, 'edit') => 'edit page (#'.($segments[2] ?? '').')',
            count($segments) === 1      => 'page',
            default                     => 'list',
        };

        return [$module, $page];
    }
}