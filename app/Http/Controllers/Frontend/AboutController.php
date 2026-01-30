<?php
// app/Http/Controllers/Frontend/AboutController.php 

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\AboutSchoolService;
use App\Models\Staff;
use App\Models\Facility;

class AboutController extends Controller
{
    public function __construct(
        protected AboutSchoolService $aboutSchoolService
    ) {}

    public function profile()
    {
        $profile = $this->aboutSchoolService->getProfile();
        return view('frontend.about.profile', compact('profile'));
    }

    public function visionMission()
    {
        $visionMission = $this->aboutSchoolService->getVisionMissionValues();
        return view('frontend.about.vision-mission', compact('visionMission'));
    }

    public function advantages()
    {
        // NEW: Ganti history dengan advantages
        $advantages = $this->aboutSchoolService->getAdvantages();
        return view('frontend.about.advantages', compact('advantages'));
    }

    public function structure()
    {
        $structure = $this->aboutSchoolService->getStructure();
        return view('frontend.about.structure', compact('structure'));
    }

    public function facilities()
    {
        $facilities = Facility::active()->ordered()->get();
        return view('frontend.about.facilities', compact('facilities'));
    }

    public function teachingStaff()
    {
        $staff = Staff::active()
            ->teachingStaff()
            ->ordered()
            ->get();
        
        return view('frontend.about.teaching-staff', compact('staff'));
    }

    public function educationalStaff()
    {
        $staff = Staff::active()
            ->educationalStaff()
            ->ordered()
            ->get();
        
        return view('frontend.about.educational-staff', compact('staff'));
    }
}