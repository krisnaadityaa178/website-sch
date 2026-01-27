<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SliderService;
use App\Services\InformationService;
use App\Services\AgendaService;
use App\Services\GalleryService;
use App\Services\AboutSchoolService;
use App\Models\Staff;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Information;
use App\Models\Feedback;

class HomeController extends Controller
{
    public function __construct(
        protected SliderService $sliderService,
        protected InformationService $informationService,
        protected AgendaService $agendaService,
        protected GalleryService $galleryService,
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

        // Get featured information/news
        $featuredNews = $this->informationService->getFeaturedInformation(3);

        // Get latest information
        $latestNews = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        // Get upcoming agendas
        $upcomingAgendas = $this->agendaService->getUpcomingAgendas(5);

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

        // Get extracurriculars
        $extracurriculars = Extracurricular::where('is_active', true)
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();

        // Get latest galleries
        $latestGalleries = $this->galleryService->getLatestGalleries(8);
        
        // Get featured testimonials/feedback
        $testimonials = Feedback::where('status', 'featured')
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
            'upcomingAgendas',
            'teachingStaff',
            'facilities',
            'extracurriculars',
            'latestGalleries',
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