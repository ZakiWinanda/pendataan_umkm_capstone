<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StatusSurveyFilterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('username')->unique();
                $table->string('role');
                $table->string('fullname')->nullable();
                $table->string('password');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('umkm')) {
            Schema::create('umkm', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('nama_usaha');
                $table->string('nama_pemilik');
                $table->string('petugas_magang_id')->nullable();
                $table->string('petugas_magang_name')->nullable();
                $table->string('kategori')->nullable();
                $table->string('alamat_usaha')->nullable();
                $table->string('omset_bulanan')->nullable();
                $table->string('kecamatan_usaha')->nullable();
                $table->string('status_survey')->default('belum_survey');
                $table->timestamps();
            });
        }

        DB::table('users')->delete();
        DB::table('umkm')->delete();

        $surveyor = $this->getSurveyorUser();

        DB::table('umkm')->insert([
            [
                'id' => 'UMKM-S1',
                'nama_usaha' => 'Usaha Sudah 1',
                'nama_pemilik' => 'Pemilik A',
                'petugas_magang_id' => $surveyor->id,
                'petugas_magang_name' => 'Surveyor Lapangan',
                'kategori' => 'Kuliner',
                'kecamatan_usaha' => 'RUNGKUT',
                'status_survey' => 'sudah_survey',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 'UMKM-B1',
                'nama_usaha' => 'Usaha Belum 1',
                'nama_pemilik' => 'Pemilik B',
                'petugas_magang_id' => $surveyor->id,
                'petugas_magang_name' => 'Surveyor Lapangan',
                'kategori' => 'Fashion',
                'kecamatan_usaha' => 'WONOKROMO',
                'status_survey' => 'belum_survey',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 'UMKM-P1',
                'nama_usaha' => 'Usaha Proses 1',
                'nama_pemilik' => 'Pemilik C',
                'petugas_magang_id' => $surveyor->id,
                'petugas_magang_name' => 'Surveyor Lapangan',
                'kategori' => 'Craft',
                'kecamatan_usaha' => 'SUKOLILO',
                'status_survey' => 'proses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    protected function getAdminUser(): User
    {
        return User::firstOrCreate(
            ['username' => 'admin_filter'],
            [
                'id' => 'usr-admin-filter',
                'role' => 'admin',
                'fullname' => 'Admin Filter',
                'password' => bcrypt('password'),
            ]
        );
    }

    protected function getSurveyorUser(): User
    {
        return User::firstOrCreate(
            ['username' => 'surveyor_filter'],
            [
                'id' => 'usr-surveyor-filter',
                'role' => 'magang',
                'fullname' => 'Surveyor Lapangan',
                'password' => bcrypt('password'),
            ]
        );
    }

    public function test_admin_can_filter_umkm_by_sudah_survey(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.umkm', ['status_survey' => 'sudah_survey']));

        $response->assertStatus(200);
        $response->assertSee('Usaha Sudah 1');
        $response->assertDontSee('Usaha Belum 1');
        $response->assertSee('Status: Sudah Disurvei');
    }

    public function test_admin_can_filter_umkm_by_belum_survey(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.umkm', ['status_survey' => 'belum_survey']));

        $response->assertStatus(200);
        $response->assertSee('Usaha Belum 1');
        $response->assertDontSee('Usaha Sudah 1');
        $response->assertSee('Status: Belum Disurvei');
    }

    public function test_surveyor_can_filter_umkm_by_sudah_survey(): void
    {
        $surveyor = $this->getSurveyorUser();

        $response = $this->actingAs($surveyor)->get(route('surveyor.dashboard', ['status_survey' => 'sudah_survey']));

        $response->assertStatus(200);
        $response->assertSee('Usaha Sudah 1');
        $response->assertDontSee('Usaha Belum 1');
        $response->assertSee('Status: Sudah Disurvei');
    }

    public function test_surveyor_can_filter_umkm_by_belum_survey(): void
    {
        $surveyor = $this->getSurveyorUser();

        $response = $this->actingAs($surveyor)->get(route('surveyor.dashboard', ['status_survey' => 'belum_survey']));

        $response->assertStatus(200);
        $response->assertSee('Usaha Belum 1');
        $response->assertDontSee('Usaha Sudah 1');
        $response->assertSee('Status: Belum Disurvei');
    }
}
