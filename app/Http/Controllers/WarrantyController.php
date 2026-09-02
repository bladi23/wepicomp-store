<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WarrantyController extends Controller
{
    private const DOCUMENT_PATH = 'documents/garantias-wepicomp.pdf';

    public function show(): View
    {
        return view('warranty.show', [
            'hasDocument' => Storage::disk('public')->exists(self::DOCUMENT_PATH),
        ]);
    }

    public function document(): StreamedResponse|Response
    {
        abort_unless(Storage::disk('public')->exists(self::DOCUMENT_PATH), 404);

        return Storage::disk('public')->response(
            self::DOCUMENT_PATH,
            'Garantias-WEPI-COMP.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    public function edit(): View
    {
        return view('warranty.edit', [
            'hasDocument' => Storage::disk('public')->exists(self::DOCUMENT_PATH),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'document' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $validated['document']->storeAs('documents', 'garantias-wepicomp.pdf', 'public');

        return back()->with('status', 'Documento de garantías actualizado correctamente.');
    }
}
