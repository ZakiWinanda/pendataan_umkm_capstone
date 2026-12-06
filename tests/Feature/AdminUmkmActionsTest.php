<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminUmkmActionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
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
                $table->string('batch_id')->nullable();
                $table->integer('tahun_data')->default(2026);
                $table->string('nama_usaha');
                $table->string('jenis_produk')->nullable();
                $table->string('kategori')->nullable();
                $table->string('status_usaha')->default('aktif');
                $table->integer('tahun_berdiri')->nullable();
                $table->string('nama_pemilik');
                $table->string('nik_pemilik')->nullable();
                $table->string('telepon')->nullable();
                $table->text('alamat_ktp')->nullable();
                $table->string('rt_ktp')->nullable();
                $table->string('rw_ktp')->nullable();
                $table->string('kelurahan_ktp')->nullable();
                $table->string('kecamatan_ktp')->nullable();
                $table->string('kota_ktp')->nullable();
                $table->boolean('is_alamat_usaha_sama_ktp')->default(true);
                $table->text('alamat_usaha')->nullable();
                $table->string('rt_usaha')->nullable();
                $table->string('rw_usaha')->nullable();
                $table->string('kelurahan_usaha')->nullable();
                $table->string('kecamatan_usaha')->nullable();
                $table->string('kota_usaha')->nullable();
                $table->string('omset_bulanan')->nullable();
                $table->string('jumlah_karyawan')->nullable();
                $table->unsignedBigInteger('petugas_magang_id')->nullable();
                $table->string('petugas_magang_name')->nullable();
                $table->string('petugas_magang_nim')->nullable();
                $table->string('status_survey')->default('belum_survey');
                $table->text('foto_usaha_url')->nullable();
                $table->string('lokasi_gps')->nullable();
                $table->text('catatan_verifikasi')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->string('verified_by_name')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('umkm_legalitas')) {
            Schema::create('umkm_legalitas', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('umkm_id');
                $table->string('jenis');
                $table->string('nomor');
                $table->date('tanggal_terbit')->nullable();
                $table->string('catatan')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('umkm_survey_results')) {
            Schema::create('umkm_survey_results', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('umkm_id');
                $table->unsignedBigInteger('surveyor_id')->nullable();
                $table->string('surveyor_name')->nullable();
                $table->date('survey_date')->nullable();
                $table->integer('skor_kesiapan_digital')->default(0);
                $table->boolean('digital_google_maps')->default(false);
                $table->boolean('digital_media_sosial')->default(false);
                $table->boolean('digital_marketplace')->default(false);
                $table->boolean('digital_qris')->default(false);
                $table->boolean('digital_pembukuan')->default(false);
                $table->boolean('digital_website')->default(false);
                $table->string('sistem_pembukuan')->nullable();
                $table->text('kebutuhan_pendampingan')->nullable();
                $table->text('kendala_utama')->nullable();
                $table->text('potensi_pengembangan')->nullable();
                $table->timestamp('submitted_at')->nullable();
            });
        }

        DB::table('umkm')->truncate();
        DB::table('umkm')->insert([
            'id' => 'UMKM-TEST-01',
            'nama_usaha' => 'Toko Barokah Jaya',
            'jenis_produk' => 'Makanan Ringan',
            'kategori' => 'Kuliner',
            'status_usaha' => 'aktif',
            'nama_pemilik' => 'Ahmad Dahlan',
            'nik_pemilik' => '3578012345678901',
            'alamat_ktp' => 'Jl. Rungkut Madya No. 1',
            'kecamatan_ktp' => 'RUNGKUT',
            'kota_ktp' => 'SURABAYA',
            'is_alamat_usaha_sama_ktp' => true,
            'status_survey' => 'belum_survey',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function getAdminUser(): User
    {
        return User::firstOrCreate(
            ['username' => 'admin_test'],
            [
                'role' => 'admin',
                'fullname' => 'Administrator',
                'password' => bcrypt('password'),
            ]
        );
    }

    protected function getSurveyorUser(): User
    {
        return User::firstOrCreate(
            ['username' => 'surveyor_test'],
            [
                'role' => 'magang',
                'fullname' => 'Surveyor Lapangan',
                'password' => bcrypt('password'),
            ]
        );
    }

    public function test_admin_umkm_index_shows_lihat_and_edit_action_buttons(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.umkm'));

        $response->assertStatus(200);
        $response->assertSee('Aksi');
        $response->assertSee('Lihat');
        $response->assertSee('Edit');
        $response->assertSee(route('admin.umkm.show', 'UMKM-TEST-01'));
        $response->assertSee(route('admin.umkm.edit', 'UMKM-TEST-01'));
    }

    public function test_admin_can_view_umkm_detail(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.umkm.show', 'UMKM-TEST-01'));

        $response->assertStatus(200);
        $response->assertSee('Detail Data UMKM');
        $response->assertSee('Toko Barokah Jaya');
        $response->assertSee('Ahmad Dahlan');
        $response->assertSee('3578012345678901');
    }

    public function test_admin_can_view_umkm_edit_form(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.umkm.edit', 'UMKM-TEST-01'));

        $response->assertStatus(200);
        $response->assertSee('Edit Data UMKM');
        $response->assertSee('Toko Barokah Jaya');
        $response->assertSee('Simpan Perubahan');
    }

    public function test_admin_can_update_umkm_data(): void
    {
        $admin = $this->getAdminUser();

        $updateData = [
            'nama_usaha' => 'Toko Barokah Jaya Updated',
            'jenis_produk' => 'Aneka Snack Tradisional',
            'kategori' => 'Kuliner',
            'status_usaha' => 'aktif',
            'nama_pemilik' => 'Ahmad Dahlan S.E.',
            'nik_pemilik' => '3578012345678901',
            'alamat_ktp' => 'Jl. Rungkut Industri No. 10',
            'kecamatan_ktp' => 'RUNGKUT',
            'kota_ktp' => 'SURABAYA',
            'is_alamat_usaha_sama_ktp' => 1,
            'status_survey' => 'sudah_survey',
            'action' => 'complete',
        ];

        $response = $this->actingAs($admin)->put(route('admin.umkm.update', 'UMKM-TEST-01'), $updateData);

        $response->assertRedirect(route('admin.umkm'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('umkm', [
            'id' => 'UMKM-TEST-01',
            'nama_usaha' => 'Toko Barokah Jaya Updated',
            'nama_pemilik' => 'Ahmad Dahlan S.E.',
            'status_survey' => 'sudah_survey',
        ]);
    }

    public function test_surveyor_cannot_access_admin_umkm_show_or_edit(): void
    {
        $surveyor = $this->getSurveyorUser();

        $this->actingAs($surveyor)->get(route('admin.umkm'))->assertStatus(403);
        $this->actingAs($surveyor)->get(route('admin.umkm.show', 'UMKM-TEST-01'))->assertStatus(403);
        $this->actingAs($surveyor)->get(route('admin.umkm.edit', 'UMKM-TEST-01'))->assertStatus(403);
    }
}
