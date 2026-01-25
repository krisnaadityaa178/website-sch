<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Information;

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Information;

class InformationController extends Controller
{
    public function index()
    {
        // Use paginate() to get LengthAwarePaginator (has links() method)
        $information = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->paginate(12);
        
        // Get categories for sidebar filter
        $categories = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->distinct()
            ->pluck('category')
            ->filter(); // Remove null/empty values
        
        return view('frontend.information.index', compact('information', 'categories'));
    }

    public function category($category)
    {
        // Use paginate() for pagination support
        $information = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('category', $category)
            ->orderBy('published_at', 'desc')
            ->paginate(12);
        
        // Get all categories for sidebar
        $categories = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->distinct()
            ->pluck('category')
            ->filter();
        
        return view('frontend.information.index', compact('information', 'categories', 'category'));
    }

    public function show($slug)
    {
        // Get single information by slug
        $information = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('slug', $slug)
            ->firstOrFail();
        
        // Increment views counter
        $information->increment('views');
        
        // Get related information (same category, exclude current)
        $relatedInformation = Information::where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('category', $information->category)
            ->where('id', '!=', $information->id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();
        
        return view('frontend.information.show', compact('information', 'relatedInformation'));
    }
}