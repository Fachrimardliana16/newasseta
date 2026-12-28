<?php

namespace App\Http\Controllers;

use App\Support\PasswordConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordConfirmationController extends Controller
{
    public function confirm(Request $request)
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Hash::check((string) $validated['password'], (string) $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Password yang Anda masukkan salah.',
            ]);
        }

        PasswordConfirmation::confirm();

        return response()->json(['ok' => true]);
    }
}
