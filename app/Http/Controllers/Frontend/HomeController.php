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
            'students' => 653, // Total siswa
            'teachers' => 48, // Total guru
            'achievements' => 16, // Total prestasi
        ];

        // Get featured information/news
        $featuredNews = $this->informationService->getFeaturedInformation(3);

        // Get latest information
        $latestNews = $this->informationService->getLatestInformation(6);

        // Get upcoming agendas
        $upcomingAgendas = $this->agendaService->getUpcomingAgendas(5);

        // Get staff highlights (e.g., kepala sekolah dan wakil)
        $featuredStaff = Staff::active()
            ->whereIn('position', ['Kepala Sekolah', 'Wakil Kepala Sekolah'])
            ->ordered()
            ->take(5)
            ->get();

        // Get teaching staff for homepage display
        $teachingStaff = Staff::active()
            ->teachingStaff()
            ->ordered()
            ->take(6)
            ->get();

        // Get educational staff for homepage display
        $educationalStaff = Staff::active()
            ->educationalStaff()
            ->ordered()
            ->take(6)
            ->get();

        // Get facilities
        $facilities = Facility::active()
            ->ordered()
            ->take(6)
            ->get();

        // Get extracurriculars
        $extracurriculars = Extracurricular::active()
            ->ordered()
            ->take(6)
            ->get();

        // Get latest galleries
        $latestGalleries = $this->galleryService->getLatestGalleries(6);

        // Get testimonials (if you have testimonials feature)
        // You can add this later if needed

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