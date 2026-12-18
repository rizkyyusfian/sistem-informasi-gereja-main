<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Spatie\Multitenancy\Models\Tenant;

class DemoGuard
{
    public function handle($request, Closure $next)
    {
        abort_unless(app()->environment('local', 'testing'), 403);
        abort_if($request->allFiles(), 403, 'Unggahan tidak tersedia pada demo.');
        $tenant = Tenant::current();
        abort_unless($tenant || $request->getHost() === 'localhost', 404);
        DB::setDefaultConnection($tenant ? 'tenant' : 'landlord');
        config(['session.cookie' => 'demo_'.($tenant ? $tenant->id : 'central')]);
        return $next($request);
    }
}
