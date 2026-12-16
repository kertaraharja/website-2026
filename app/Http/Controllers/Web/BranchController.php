<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BranchService;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function __construct(private readonly BranchService $branchService) {}

    public function index()
    {
        $branches = $this->branchService->getAll();
        return view('web.branches.index', compact('branches'));
    }
}
