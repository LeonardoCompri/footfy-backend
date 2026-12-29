<?php

namespace Tests\Feature;

use App\Http\Controllers\OrganizationController;
use App\Services\OrganizationService;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\AssertsServerErrorIsLogged;
use Tests\TestCase;

class OrganizationControllerErrorLogTest extends TestCase
{
    use AssertsServerErrorIsLogged, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $this->seed([PermissionSeeder::class, RoleSeeder::class]);
    }

    #[DataProvider('failingRoutes')]
    public function test_logs_unexpected_error_and_returns_500(string $method, string $uri, string $serviceMethod, string $action, array $payload = []): void
    {
        $this->assertFailingRouteIsLogged(OrganizationController::class.'@'.$action, $method, $uri, OrganizationService::class, $serviceMethod, $payload);
    }

    public static function failingRoutes(): array
    {
        return [
            'index' => ['GET', '/api/organizations', 'index', 'index'],
            'store' => ['POST', '/api/organizations', 'store', 'store', ['name' => 'Federação']],
            'update' => ['PUT', '/api/organizations/1', 'update', 'update', ['name' => 'Federação Nova']],
        ];
    }
}
