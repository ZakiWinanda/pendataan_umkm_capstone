<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class GeocodingService
{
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
}
