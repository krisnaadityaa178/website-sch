<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SliderService;
use App\Services\InformationService;
use App\Services\AboutSchoolService;
use App\Models\Staff;
use App\Models\Facility;
use App\Models\Information;
use App\Models\Feedback;

class HomeController extends Controller
{
    public function __construct(
        protected SliderService $sliderService,
        protected InformationService $informationService,
        protected AboutSchoolService $aboutSchoolService
    ) {}

    public function index()
    {
        // Get active sliders for hero section
        $sliders = $this->sliderService->getActiveSliders();

        // Get school profile for welcome section (Sambutan Kepala Sekolah)
        $profile = $this->aboutSchoolService->getProfile();
        
        // Get Kepala Sekolah for welcome message
        $headmaster = Staff::where('is_active', true)
            ->where('position', 'Kepala Sekolah')
            ->first();

        // Get statistics
        $stats = [
            'students' => \App\Models\Setting::get('total_students', 653),
            'teachers' => \App\Models\Setting::get('total_teachers', 48),
            'achievements' => \App\Models\Setting::get('total_achievements', 16),
        ];

        // Get programs (BARU - Ganti Ekstrakurikuler)
        $programs = \App\Models\Program::active()
            ->ordered()
            ->take(6)
            ->get();

        // Get achievements (BARU - untuk homepage)
        $achievements = \App\Models\Achievement::active()
            ->recent()
            ->take(4)
            ->get();

        // Get featured information/news
        $featuredNews = $this->informationService->getFeaturedInformation(3);

        // Get latest information
        $latestNews = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        $educationLevels = \App\Models\EducationLevel::active()->ordered()->get();

        // Get teaching staff for homepage display
        $teachingStaff = Staff::where('is_active', true)
            ->where('type', 'teaching_staff')
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();

        // Get facilities
        $facilities = Facility::where('is_active', true)
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();
        
        // Get featured testimonials/feedback
        $testimonials = Feedback::where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('frontend.home', compact(
            'sliders',
            'profile',
            'headmaster',
            'stats',
            'featuredNews',
            'latestNews',
            'educationLevels',
            'teachingStaff',
            'facilities',
            'programs',
            'achievements',
            'testimonials'

        ));
    }

    public function search()
    {
        $keyword = request('q');
        
        if (!$keyword) {
            return redirect()->route('home');
        }

        $results = $this->informationService->search($keyword);

        return view('frontend.search', compact('results', 'keyword'));
    }
}