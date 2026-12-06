<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AkunManagementTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;
    private Role $kasirRole;
    private Akun $admin;
    private Akun $kasir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['nama_role' => 'Admin']);
        $this->kasirRole = Role::create(['nama_role' => 'Kasir']);

        $this->admin = Akun::create([
            'role_id' => $this->adminRole->id_role,
            'nama_lengkap' => 'Admin Utama',
            'email' => 'admin@test.local',
            'password' => 'password123',
            'telepon' => '081234567890',
            'status_aktif' => true,
        ]);

        $this->kasir = Akun::create([
            'role_id' => $this->kasirRole->id_role,
            'nama_lengkap' => 'Kasir Satu',
            'email' => 'kasir@test.local',
            'password' => 'password123',
            'telepon' => '081234567891',
            'status_aktif' => true,
        ]);
    }

    public function test_kasir_cannot_access_akun_management(): void
    {
        $this->actingAs($this->kasir)->get(route('akun.index'))->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_staff_account(): void
    {
        $this->actingAs($this->admin)
            ->post(route('akun.store'), [
                'role_id' => $this->kasirRole->id_role,
                'nama_lengkap' => 'Kasir Baru',
                'email' => 'kasir2@test.local',
                'telepon' => '081234567899',
                'password' => 'rahasia123',
                'status_aktif' => '1',
            ])
            ->assertRedirect(route('akun.index'));

        $created = Akun::where('email', 'kasir2@test.local')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        $this->actingAs($this->admin)
            ->put(route('akun.update', $created->id_akun), [
                'role_id' => $this->kasirRole->id_role,
                'nama_lengkap' => 'Kasir Nonaktif',
                'email' => 'kasir2@test.local',
                'telepon' => '081234567899',
                'password' => '',
            ])
            ->assertRedirect(route('akun.index'));

        $created->refresh();
        $this->assertFalse($created->status_aktif);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        $this->actingAs($this->admin)
            ->delete(route('akun.destroy', $created->id_akun))
            ->assertRedirect(route('akun.index'));

        $this->assertDatabaseMissing('akun', ['id_akun' => $created->id_akun]);
    }

    public function test_admin_cannot_delete_or_deactivate_self(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('akun.destroy', $this->admin->id_akun))
            ->assertRedirect(route('akun.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('akun', ['id_akun' => $this->admin->id_akun]);

        $this->actingAs($this->admin)
            ->put(route('akun.update', $this->admin->id_akun), [
                'role_id' => $this->kasirRole->id_role,
                'nama_lengkap' => 'Admin Utama',
                'email' => 'admin@test.local',
                'telepon' => '081234567890',
            ])
            ->assertSessionHas('error');

        $this->admin->refresh();
        $this->assertTrue($this->admin->status_aktif);
        $this->assertSame($this->adminRole->id_role, $this->admin->role_id);
    }

    public function test_inactive_account_cannot_login(): void
    {
        $this->kasir->update(['status_aktif' => false]);

        $this->post(route('login.proses'), [
            'email' => 'kasir@test.local',
            'password' => 'password123',
            'login_role' => 'kasir',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
