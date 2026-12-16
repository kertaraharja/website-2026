<?php

namespace App\Http\Controllers\Web;

use App\Enums\Agama;
use App\Enums\JenisIdentitas;
use App\Enums\JenisKelamin;
use App\Enums\Kewarganegaraan;
use App\Enums\PekerjaanSekarang;
use App\Enums\PendidikanTerakhir;
use App\Enums\PenghasilanRange;
use App\Enums\ProductType;
use App\Enums\StatusPerkawinan;
use App\Enums\StatusTempatTinggal;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Services\EFormService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class EFormController extends Controller
{
    // Usia minimal dianggap "usia kerja" di Indonesia — di bawah ini, field
    // pekerjaan & perusahaan otomatis opsional/dinonaktifkan, bukan lewat
    // alur KTP/wali terpisah (sudah diputuskan nggak jadi dipisah).
    private const WORKING_AGE_THRESHOLD = 17;

    public function __construct(private readonly EFormService $eFormService) {}

    public function create(Request $request)
    {
        $products = Cache::remember('eform.products', 3600, function () {
            return Product::active()->get();
        });

        $branches = Cache::remember('eform.branches', 3600, function () {
            return Branch::orderBy('name')->get();
        });

        $selectedProduct = $products->firstWhere('id', (int) $request->query('product_id'))
            ?? $products->first();

        return view('web.eform.create', compact('products', 'branches', 'selectedProduct'));
    }

    public function store(Request $request)
    {
        // Batas umur ditentukan per produk (flag allows_minor di CMS), bukan
        // dari jenis loan/saving — soalnya nggak semua simpanan buat anak
        // (mis. Simpel & Kotak Mas iya, Serbaguna & Simapan Bedas nggak).
        $product = Product::find($request->input('product_id'));
        $minAge = $product?->allows_minor ? 6 : 17;

        // Pemohon di bawah usia kerja belum bisa punya pekerjaan/perusahaan —
        // field terkait itu (termasuk "Pekerjaan Sekarang") jadi opsional dan
        // di-disable di form, dihitung otomatis dari Tanggal Lahir. Sama juga
        // berlaku untuk pemohon "Mahasiswa/Pelajar" yang manual pilih sendiri
        // (mis. pembuka Simpanan Pelajar yang usianya sudah di atas ambang ini).
        $applicantAge = $request->filled('tanggal_lahir')
            ? Carbon::parse($request->input('tanggal_lahir'))->age
            : null;
        $isUnderWorkingAge = $applicantAge !== null && $applicantAge < self::WORKING_AGE_THRESHOLD;

        $isPelajar = $isUnderWorkingAge || $request->input('occupation') === PekerjaanSekarang::MAHASISWA_PELAJAR->value;
        $jobRule = $isPelajar ? 'nullable' : 'required';
        $occupationRule = $isUnderWorkingAge ? 'nullable' : 'required';

        $validated = $request->validate([
            // Produk & cabang
            'type' => ['required', new Enum(ProductType::class)],
            'product_id' => [
                'required',
                Rule::exists('products', 'id')->where('type', $request->input('type')),
            ],
            'branch_id' => ['required', 'exists:branches,id'],

            // Data pribadi
            'kewarganegaraan' => ['required', new Enum(Kewarganegaraan::class)],
            'jenis_identitas' => ['required', new Enum(JenisIdentitas::class)],
            'nik' => ['required', 'string', 'max:16'],
            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:'.now()->subYears($minAge)->toDateString(),
            ],
            'full_name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'tempat_lahir' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'nama_ibu_kandung' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'jenis_kelamin' => ['required', new Enum(JenisKelamin::class)],
            'pendidikan_terakhir' => ['required', new Enum(PendidikanTerakhir::class)],
            'agama' => ['required', new Enum(Agama::class)],
            'status_perkawinan' => ['required', new Enum(StatusPerkawinan::class)],

            // Informasi kontak
            'address' => ['required', 'string'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
            'kode_pos' => ['required', 'string', 'max:10', 'regex:/^[0-9]+$/'],
            'status_tempat_tinggal' => ['required', new Enum(StatusTempatTinggal::class)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'email' => ['required', 'email', 'max:255'],

            // Data pekerjaan — opsional untuk pemohon di bawah usia kerja / Mahasiswa/Pelajar (lihat $jobRule)
            'occupation' => [$occupationRule, new Enum(PekerjaanSekarang::class)],
            'bidang_pekerjaan' => [$jobRule, 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'jabatan' => [$jobRule, 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'penghasilan_per_bulan' => $isPelajar ? ['nullable', new Enum(PenghasilanRange::class)] : ['required', new Enum(PenghasilanRange::class)],
            'tahun_mulai_kerja' => [$jobRule, 'integer', 'digits:4'],
            'nama_perusahaan' => [$jobRule, 'string', 'max:255'],
            'alamat_perusahaan' => [$jobRule, 'string', 'max:255'],
            'provinsi_perusahaan' => [$jobRule, 'string', 'max:255'],
            'kota_perusahaan' => [$jobRule, 'string', 'max:255'],
            'kecamatan_perusahaan' => [$jobRule, 'string', 'max:255'],
            'kelurahan_perusahaan' => [$jobRule, 'string', 'max:255'],
            'kode_pos_perusahaan' => [$jobRule, 'string', 'max:10', 'regex:/^[0-9]+$/'],

            // Persetujuan & lampiran
            'terms_accepted' => ['accepted'],
            'ktp_file' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'selfie_file' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'supporting_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:8192'],
        ], [
            'product_id.exists' => 'Produk yang dipilih tidak sesuai dengan jenis (Pinjaman/Simpanan) yang dipilih.',
            'tanggal_lahir.before_or_equal' => "Usia pemohon minimal {$minAge} tahun untuk jenis pengajuan ini.",
            'full_name.regex' => 'Nama Lengkap tidak boleh mengandung angka.',
            'tempat_lahir.regex' => 'Tempat Lahir tidak boleh mengandung angka.',
            'nama_ibu_kandung.regex' => 'Nama Ibu Kandung tidak boleh mengandung angka.',
            'bidang_pekerjaan.regex' => 'Bidang Pekerjaan tidak boleh mengandung angka.',
            'jabatan.regex' => 'Jabatan tidak boleh mengandung angka.',
            'kode_pos.regex' => 'Kode Pos hanya boleh berisi angka.',
            'kode_pos_perusahaan.regex' => 'Kode Pos hanya boleh berisi angka.',
            'phone.regex' => 'Telepon/HP hanya boleh berisi angka.',
        ]);

        $validated['terms_accepted'] = true;

        // Pemohon di bawah usia kerja: kunci occupation ke Mahasiswa/Pelajar
        // dan kosongkan sisa data pekerjaan/perusahaan — field-field ini
        // di-disable di form, jadi ini jaga-jaga kalau ada yang lolos lewat
        // devtools/request manual.
        if ($isUnderWorkingAge) {
            $validated['occupation'] = PekerjaanSekarang::MAHASISWA_PELAJAR->value;

            foreach ([
                'bidang_pekerjaan', 'jabatan', 'penghasilan_per_bulan', 'tahun_mulai_kerja',
                'nama_perusahaan', 'alamat_perusahaan', 'provinsi_perusahaan', 'kota_perusahaan',
                'kecamatan_perusahaan', 'kelurahan_perusahaan', 'kode_pos_perusahaan',
            ] as $jobField) {
                $validated[$jobField] = null;
            }
        }

        $attachments = [
            'ktp' => $request->file('ktp_file'),
            'selfie' => $request->file('selfie_file'),
            'supporting_document' => $request->file('supporting_file'),
        ];

        unset($validated['ktp_file'], $validated['selfie_file'], $validated['supporting_file']);

        $this->eFormService->submitForm($validated, $attachments);

        return redirect()->route('home')->with('eform_success', 'Formulir berhasil dikirim. Petugas kami akan segera menghubungi Anda.');
    }
}
