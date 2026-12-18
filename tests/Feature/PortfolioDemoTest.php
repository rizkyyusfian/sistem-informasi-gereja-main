<?php

namespace Tests\Feature;

use App\Http\Middleware\DemoGuard;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Spatie\Multitenancy\Models\Tenant;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class PortfolioDemoTest extends TestCase
{
    public function test_unknown_host_is_rejected(): void
    {
        $this->assertBlocked(Request::create('http://unknown.localhost/'), 404);
    }

    public function test_production_is_rejected(): void
    {
        $this->app['env'] = 'production';
        $this->assertBlocked(Request::create('http://localhost/'), 403);
    }

    public function test_upload_is_rejected(): void
    {
        $this->assertBlocked(Request::create('http://localhost/', 'POST', [], [], [
            'document' => UploadedFile::fake()->create('demo.pdf'),
        ]), 403);
    }

    public function test_distinct_connections_and_cookies(): void
    {
        $guard = new DemoGuard();
        $read = fn () => [config('database.default'), config('session.cookie')];
        $this->assertSame(['landlord', 'demo_central'], $guard->handle(Request::create('http://localhost'), $read));

        foreach ([1, 2] as $id) {
            $tenant = new Tenant();
            $tenant->id = $id;
            $this->app->instance(config('multitenancy.current_tenant_container_key'), $tenant);
            $this->assertSame(['tenant', 'demo_'.$id], $guard->handle(Request::create('http://demo.localhost'), $read));
        }
    }

    private function assertBlocked(Request $request, int $status): void
    {
        try {
            (new DemoGuard())->handle($request, fn () => $this->fail('Expected a blocked request'));
        } catch (HttpException $e) {
            $this->assertSame($status, $e->getStatusCode());
        }
    }
}
