<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(private readonly ContactService $contactService) {}

    public function index()
    {
        return view('web.contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ], [
            'name.regex' => 'Nama tidak boleh mengandung angka.',
        ]);

        $this->contactService->submitMessage($validated);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda kembali.');
    }
}
