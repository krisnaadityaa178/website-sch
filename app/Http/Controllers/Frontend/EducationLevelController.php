<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EducationLevel;

class EducationLevelController extends Controller
{
    public function index() 
    {
        $educationLevels = EducationLevel::active()->ordered()->get();
        return view('frontend.education.index', compact('educationLevels'));
    }

    public function show($slug)
    {
        $education = EducationLevel::active()
            ->where('name', strtoupper($slug))
            ->firstOrFail();
        
        return view('frontend.education.show', compact('education'));
    }

    public function tk()
    {
        $education = EducationLevel::active()
            ->where('name', 'TK')
            ->firstOrFail();
        
        return view('frontend.education.show', compact('education'));
    }

    public function sd()
    {
        $education = EducationLevel::active()
            ->where('name', 'SD')
            ->firstOrFail();
        
        return view('frontend.education.show', compact('education'));
    }

    public function smp()
    {
        $education = EducationLevel::active()
            ->where('name', 'SMP')
            ->firstOrFail();
        
        return view('frontend.education.show', compact('education'));
    }

    public function sma()
    {
        $education = EducationLevel::active()
            ->where('name', 'SMA')
            ->firstOrFail();
        
        return view('frontend.education.show', compact('education'));
    }
}
