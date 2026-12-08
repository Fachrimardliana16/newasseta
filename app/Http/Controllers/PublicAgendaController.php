<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Response;

class PublicAgendaController extends Controller
{
    public function __invoke(string $token): Response
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{64}$/', $token) === 1, 404);

        $agenda = Agenda::query()->where('share_token', $token)->firstOrFail();

        return response()
            ->view('agenda.public', ['agenda' => $agenda])
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'no-store, max-age=0');
    }
}
