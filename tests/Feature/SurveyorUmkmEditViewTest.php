<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SurveyorUmkmEditViewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::fake(['nominatim.openstreetmap.org/*' => Http::response([], 200)]);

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
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->string('sumber_koordinat', 20)->nullable();
                $table->string('sumber_koordinat', 20)->nullable();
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
                $table->id();
                $table->string('umkm_id')->unique();
                $table->boolean('digital_google_maps')->default(false);
                $table->boolean('digital_media_sosial')->default(false);
                $table->boolean('digital_marketplace')->default(false);
                $table->boolean('digital_qris')->default(false);
                $table->boolean('digital_pembukuan')->default(false);
                $table->boolean('digital_website')->default(false);
                $table->string('sistem_pembukuan')->nullable();
                $table->string('kebutuhan_pendampingan')->nullable();
                $table->text('kendala_utama')->nullable();
                $table->text('potensi_pengembangan')->nullable();
                $table->timestamps();
            });
        }

        DB::table('umkm_legalitas')->delete();
        DB::table('umkm_survey_results')->delete();
        DB::table('umkm')->delete();
        DB::table('users')->delete();
    }

    private function createSurveyor(string $username = 'surveyor1'): User
    {
        return User::create([
            'username' => $username,
            'role' => 'surveyor',
            'fullname' => 'Petugas Lapangan 1',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_surveyor_edit_view_renders_with_harmonized_layout(): void
    {
        $surveyor = $this->createSurveyor();

        DB::table('umkm')->insert([
            'id' => 'UMKM-TEST-SVY-01',
            'nama_usaha' => 'Warung Pecel Enak',
            'jenis_produk' => 'Makanan Tradisional',
            'kategori' => 'Kuliner (Makanan & Minuman)',
            'nama_pemilik' => 'Ibu Siti',
            'nik_pemilik' => '3578012345678901',
            'telepon' => '08123456789',
            'alamat_ktp' => 'Jl. Rungkut Asri 1',
            'kecamatan_ktp' => 'RUNGKUT',
            'kota_ktp' => 'SURABAYA',
            'is_alamat_usaha_sama_ktp' => 1,
            'status_usaha' => 'aktif',
            'status_survey' => 'belum_survey',
            'petugas_magang_id' => $surveyor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($surveyor)->get(route('surveyor.edit', 'UMKM-TEST-SVY-01'));

        $response->assertStatus(200);
        $response->assertSee('Formulir Pemutakhiran Data UMKM');
        $response->assertSee('Status Operasional Usaha');
        $response->assertSee('Status Pemutakhiran Data');
        $response->assertSee('Data Sudah Lengkap (Selesai Update)');
        $response->assertSee('Simpan Sebagai Belum Update');
        $response->assertSee('Identitas Usaha');
        $response->assertSee('Identitas Pemilik');
        $response->assertSee('Alamat Domisili KTP');
        $response->assertSee('Alamat Lokasi Usaha');
        $response->assertSee('Dokumentasi Lapangan & Lokasi GPS', false);
        $response->assertSee('Legalitas Dokumen Usaha');
        $response->assertSee('Survey Kesiapan Digital');
        $response->assertSee('Simpan Pemutakhiran Data');
        $response->assertSee('cdn.tailwindcss.com');
    }

    public function test_surveyor_can_update_and_complete_survey(): void
    {
        $surveyor = $this->createSurveyor();

        DB::table('umkm')->insert([
            'id' => 'UMKM-TEST-SVY-02',
            'nama_usaha' => 'Bakso Mantap',
            'jenis_produk' => 'Bakso',
            'kategori' => 'Kuliner (Makanan & Minuman)',
            'nama_pemilik' => 'Pak Joko',
            'nik_pemilik' => '3578012345678902',
            'telepon' => '08123456788',
            'alamat_ktp' => 'Jl. Manyar 10',
            'kecamatan_ktp' => 'MULYOREJO',
            'kota_ktp' => 'SURABAYA',
            'is_alamat_usaha_sama_ktp' => 1,
            'status_usaha' => 'aktif',
            'status_survey' => 'belum_survey',
            'petugas_magang_id' => $surveyor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($surveyor)->put(route('surveyor.update', 'UMKM-TEST-SVY-02'), [
            'action' => 'complete',
            'nama_usaha' => 'Bakso Mantap Update',
            'jenis_produk' => 'Bakso Sapi Asli',
            'kategori' => 'Kuliner (Makanan & Minuman)',
            'status_usaha' => 'aktif',
            'nama_pemilik' => 'Pak Joko Santoso',
            'nik_pemilik' => '3578012345678902',
            'telepon' => '08123456788',
            'alamat_ktp' => 'Jl. Manyar 10',
            'kecamatan_ktp' => 'MULYOREJO',
            'kota_ktp' => 'SURABAYA',
            'is_alamat_usaha_sama_ktp' => '1',
            'status_survey' => 'sudah_survey',
        ]);

        $response->assertRedirect(route('surveyor.dashboard'));

        $this->assertDatabaseHas('umkm', [
            'id' => 'UMKM-TEST-SVY-02',
            'nama_usaha' => 'Bakso Mantap Update',
            'status_survey' => 'sudah_survey',
            'verified_by_name' => 'surveyor1',
        ]);
    }
}
