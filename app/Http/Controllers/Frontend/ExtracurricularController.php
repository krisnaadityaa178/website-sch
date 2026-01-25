<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::active()
            ->ordered()
            ->paginate(12);
        
        return view('frontend.extracurricular.index', compact('extracurriculars'));
    }

    public function show(Extracurricular $extracurricular)
    {
        return view('frontend.extracurricular.show', compact('extracurricular'));
    }
}
