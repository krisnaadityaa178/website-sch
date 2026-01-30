<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::active()
            ->ordered()
            ->paginate(12);
        
        return view('frontend.program.index', compact('programs'));
    }

    public function show(Program $program)
    {
        // Get related programs
        $relatedPrograms = Program::active()
            ->where('id', '!=', $program->id)
            ->where('type', $program->type)
            ->ordered()
            ->limit(3)
            ->get();
        
        return view('frontend.program.show', compact('program', 'relatedPrograms'));
    }
}
