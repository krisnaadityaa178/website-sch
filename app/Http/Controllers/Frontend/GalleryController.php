<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\GalleryService;

class GalleryController extends Controller
{
    public function __construct(
        protected GalleryService $galleryService
    ) {}

    public function index()
    {
        $galleries = $this->galleryService->getAllGalleries(12);
        
        // Get categories
        $categories = \App\Models\Gallery::active()
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');
        
        return view('frontend.gallery.index', compact('galleries', 'categories'));
    }

    public function category($category)
    {
        $galleries = $this->galleryService->getByCategory($category, 12);
        
        return view('frontend.gallery.category', compact('galleries', 'category'));
    }
}