<?php

namespace App\Services;

use App\Models\Information;
use Illuminate\Support\Facades\Storage;

class InformationService
{
    public function getLatestInformation($limit = 6)
    {
        return Information::active()
            ->published()
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getFeaturedInformation($limit = 3)
    {
        return Information::active()
            ->published()
            ->featured()
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getByCategory($category, $perPage = 12)
    {
        return Information::active()
            ->published()
            ->category($category)
            ->orderBy('published_at', 'desc')
            ->paginate($perPage);
    }

    public function getBySlug($slug)
    {
        $information = Information::active()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $information->incrementViews();

        return $information;
    }

    public function search($keyword, $perPage = 12)
    {
        return Information::active()
            ->published()
            ->where(function($query) use ($keyword) {
                $query->where('title', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%");
            })
            ->orderBy('published_at', 'desc')
            ->paginate($perPage);
    }

    public function createInformation(array $data)
    {
        if (isset($data['featured_image'])) {
            $data['featured_image'] = $this->uploadImage($data['featured_image'], 'information');
        }

        return Information::create($data);
    }

    public function updateInformation(Information $information, array $data)
    {
        if (isset($data['featured_image'])) {
            $this->deleteImage($information->featured_image);
            $data['featured_image'] = $this->uploadImage($data['featured_image'], 'information');
        }

        $information->update($data);
        return $information;
    }

    private function uploadImage($image, $folder)
    {
        return $image->store($folder, 'public');
    }

    private function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}