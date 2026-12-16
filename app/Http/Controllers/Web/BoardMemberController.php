<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BoardMemberService;

class BoardMemberController extends Controller
{
    public function __construct(private readonly BoardMemberService $boardMemberService) {}

    public function index()
    {
        $pengurus = $this->boardMemberService->getAll();

        return view('web.tentang-kami.pengurus', compact('pengurus'));
    }
}
