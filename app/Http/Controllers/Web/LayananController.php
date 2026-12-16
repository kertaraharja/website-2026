<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\LayananService;

class LayananController extends Controller
{
    public function __construct(private readonly LayananService $layananService) {}

    public function index()
    {
        $services = $this->layananService->getActive();

        return view('web.layanan.index', compact('services'));
    }

    /**
     * Nama-nama slug legacy yang punya view statis sendiri (dari sebelum
     * Service CMS ada). Dipakai sebagai fallback SAJA kalau nggak ada
     * Service CMS dengan slug yang sama — konten CMS selalu menang.
     */
    private const LEGACY_STATIC_VIEWS = [
        'jemput-dana' => 'web.layanan.jemput-dana',
        'customer-services' => 'web.layanan.customer-services',
        'simulasi-pinjaman' => 'web.layanan.simulasi-pinjaman',
    ];

    public function show($slug)
    {
        $service = \App\Models\Service::with('banner')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if ($service) {
            return view('web.layanan.show', compact('service'));
        }

        if (isset(self::LEGACY_STATIC_VIEWS[$slug])) {
            return view(self::LEGACY_STATIC_VIEWS[$slug]);
        }

        abort(404);
    }
}
