<?php

namespace App\Services;

use App\Models\Gallery;

class GalleryService
{
    public function getAllGalleries($perPage = 12)
    {
        return Gallery::active()
            ->orderBy('event_date', 'desc')
            ->orderBy('order', 'asc')
            ->paginate($perPage);
    }

    public function getByCategory($category, $perPage = 12)
    {
        return Gallery::active()
            ->category($category)
            ->orderBy('event_date', 'desc')
            ->paginate($perPage);
    }

    public function getLatestGalleries($limit = 6)
    {
        return Gallery::active()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}