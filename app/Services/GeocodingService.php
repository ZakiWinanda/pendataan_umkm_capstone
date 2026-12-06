<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class GeocodingService
{
    /**
     * Batas kotak wilayah Kota Surabaya.
     *
     * @var array{lat_min: float, lat_max: float, lng_min: float, lng_max: float}
     */
    protected const BATAS_SURABAYA = [
        'lat_min' => -7.45,
        'lat_max' => -7.15,
        'lng_min' => 112.55,
        'lng_max' => 112.90,
    ];

    /**
     * Peringkat tempat Nominatim paling rendah yang dianggap tepat (26 = level jalan, 30 = bangunan).
     */
    protected const PERINGKAT_MINIMAL_JALAN = 26;

    /**
     * Koordinat referensi kelurahan dan kecamatan di Surabaya.
     *
     * @var array<string, array{lat: float, lng: float}>
     */
    protected array $surabayaCentroids = [
        // GUNUNG ANYAR
        'GUNUNG ANYAR::GUNUNG ANYAR' => ['lat' => -7.3364, 'lng' => 112.7885],
        'GUNUNG ANYAR::RUNGKUT MENANGGAL' => ['lat' => -7.3347, 'lng' => 112.7758],
        'GUNUNG ANYAR::GUNUNG ANYAR TAMBAK' => ['lat' => -7.3326, 'lng' => 112.8124],
        'GUNUNG ANYAR::RUNGKUT TENGAH' => ['lat' => -7.3275, 'lng' => 112.7725],
        'GUNUNG ANYAR' => ['lat' => -7.3328, 'lng' => 112.7873],

        // RUNGKUT
        'RUNGKUT::MEDOKAN AYU' => ['lat' => -7.3188, 'lng' => 112.7986],
        'RUNGKUT::WONOREJO' => ['lat' => -7.3056, 'lng' => 112.7932],
        'RUNGKUT::KALIRUNGKUT' => ['lat' => -7.3204, 'lng' => 112.7745],
        'RUNGKUT::KEDUNG BARUK' => ['lat' => -7.3112, 'lng' => 112.7712],
        'RUNGKUT::PENJARINGAN SARI' => ['lat' => -7.3160, 'lng' => 112.7842],
        'RUNGKUT::PENJARINGANSARI' => ['lat' => -7.3160, 'lng' => 112.7842],
        'RUNGKUT::RUNGKUT KIDUL' => ['lat' => -7.3298, 'lng' => 112.7668],
        'RUNGKUT::WONOREJO RUNGKUT' => ['lat' => -7.3056, 'lng' => 112.7932],
        'RUNGKUT' => ['lat' => -7.3170, 'lng' => 112.7814],

        // MULYOREJO
        'MULYOREJO::KALISARI' => ['lat' => -7.2642, 'lng' => 112.7981],
        'MULYOREJO::MULYOREJO' => ['lat' => -7.2635, 'lng' => 112.7845],
        'MULYOREJO::DUKUH SUTOREJO' => ['lat' => -7.2582, 'lng' => 112.7924],
        'MULYOREJO::MANYAR SABRANGAN' => ['lat' => -7.2755, 'lng' => 112.7715],
        'MULYOREJO::KALIJUDAN' => ['lat' => -7.2561, 'lng' => 112.7794],
        'MULYOREJO::KEJAWAN PUTIH TAMBAK' => ['lat' => -7.2678, 'lng' => 112.8152],
        'MULYOREJO' => ['lat' => -7.2642, 'lng' => 112.7902],

        // WONOCOLO
        'WONOCOLO::JEMUR WONOSARI' => ['lat' => -7.3175, 'lng' => 112.7412],
        'WONOCOLO::SIDOSERMO' => ['lat' => -7.3068, 'lng' => 112.7485],
        'WONOCOLO::BENDUL MERISI' => ['lat' => -7.3025, 'lng' => 112.7410],
        'WONOCOLO::MARGOREJO' => ['lat' => -7.3121, 'lng' => 112.7352],
        'WONOCOLO::SIWALANKERTO' => ['lat' => -7.3385, 'lng' => 112.7364],
        'WONOCOLO' => ['lat' => -7.3155, 'lng' => 112.7405],

        // WONOKROMO
        'WONOKROMO::NGAGELREJO' => ['lat' => -7.2942, 'lng' => 112.7465],
        'WONOKROMO' => ['lat' => -7.3005, 'lng' => 112.7385],

        // SUKOLILO
        'SUKOLILO::SEMOLOWARU' => ['lat' => -7.2952, 'lng' => 112.7761],
        'SUKOLILO' => ['lat' => -7.2885, 'lng' => 112.7865],

        // SURABAYA PUSAT / DEFAULT
        'SURABAYA' => ['lat' => -7.2575, 'lng' => 112.7521],
    ];

    /**
     * Dapatkan titik koordinat referensi berdasarkan kecamatan dan kelurahan di Surabaya.
     *
     * @return array{lat: float, lng: float}
     */
    public function getCoordinates(?string $kecamatan, ?string $kelurahan, ?string $uniqueSeed = null): array
    {
        $kec = strtoupper(trim((string) $kecamatan));
        $kel = strtoupper(trim((string) $kelurahan));

        $lookupKey = "{$kec}::{$kel}";
        $base = $this->surabayaCentroids[$lookupKey]
            ?? $this->surabayaCentroids[$kec]
            ?? $this->surabayaCentroids['SURABAYA'];

        // Jitter deterministik sekitar 100 - 300 meter agar tidak bertumpuk persis di 1 titik
        if ($uniqueSeed !== null && $uniqueSeed !== '') {
            $hash = crc32($uniqueSeed);
            $jitterLat = (($hash % 200) - 100) / 30000.0; // ~ +/- 0.003 derajat
            $jitterLng = ((($hash >> 8) % 200) - 100) / 30000.0;

            return [
                'lat' => round($base['lat'] + $jitterLat, 6),
                'lng' => round($base['lng'] + $jitterLng, 6),
            ];
        }

        return $base;
    }

    /**
     * Mengisi otomatis koordinat bagi data UMKM yang belum memiliki koordinat.
     */
    public function populateMissingCoordinates(): int
    {
        $records = DB::table('umkm')
            ->where(function ($q) {
                $q->whereNull('latitude')
                    ->orWhereNull('longitude')
                    ->orWhere('latitude', 0)
                    ->orWhere('longitude', 0);
            })
            ->select('id', 'kecamatan_usaha', 'kelurahan_usaha', 'lokasi_gps')
            ->limit(15000)
            ->get();

        $updatedCount = 0;

        foreach ($records as $item) {
            $coords = null;

            // Jika ada nilai teks lokasi_gps (misal "-7.2575, 112.7521"), parse terlebih dahulu
            if (! empty($item->lokasi_gps) && str_contains($item->lokasi_gps, ',')) {
                $parts = explode(',', $item->lokasi_gps);
                if (count($parts) >= 2 && is_numeric(trim($parts[0])) && is_numeric(trim($parts[1]))) {
                    $lat = (float) trim($parts[0]);
                    $lng = (float) trim($parts[1]);
                    // Pastikan berada di dalam wilayah Jawa Timur / Surabaya
                    if ($lat >= -7.45 && $lat <= -7.15 && $lng >= 112.55 && $lng <= 112.90) {
                        $coords = ['lat' => $lat, 'lng' => $lng];
                    }
                }
            }

            // Jika belum ada koordinat valid, generate berdasarkan kelurahan & kecamatan
            if ($coords === null) {
                $coords = $this->getCoordinates($item->kecamatan_usaha, $item->kelurahan_usaha, $item->id);
            }

            $gpsStr = "{$coords['lat']}, {$coords['lng']}";

            DB::table('umkm')
                ->where('id', $item->id)
                ->update([
                    'latitude' => $coords['lat'],
                    'longitude' => $coords['lng'],
                    'lokasi_gps' => $gpsStr,
                ]);

            $updatedCount++;
        }

        return $updatedCount;
    }

    /**
     * Menentukan koordinat UMKM dari alamat usahanya. Jika alamat tidak ditemukan atau tidak lolos
     * validasi, dipakai titik perkiraan kelurahan. Jika Nominatim tidak dapat dihubungi, titik
     * perkiraan dipakai sementara dengan sumber null agar diproses ulang oleh perintah umkm:geocode.
     *
     * @return array{lat: float, lng: float, sumber: string|null}
     */
    public function tentukanKoordinat(?string $alamat, ?string $kelurahan, ?string $kecamatan, string $uniqueSeed): array
    {
        try {
            $koordinatAlamat = $this->cariDariAlamat($alamat, $kecamatan, $kelurahan);
        } catch (RuntimeException $e) {
            Log::warning('Geocoding alamat UMKM ditunda: '.$e->getMessage(), ['umkm_id' => $uniqueSeed]);

            return [...$this->getCoordinates($kecamatan, $kelurahan, $uniqueSeed), 'sumber' => null];
        }

        if ($koordinatAlamat !== null) {
            return [...$koordinatAlamat, 'sumber' => 'alamat'];
        }

        return [...$this->getCoordinates($kecamatan, $kelurahan, $uniqueSeed), 'sumber' => 'perkiraan'];
    }

    /**
     * Mencari koordinat dari teks alamat melalui Nominatim OpenStreetMap.
     * Mengembalikan null jika alamat tidak ditemukan atau hasilnya tidak lolos validasi.
     *
     * @return array{lat: float, lng: float}|null
     *
     * @throws RuntimeException
     */
    public function cariDariAlamat(?string $alamat, ?string $kecamatan, ?string $kelurahan = null): ?array
    {
        $kecamatanBersih = $this->bersihkanWilayah($kecamatan);
        $kelurahanBersih = $this->bersihkanWilayah($kelurahan);
        $alamatBersih = $this->pisahkanNamaWilayah($this->bersihkanAlamat($alamat), [$kelurahanBersih, $kecamatanBersih]);

        if ($alamatBersih === '') {
            return null;
        }

        $daftarPencarian = [$this->gabungkanPencarian($alamatBersih, $kecamatanBersih)];
        $namaJalan = $this->ambilNamaJalan($alamatBersih);

        if ($namaJalan !== '') {
            $daftarPencarian[] = $this->gabungkanPencarian($namaJalan, '');
            $namaDasar = $this->ambilNamaDasar($namaJalan);

            if ($namaDasar !== '') {
                $daftarPencarian[] = $this->gabungkanPencarian('Jalan '.$namaDasar, '');
            }
        }

        foreach (array_unique($daftarPencarian) as $teksPencarian) {
            foreach ($this->kirimKeNominatim($teksPencarian) as $hasil) {
                if ($this->lolosValidasi($hasil, $kecamatanBersih)) {
                    return [
                        'lat' => round((float) $hasil['lat'], 6),
                        'lng' => round((float) $hasil['lon'], 6),
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Menghitung koordinat baru hanya jika alamat usaha, kelurahan, atau kecamatan berubah.
     *
     * @param  array<string, mixed>  $dataBaru
     * @return array{latitude: float, longitude: float, sumber_koordinat: string|null}|null
     */
    public function koordinatJikaAlamatBerubah(object $umkmLama, array $dataBaru): ?array
    {
        $kolomAlamat = ['alamat_usaha', 'kelurahan_usaha', 'kecamatan_usaha'];
        $nilaiBaru = [];
        $alamatBerubah = false;

        foreach ($kolomAlamat as $kolom) {
            $nilaiLama = $umkmLama->{$kolom} ?? null;
            $nilaiBaru[$kolom] = array_key_exists($kolom, $dataBaru) ? $dataBaru[$kolom] : $nilaiLama;

            if ($this->samakanTeks($nilaiBaru[$kolom]) !== $this->samakanTeks($nilaiLama)) {
                $alamatBerubah = true;
            }
        }

        if (! $alamatBerubah) {
            return null;
        }

        $koordinat = $this->tentukanKoordinat(
            $nilaiBaru['alamat_usaha'],
            $nilaiBaru['kelurahan_usaha'],
            $nilaiBaru['kecamatan_usaha'],
            (string) $umkmLama->id
        );

        return [
            'latitude' => $koordinat['lat'],
            'longitude' => $koordinat['lng'],
            'sumber_koordinat' => $koordinat['sumber'],
        ];
    }

    public function beradaDiSurabaya(float $lat, float $lng): bool
    {
        return $lat >= self::BATAS_SURABAYA['lat_min']
            && $lat <= self::BATAS_SURABAYA['lat_max']
            && $lng >= self::BATAS_SURABAYA['lng_min']
            && $lng <= self::BATAS_SURABAYA['lng_max'];
    }

    /**
     * Mengirim satu pencarian ke Nominatim dengan jeda minimal antarpermintaan
     * (berlaku untuk seluruh aplikasi, sesuai aturan pemakaian Nominatim).
     *
     * @return list<array<string, mixed>>
     *
     * @throws RuntimeException
     */
    protected function kirimKeNominatim(string $teksPencarian): array
    {
        $parameter = array_filter([
            'q' => $teksPencarian,
            'format' => 'jsonv2',
            'addressdetails' => 1,
            'limit' => 3,
            'countrycodes' => 'id',
            'viewbox' => implode(',', [
                self::BATAS_SURABAYA['lng_min'],
                self::BATAS_SURABAYA['lat_max'],
                self::BATAS_SURABAYA['lng_max'],
                self::BATAS_SURABAYA['lat_min'],
            ]),
            'bounded' => 1,
            'accept-language' => 'id',
            'email' => config('services.nominatim.email'),
        ], fn ($nilai): bool => $nilai !== null && $nilai !== '');

        try {
            /** @var Response $response */
            $response = Cache::lock('nominatim-permintaan', 30)->block(60, function () use ($parameter): Response {
                $this->tungguJedaPermintaan();

                try {
                    return Http::withHeaders(['User-Agent' => (string) config('services.nominatim.user_agent')])
                        ->acceptJson()
                        ->timeout(20)
                        ->get(rtrim((string) config('services.nominatim.url'), '/').'/search', $parameter);
                } finally {
                    Cache::put('nominatim-permintaan-terakhir', microtime(true), 60);
                }
            });
        } catch (Throwable $e) {
            throw new RuntimeException('Layanan Nominatim tidak dapat dihubungi: '.$e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            throw new RuntimeException('Layanan Nominatim menolak permintaan (HTTP '.$response->status().').');
        }

        $hasil = $response->json();

        return is_array($hasil) ? array_values(array_filter($hasil, 'is_array')) : [];
    }

    protected function tungguJedaPermintaan(): void
    {
        $waktuTerakhir = (float) Cache::get('nominatim-permintaan-terakhir', 0);
        $sisaJeda = $waktuTerakhir + (float) config('services.nominatim.jeda_detik', 1.1) - microtime(true);

        if ($sisaJeda > 0) {
            usleep((int) ceil($sisaJeda * 1_000_000));
        }
    }

    /**
     * Hasil dianggap benar jika minimal level jalan, berada di Surabaya,
     * dan nama kecamatannya sama dengan data UMKM (bila kecamatan diketahui).
     *
     * @param  array<string, mixed>  $hasil
     */
    protected function lolosValidasi(array $hasil, string $kecamatan): bool
    {
        if (! isset($hasil['lat'], $hasil['lon'])) {
            return false;
        }

        if ((int) ($hasil['place_rank'] ?? 0) < self::PERINGKAT_MINIMAL_JALAN) {
            return false;
        }

        if (! $this->beradaDiSurabaya((float) $hasil['lat'], (float) $hasil['lon'])) {
            return false;
        }

        if ($kecamatan !== '' && ! $this->kecamatanCocok($hasil, $kecamatan)) {
            return false;
        }

        return true;
    }

    /**
     * Kecamatan dianggap cocok jika namanya muncul di alamat hasil Nominatim,
     * atau titiknya tidak lebih dari 3,5 km dari titik tengah kecamatan tersebut.
     *
     * @param  array<string, mixed>  $hasil
     */
    protected function kecamatanCocok(array $hasil, string $kecamatan): bool
    {
        if (str_contains($this->kunciTeks((string) ($hasil['display_name'] ?? '')), $this->kunciTeks($kecamatan))) {
            return true;
        }

        $titikTengah = $this->surabayaCentroids[strtoupper($kecamatan)] ?? null;

        if ($titikTengah === null) {
            return false;
        }

        return $this->jarakKm((float) $hasil['lat'], (float) $hasil['lon'], $titikTengah['lat'], $titikTengah['lng']) <= 3.5;
    }

    protected function jarakKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    protected function bersihkanAlamat(?string $alamat): string
    {
        $teks = trim((string) $alamat);
        $teks = (string) preg_replace('/\bRT\.?\s*[\/.]?\s*RW\.?\s*[\d\s\/.\-]*/i', ' ', $teks);
        $teks = (string) preg_replace('/\b(RT|RW)\.?\s*\d+/i', ' ', $teks);
        $teks = (string) preg_replace('/\b(KOTA\s+)?SURABAYA\b|\bJAWA\s+TIMUR\b|\bINDONESIA\b|\b6\d{4}\b|\bSBY\b\.?/i', ' ', $teks);
        $teks = (string) preg_replace('/\b(KELURAHAN|KECAMATAN|DESA)\b\.?\s*|\b(KEL|KEC|DS)\.\s*/i', '', $teks);
        $teks = (string) preg_replace('/\b(JALAN|JLN?)\b\.?\s*/i', 'Jalan ', $teks);
        $teks = (string) preg_replace('/\b(GANG|GG)\b\.?\s*/i', 'Gang ', $teks);
        $teks = (string) preg_replace(
            ['/\b(SLT|SEL)\b\.?/i', '/\bUTR\b\.?/i', '/\bTMR\b\.?/i', '/\bBRT\b\.?/i', '/\bPERUM\b\.?/i'],
            ['Selatan', 'Utara', 'Timur', 'Barat', 'Perumahan'],
            $teks
        );
        $teks = (string) preg_replace('/\s*,[\s,]*/', ', ', $teks);
        $teks = (string) preg_replace('/\s+/', ' ', $teks);
        $teks = trim($teks, " ,.-/\t\n\r");

        return $teks === '-' ? '' : $teks;
    }

    protected function bersihkanWilayah(?string $wilayah): string
    {
        $teks = (string) preg_replace('/\b(KELURAHAN|KECAMATAN)\b\.?\s*|\b(KEL|KEC)\.\s*/i', '', trim((string) $wilayah));
        $teks = trim((string) preg_replace('/\s+/', ' ', $teks));

        return in_array(strtoupper($teks), ['', '-', 'SURABAYA', 'KOTA SURABAYA'], true) ? '' : $teks;
    }

    protected function ambilNamaJalan(string $alamat): string
    {
        $teks = trim(explode(',', trim((string) preg_replace('/\([^)]*\)/', '', $alamat)))[0]);

        if (preg_match('/(?<=\S)\s+(Jalan\b.*)$/i', $teks, $cocok)) {
            $teks = $cocok[1];
        }

        $teks = (string) preg_replace('/\b(NO|NOMOR)\b\.?\s*.*$/i', '', $teks);
        $teks = (string) preg_replace('/\b(BLOK|BLK|KAV|KAVLING)\b\.?\s*.*$/i', '', $teks);
        $teks = (string) preg_replace('/\s*\/.*$/', '', $teks);
        $teks = (string) preg_replace('/(?<=\S)\s+Gang\b.*$/i', '', trim($teks));
        $teks = (string) preg_replace('/(\s+\S*\d\S*)+$/', '', trim($teks));

        return trim($teks, ' ,.-/');
    }

    /**
     * Mengambil nama dasar jalan tanpa awalan (Jalan, Perumahan, Rusun) dan tanpa
     * nomor gang, angka romawi, atau kode blok di belakang. Contoh: SIDOSERMO 4 menjadi SIDOSERMO.
     */
    protected function ambilNamaDasar(string $namaJalan): string
    {
        $teks = (string) preg_replace('/^(Jalan|Perumahan|Rusunawa|Rusun|Komplek)\s+/i', '', $namaJalan);
        $teks = (string) preg_replace('/(\s+([IVXL]+|[A-Z]|[A-Z]{1,3}\.|-+|\S*\d\S*))+$/i', '', $teks);

        return trim($teks, ' ,.-/');
    }

    /**
     * Memisahkan nama kelurahan/kecamatan yang ditulis menempel, misalnya GUNUNGANYAR menjadi GUNUNG ANYAR.
     *
     * @param  array<int, string>  $daftarNama
     */
    protected function pisahkanNamaWilayah(string $alamat, array $daftarNama): string
    {
        foreach ($daftarNama as $nama) {
            if (! str_contains($nama, ' ')) {
                continue;
            }

            $namaMenempel = preg_quote(str_replace(' ', '', $nama), '/');
            $alamat = (string) preg_replace('/\b'.$namaMenempel.'\b/i', strtoupper($nama), $alamat);
        }

        return $alamat;
    }

    protected function gabungkanPencarian(string $alamat, string $kecamatan): string
    {
        return implode(', ', array_filter([$alamat, $kecamatan, 'Surabaya'], fn (string $bagian): bool => $bagian !== ''));
    }

    protected function samakanTeks(mixed $nilai): string
    {
        return strtoupper(trim((string) preg_replace('/\s+/', ' ', (string) $nilai)));
    }

    protected function kunciTeks(string $teks): string
    {
        return strtolower((string) preg_replace('/[^a-z0-9]/i', '', $teks));
    }
}