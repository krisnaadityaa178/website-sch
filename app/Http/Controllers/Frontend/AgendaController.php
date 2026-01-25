<?php 

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\AgendaService;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function __construct(
        protected AgendaService $agendaService
    ) {}

    public function index()
    {
        // Update agenda status first
        $this->agendaService->updateAgendaStatus();

        $agendas = $this->agendaService->getAllAgendas(12);
        
        return view('frontend.agenda.index', compact('agendas'));
    }

    public function show(Agenda $agenda)
    {
        return view('frontend.agenda.show', compact('agenda'));
    }
}