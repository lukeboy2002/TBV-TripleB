<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

/**
 * Agenda, gelijk aan de app.
 */
class AgendaController extends Controller
{
    public function index(): View
    {
        return view('agenda.index');
    }

    public function create(): View
    {
        return view('agenda.create');
    }

    public function show(Event $event): View
    {
        return view('agenda.show', ['event' => $event]);
    }
}
