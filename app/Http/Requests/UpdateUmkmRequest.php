<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class UpdateUmkmRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            abort_unless(DB::table('umkm')
                ->where('id', $this->route('umkm'))
                ->exists(), 404);

            return true;
        }

        if (! $user->isSurveyor()) {
            return false;
        }

        abort_unless(DB::table('umkm')
            ->where('id', $this->route('umkm'))
            ->where('petugas_magang_id', $user->id)
            ->exists(), 404);

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'petugas_magang_id' => ['nullable', 'string', 'max:100'],
            'nama_usaha' => ['required', 'string', 'max:2000'],
            'jenis_produk' => ['required', 'string', 'max:10000'],
            'kategori' => ['required', 'string', 'in:Kuliner,Kuliner (Makanan & Minuman),Fashion,Craft,Jasa,Jasa & Service,Toko Kelontong,Toko Modern,Toko Lainnya,Mamin,Minuman,Catering,Toko Baju,Jasa Lainnya'],
            'status_usaha' => ['required', 'in:aktif,tidak_aktif'],
            'tahun_berdiri' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')],
            'nama_pemilik' => ['required', 'string', 'max:150'],
            'nik_pemilik' => ['required', 'string', 'regex:/^[0-9]{16}$/D'],
            'telepon' => ['nullable', 'string', 'max:25'],
            'alamat_ktp' => ['required', 'string', 'max:16000'],
            'rt_ktp' => ['nullable', 'string', 'max:5'],
            'rw_ktp' => ['nullable', 'string', 'max:5'],
            'kelurahan_ktp' => ['nullable', 'string', 'max:100'],
            'kecamatan_ktp' => ['required_if:is_alamat_usaha_sama_ktp,true', 'nullable', 'string', 'max:100'],
            'kota_ktp' => ['required_if:is_alamat_usaha_sama_ktp,true', 'nullable', 'string', 'max:100'],
            'is_alamat_usaha_sama_ktp' => ['required', 'boolean'],
            'alamat_usaha' => ['exclude_if:is_alamat_usaha_sama_ktp,true', 'required', 'string', 'max:16000'],
            'rt_usaha' => ['exclude_if:is_alamat_usaha_sama_ktp,true', 'nullable', 'string', 'max:5'],
            'rw_usaha' => ['exclude_if:is_alamat_usaha_sama_ktp,true', 'nullable', 'string', 'max:5'],
            'kelurahan_usaha' => ['exclude_if:is_alamat_usaha_sama_ktp,true', 'nullable', 'string', 'max:100'],
            'kecamatan_usaha' => ['exclude_if:is_alamat_usaha_sama_ktp,true', 'required', 'string', 'max:100'],
            'kota_usaha' => ['exclude_if:is_alamat_usaha_sama_ktp,true', 'required', 'string', 'max:100'],
            'omset_bulanan' => ['nullable', 'string', 'max:50'],
            'jumlah_karyawan' => ['nullable', 'string', 'max:20'],
            'foto_usaha_url' => ['nullable', 'string'],
            'lokasi_gps' => ['nullable', 'string', 'max:100'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:16000'],
            'status_survey' => ['required', 'in:belum_survey,proses,sudah_survey'],
            'action' => ['nullable', 'in:save,complete'],
            // Legalitas
            'legalitas' => ['nullable', 'array'],
            'legalitas.*.id' => ['nullable', 'string'],
            'legalitas.*.jenis' => ['required_with:legalitas.*.nomor', 'string', 'in:NIB,PIRT,Halal,HAKI / Merek,IUMK,P-IRT,Sertifikat Lainnya'],
            'legalitas.*.nomor' => ['required_with:legalitas.*.jenis', 'string', 'max:100'],
            'legalitas.*.tanggal_terbit' => ['nullable', 'date'],
            'legalitas.*.catatan' => ['nullable', 'string', 'max:255'],
            // Survey kesiapan digital
            'survey' => ['nullable', 'array'],
            'survey.digital_google_maps' => ['nullable', 'boolean'],
            'survey.digital_media_sosial' => ['nullable', 'boolean'],
            'survey.digital_marketplace' => ['nullable', 'boolean'],
            'survey.digital_qris' => ['nullable', 'boolean'],
            'survey.digital_pembukuan' => ['nullable', 'boolean'],
            'survey.digital_website' => ['nullable', 'boolean'],
            'survey.sistem_pembukuan' => ['nullable', 'string', 'in:Manual Buku,Excel/Spreadsheet,Aplikasi Digital,Belum Ada Pembukuan'],
            'survey.kebutuhan_pendampingan' => ['nullable', 'string', 'max:500'],
            'survey.kendala_utama' => ['nullable', 'string', 'max:2000'],
            'survey.potensi_pengembangan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi jika alamat usaha sama dengan KTP.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'in' => 'Pilihan :attribute tidak valid.',
            'boolean' => 'Pilihan :attribute tidak valid.',
            'nik_pemilik.regex' => 'NIK pemilik harus terdiri dari 16 digit angka.',
        ];
    }
}
