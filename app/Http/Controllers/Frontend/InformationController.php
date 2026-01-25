<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\InformationService;

class InformationController extends Controller
{
    public function __construct(
        protected InformationService $informationService
    ) {}

    public function index()
    {
        $information = $this->informationService->getLatestInformation(12);
        
        // Get categories for filter
        $categories = \App\Models\Information::active()
            ->published()
            ->distinct()
            ->pluck('category');
        
        return view('frontend.information.index', compact('information', 'categories'));
    }

    public function category($category)
    {
        $information = $this->informationService->getByCategory($category, 12);
        
        return view('frontend.information.category', compact('information', 'category'));
    }

    public function show($slug)
    {
        $information = $this->informationService->getBySlug($slug);
        
        // Get related information
        $relatedInformation = \App\Models\Information::active()
            ->published()
            ->where('category', $information->category)
            ->where('id', '!=', $information->id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();
        
        return view('frontend.information.show', compact('information', 'relatedInformation'));
    }
}