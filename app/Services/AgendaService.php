<?php 

namespace App\Services;

use App\Models\Agenda;
use Carbon\Carbon;

class AgendaService
{
    public function getUpcomingAgendas($limit = null)
    {
        $query = Agenda::active()->upcoming();
        
        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function getAllAgendas($perPage = 12)
    {
        return Agenda::active()
            ->orderBy('start_date', 'desc')
            ->paginate($perPage);
    }

    public function updateAgendaStatus()
    {
        $today = Carbon::today();

        // Update to ongoing
        Agenda::where('start_date', '<=', $today)
            ->where(function($query) use ($today) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $today);
            })
            ->where('status', 'upcoming')
            ->update(['status' => 'ongoing']);

        // Update to completed
        Agenda::where('end_date', '<', $today)
            ->where('status', '!=', 'completed')
            ->update(['status' => 'completed']);
    }
}