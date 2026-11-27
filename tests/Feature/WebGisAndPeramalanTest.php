<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WebGisAndPeramalanTest extends TestCase
{
    protected User $adminUser;

    protected User $surveyorUser;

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
                $table->string('status')->default('aktif');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('batches')) {
            Schema::create('batches', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->integer('year');
                $table->string('period')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('is_active')->default(true);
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
                $table->string('petugas_magang_id')->nullable();
                $table->string('petugas_magang_name')->nullable();
                $table->string('petugas_magang_nim')->nullable();
                $table->string('status_survey')->default('belum_survey');
                $table->text('foto_usaha_url')->nullable();
                $table->string('lokasi_gps')->nullable();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->text('catatan_verifikasi')->nullable();
                $table->dateTime('verified_at')->nullable();
                $table->string('verified_by_name')->nullable();
                $table->timestamps();
            });
        }

        $this->adminUser = User::firstOrCreate(
            ['username' => 'test_admin_webgis'],
            [
                'id' => 'usr-test-admin-webgis',
                'fullname' => 'Test Administrator',
                'password' => bcrypt('password123'),
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        $this->surveyorUser = User::firstOrCreate(
            ['username' => 'test_surveyor_webgis'],
            [
                'id' => 'usr-test-surveyor-webgis',
                'fullname' => 'Test Surveyor',
                'password' => bcrypt('password123'),
                'role' => 'magang',
                'status' => 'aktif',
            ]
        );

        // Insert sample UMKM
        DB::table('umkm')->insertOrIgnore([
            [
                'id' => 'umkm-test-1',
                'batch_id' => 'batch-2026-1',
                'tahun_data' => 2026,
                'nama_usaha' => 'Warung Makmur',
                'nama_pemilik' => 'Budi Santoso',
                'kategori' => 'Makanan dan Minuman',
                'alamat_usaha' => 'Jl. Rungkut 1',
                'kelurahan_usaha' => 'KALIRUNGKUT',
                'kecamatan_usaha' => 'RUNGKUT',
                'omset_bulanan' => '5000000',
                'status_survey' => 'sudah_survey',
                'latitude' => -7.3204,
                'longitude' => 112.7745,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 'umkm-test-2',
                'batch_id' => 'batch-2026-1',
                'tahun_data' => 2026,
                'nama_usaha' => 'Toko Barokah',
                'nama_pemilik' => 'Siti Aminah',
                'kategori' => 'Perdagangan',
                'alamat_usaha' => 'Jl. Mulyorejo 2',
                'kelurahan_usaha' => 'MULYOREJO',
                'kecamatan_usaha' => 'MULYOREJO',
                'omset_bulanan' => '8000000',
                'status_survey' => 'belum_survey',
                'latitude' => -7.2635,
                'longitude' => 112.7845,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function test_admin_can_access_webgis_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.peta'));
        $response->assertStatus(200);
        $response->assertSee('Peta Persebaran UMKM');
        $response->assertSee('leaflet');
    }

    public function test_webgis_api_returns_json_points(): void
    {
        $response = $this->actingAs($this->adminUser)->getJson(route('admin.peta.data', ['tahun_data' => 2026, 'limit' => 10]));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'total',
            'data' => [
                '*' => [
                    'id',
                    'nama',
                    'kategori',
                    'alamat',
                    'kelurahan',
                    'kecamatan',
                    'omset',
                    'omset_fmt',
                    'tahun',
                    'status',
                    'lat',
                    'lng',
                ],
            ],
        ]);
    }

    public function test_admin_can_access_peramalan_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.peramalan'));
        $response->assertStatus(200);
        $response->assertSee('Peramalan Omzet UMKM');
    }

    public function test_admin_can_run_simulation_peramalan(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.peramalan', ['simulasi' => 1]));
        $response->assertStatus(200);
        $response->assertSee('Persamaan Regresi Linier');
        $response->assertSee('Nilai Evaluasi Akurasi (MAPE)');
        $response->assertSee('Grafik Tren Omzet');
        $response->assertSee('Proyeksi Omzet per Wilayah Kecamatan');
    }

    public function test_admin_can_access_import_page_and_download_template(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.import'));
        $response->assertStatus(200);
        $response->assertSee('Impor Data UMKM');

        $downloadResponse = $this->actingAs($this->adminUser)->get(route('admin.import.template'));
        $downloadResponse->assertStatus(200);
        $this->assertTrue(str_contains((string) $downloadResponse->headers->get('content-disposition'), 'template_data_umkm.csv'));
    }

    public function test_surveyor_can_access_webgis_page(): void
    {
        $response = $this->actingAs($this->surveyorUser)->get(route('surveyor.peta'));
        $response->assertStatus(200);
        $response->assertSee('Peta Persebaran UMKM');
    }
}
