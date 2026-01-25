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

        // Get statistics (you can add these to settings or calculate dynamically)
        $stats = [
            'students' => \App\Models\Setting::get('total_students', 653),
            'teachers' => \App\Models\Setting::get('total_teachers', 48),
            'achievements' => \App\Models\Setting::get('total_achievements', 16),
        ];

        // Get featured information/news
        $featuredNews = $this->informationService->getFeaturedInformation(3);

        // Get latest information - FIXED: Direct query with limit + get()
        $latestNews = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        // Get upcoming agendas
        $upcomingAgendas = $this->agendaService->getUpcomingAgendas(5);

        // Get staff highlights (e.g., kepala sekolah dan wakil)
        $featuredStaff = Staff::where('is_active', true)
            ->whereIn('position', ['Kepala Sekolah', 'Wakil Kepala Sekolah'])
            ->orderBy('order', 'asc')
            ->take(5)
            ->get();

        // Get teaching staff for homepage display
        $teachingStaff = Staff::where('is_active', true)
            ->where('type', 'teaching_staff')
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();

        // Get educational staff for homepage display
        $educationalStaff = Staff::where('is_active', true)
            ->where('type', 'educational_staff')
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
        $latestGalleries = $this->galleryService->getLatestGalleries(6);

        return view('frontend.home', compact(
            'sliders',
            'profile',
            'stats',
            'featuredNews',
            'latestNews',
            'upcomingAgendas',
            'featuredStaff',
            'teachingStaff',
            'educationalStaff',
            'facilities',
            'extracurriculars',
            'latestGalleries'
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