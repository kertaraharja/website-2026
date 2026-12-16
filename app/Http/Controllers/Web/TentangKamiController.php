<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BoardMemberService;
use App\Services\CompanyProfileService;

class TentangKamiController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly BoardMemberService $boardMemberService,
    ) {}

    public function index()
    {
        $companyProfile = $this->companyProfileService->getActive();
        $pengurus = $this->boardMemberService->getAll();

        return view('web.tentang-kami.index', compact('companyProfile', 'pengurus'));
    }
}
