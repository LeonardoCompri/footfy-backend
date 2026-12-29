<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Championship;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrganizationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $this->seed([PermissionSeeder::class, RoleSeeder::class]);
    }

    private function authenticateAs(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        Sanctum::actingAs($user);

        return $user;
    }

    public function test_master_lists_organizations_by_name_with_championship_count(): void
    {
        $this->authenticateAs('master');
        $zeta = Organization::factory()->create(['name' => 'Zeta']);
        $alpha = Organization::factory()->create(['name' => 'Alpha']);
        Championship::factory()->count(2)->create(['organization_id' => $zeta->id]);

        $response = $this->getJson('/api/organizations');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $alpha->id)
            ->assertJsonPath('data.0.championships_count', 0)
            ->assertJsonPath('data.1.id', $zeta->id)
            ->assertJsonPath('data.1.championships_count', 2);
    }

    public function test_master_creates_an_organization_and_records_the_audit(): void
    {
        $master = $this->authenticateAs('master');

        $response = $this->postJson('/api/organizations', ['name' => 'Federação Paulista']);

        $response->assertCreated()->assertJsonPath('data.name', 'Federação Paulista');
        $organization = Organization::query()->sole();
        $log = AuditLog::query()->sole();
        $this->assertSame('organization.created', $log->action);
        $this->assertSame($master->id, $log->user_id);
        $this->assertSame(Organization::class, $log->auditable_type);
        $this->assertSame($organization->id, $log->auditable_id);
        $this->assertSame($organization->id, $log->organization_id);
        $this->assertNull($log->championship_id);
        $this->assertNull($log->league_id);
        $this->assertSame('Federação Paulista', $log->new_values['name']);
    }

    public function test_store_requires_a_name(): void
    {
        $this->authenticateAs('master');

        $this->postJson('/api/organizations', [])->assertStatus(422)->assertJsonValidationErrors(['name']);
        $this->assertDatabaseCount('organizations', 0);
    }

    public function test_master_renames_an_organization_and_records_the_diff(): void
    {
        $this->authenticateAs('master');
        $organization = Organization::factory()->create(['name' => 'Antiga']);

        $response = $this->putJson("/api/organizations/{$organization->id}", ['name' => 'Nova']);

        $response->assertOk()->assertJsonPath('data.name', 'Nova');
        $this->assertDatabaseHas('organizations', ['id' => $organization->id, 'name' => 'Nova']);
        $log = AuditLog::query()->sole();
        $this->assertSame('organization.updated', $log->action);
        $this->assertSame($organization->id, $log->organization_id);
        $this->assertSame(['name' => 'Antiga'], $log->old_values);
        $this->assertSame(['name' => 'Nova'], $log->new_values);
    }

    public function test_update_without_changes_records_nothing(): void
    {
        $this->authenticateAs('master');
        $organization = Organization::factory()->create(['name' => 'Mesma']);

        $this->putJson("/api/organizations/{$organization->id}", ['name' => 'Mesma'])->assertOk();

        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_update_of_an_unknown_organization_returns_422(): void
    {
        $this->authenticateAs('master');

        $this->putJson('/api/organizations/999', ['name' => 'Nova'])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Organização não encontrada!');
    }

    public static function forbiddenRoles(): array
    {
        return [
            'admin' => ['admin'],
            'coach' => ['coach'],
            'player' => ['player'],
        ];
    }

    #[DataProvider('forbiddenRoles')]
    public function test_other_roles_are_forbidden(string $role): void
    {
        $this->authenticateAs($role);
        $organization = Organization::factory()->create(['name' => 'Antiga']);

        $this->getJson('/api/organizations')->assertForbidden();
        $this->postJson('/api/organizations', ['name' => 'Nova'])->assertForbidden();
        $this->putJson("/api/organizations/{$organization->id}", ['name' => 'Nova'])->assertForbidden();
        $this->assertDatabaseHas('organizations', ['id' => $organization->id, 'name' => 'Antiga']);
        $this->assertDatabaseCount('organizations', 1);
    }
}
