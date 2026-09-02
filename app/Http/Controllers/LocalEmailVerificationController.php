<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocalEmailVerificationController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        abort_unless(
            config('wepicomp.local_email_verification') && ! app()->environment('production'),
            404,
        );

        if (! $request->user()->hasVerifiedEmail()) {
            $request->user()->markEmailAsVerified();
            event(new Verified($request->user()));
        }

        return redirect()->route('dashboard')->with('status', 'Correo verificado para la demostración local.');
    }
}
