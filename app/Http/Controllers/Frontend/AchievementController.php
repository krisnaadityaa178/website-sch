<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Achievement;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::active()
            ->recent()
            ->paginate(12);
        
        $categories = ['akademik', 'non-akademik', 'lainnya'];
        
        return view('frontend.achievement.index', compact('achievements', 'categories'));
    }

    public function akademik()
    {
        $achievements = Achievement::active()
            ->akademik()
            ->recent()
            ->paginate(12);
        
        $category = 'akademik';
        $categoryLabel = 'Akademik';
        
        return view('frontend.achievement.category', compact('achievements', 'category', 'categoryLabel'));
    }

    public function nonAkademik()
    {
        $achievements = Achievement::active()
            ->nonAkademik()
            ->recent()
            ->paginate(12);
        
        $category = 'non-akademik';
        $categoryLabel = 'Non-Akademik';
        
        return view('frontend.achievement.category', compact('achievements', 'category', 'categoryLabel'));
    }

    public function lainnya()
    {
        $achievements = Achievement::active()
            ->category('lainnya')
            ->recent()
            ->paginate(12);
        
        $category = 'lainnya';
        $categoryLabel = 'Lainnya';
        
        return view('frontend.achievement.category', compact('achievements', 'category', 'categoryLabel'));
    }

    public function show(Achievement $achievement)
    {
        // Get related achievements
        $relatedAchievements = Achievement::active()
            ->where('id', '!=', $achievement->id)
            ->where('category', $achievement->category)
            ->recent()
            ->limit(3)
            ->get();
        
        return view('frontend.achievement.show', compact('achievement', 'relatedAchievements'));
    }
}
