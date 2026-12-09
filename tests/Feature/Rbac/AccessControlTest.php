<?php

namespace Tests\Feature\Rbac;

use App\Support\Rbac;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_module_action_permissions_and_default_roles(): void
    {
        $this->assertSame(count(Rbac::permissions()), Permission::count());
        $this->assertDatabaseHas('permissions', ['name' => 'patient.create']);
        $this->assertDatabaseHas('permissions', ['name' => 'medical-record.update']);
        $this->assertDatabaseMissing('permissions', ['name' => 'dashboard.delete']);
        $this->assertDatabaseCount('roles', 4);
    }

    public function test_wildcard_pattern_expands_to_every_action_of_the_module(): void
    {
        $this->assertSame(
            ['patient.view', 'patient.create', 'patient.update', 'patient.delete'],
            Rbac::expand(['patient.*']),
        );
    }

    public function test_super_admin_passes_every_permission_check(): void
    {
        $user = $this->userWithRole('super-admin');

        foreach (Rbac::permissions() as $permission) {
            $this->assertTrue($user->can($permission), $permission);
        }
    }

    /**
     * @return array<string, array{string, string, int}>
     */
    public static function pageAccess(): array
    {
        return [
            'admin membuka pasien' => ['admin', 'patients.index', 200],
            'admin membuka form kunjungan' => ['admin', 'visits.create', 200],
            'admin dilarang membuka rekam medis' => ['admin', 'medical-records.index', 403],
            'admin dilarang membuka pengguna' => ['admin', 'users.index', 403],
            'dokter membuka form rekam medis' => ['dokter', 'medical-records.create', 200],
            'dokter dilarang menambah pasien' => ['dokter', 'patients.create', 403],
            'dokter dilarang membuka role' => ['dokter', 'roles.index', 403],
            'perekam medis membuka diagnosa' => ['perekam-medis', 'diagnoses.create', 200],
            'perekam medis dilarang mendaftarkan kunjungan' => ['perekam-medis', 'visits.create', 403],
        ];
    }

    #[DataProvider('pageAccess')]
    public function test_page_access_follows_role_permissions(string $role, string $route, int $status): void
    {
        $this->actingAs($this->userWithRole($role))
            ->get(route($route))
            ->assertStatus($status);
    }

    public function test_sidebar_only_lists_menus_the_user_may_open(): void
    {
        $this->actingAs($this->userWithRole('dokter'))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('medical-records.index'))
            ->assertDontSee(route('users.index'))
            ->assertDontSee(route('roles.index'));
    }
}
