<?php

namespace App\Console\Commands;

use App\Services\GeocodingService;
use Illuminate\Console\Command;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class GeocodeAlamatUmkm extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'umkm:geocode
                            {--limit=0 : Jumlah alamat yang diproses, 0 berarti semua}
                            {--ulang : Proses ulang UMKM yang sebelumnya memakai titik perkiraan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengubah alamat usaha UMKM menjadi koordinat latitude dan longitude melalui Nominatim OpenStreetMap';

    /**
     * Execute the console command.
     */
    public function handle(GeocodingService $geocodingService): int
    {
        $batasAlamat = max(0, (int) $this->option('limit'));
        $sumberDiproses = $this->option('ulang') ? 'perkiraan' : null;

        $daftarAlamat = $this->umkmYangDiproses($sumberDiproses)
            ->select('alamat_usaha', 'kelurahan_usaha', 'kecamatan_usaha')
            ->distinct()
            ->when($batasAlamat > 0, fn(Builder $query) => $query->limit($batasAlamat))
            ->get();

        if ($daftarAlamat->isEmpty()) {
            $this->info('Tidak ada alamat UMKM yang perlu diproses.');

            return self::SUCCESS;
        }

        $this->info("Memproses {$daftarAlamat->count()} alamat UMKM (sekitar 1 alamat per detik)...");
        $this->output->progressStart($daftarAlamat->count());

        $jumlahDariAlamat = 0;
        $jumlahPerkiraan = 0;

        foreach ($daftarAlamat as $alamat) {
            try {
                $koordinatAlamat = $geocodingService->cariDariAlamat($alamat->alamat_usaha, $alamat->kecamatan_usaha, $alamat->kelurahan_usaha);
            } catch (RuntimeException $e) {
                $this->output->progressFinish();
                $this->error($e->getMessage());
                $this->warn('Proses dihentikan. Alamat yang sudah diproses tetap tersimpan, jalankan perintah ini lagi nanti.');
                $this->tampilkanRingkasan($jumlahDariAlamat, $jumlahPerkiraan);

                return self::FAILURE;
            }

            $umkmSatuAlamat = $this->umkmYangDiproses($sumberDiproses)
                ->where('alamat_usaha', $alamat->alamat_usaha)
                ->where('kelurahan_usaha', $alamat->kelurahan_usaha)
                ->where('kecamatan_usaha', $alamat->kecamatan_usaha)
                ->get(['id', 'kelurahan_usaha', 'kecamatan_usaha']);

            foreach ($umkmSatuAlamat as $umkm) {
                $koordinat = $koordinatAlamat
                    ?? $geocodingService->getCoordinates($umkm->kecamatan_usaha, $umkm->kelurahan_usaha, $umkm->id);

                DB::table('umkm')->where('id', $umkm->id)->update([
                    'latitude' => $koordinat['lat'],
                    'longitude' => $koordinat['lng'],
                    'sumber_koordinat' => $koordinatAlamat !== null ? 'alamat' : 'perkiraan',
                ]);
            }

            if ($koordinatAlamat !== null) {
                $jumlahDariAlamat += $umkmSatuAlamat->count();
            } else {
                $jumlahPerkiraan += $umkmSatuAlamat->count();
            }

            $this->output->progressAdvance();
        }

        $this->output->progressFinish();
        $this->tampilkanRingkasan($jumlahDariAlamat, $jumlahPerkiraan);

        return self::SUCCESS;
    }

    protected function umkmYangDiproses(?string $sumberKoordinat): Builder
    {
        return DB::table('umkm')->when(
            $sumberKoordinat === null,
            fn(Builder $query) => $query->whereNull('sumber_koordinat'),
            fn(Builder $query) => $query->where('sumber_koordinat', $sumberKoordinat)
        );
    }

    protected function tampilkanRingkasan(int $jumlahDariAlamat, int $jumlahPerkiraan): void
    {
        $this->table(['Keterangan', 'Jumlah UMKM'], [
            ['Titik dari alamat (proses ini)', $jumlahDariAlamat],
            ['Titik perkiraan kelurahan (proses ini)', $jumlahPerkiraan],
            ['Total titik dari alamat', DB::table('umkm')->where('sumber_koordinat', 'alamat')->count()],
            ['Total titik perkiraan', DB::table('umkm')->where('sumber_koordinat', 'perkiraan')->count()],
            ['Belum diproses', DB::table('umkm')->whereNull('sumber_koordinat')->count()],
        ]);
    }
}
