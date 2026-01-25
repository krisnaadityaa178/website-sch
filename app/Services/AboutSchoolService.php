<?php

namespace App\Services;

use App\Models\AboutSchool;
use Illuminate\Support\Facades\Storage;

class AboutSchoolService
{
    public function getByType(string $type)
    {
        return AboutSchool::type($type)->active()->first();
    }

    public function getProfile()
    {
        return $this->getByType('profile');
    }

    public function getVisionMission()
    {
        return $this->getByType('vision_mission');
    }

    public function getHistory()
    {
        return $this->getByType('history');
    }

    public function getStructure()
    {
        return $this->getByType('structure');
    }

    public function createOrUpdate(array $data)
    {
        if (isset($data['image'])) {
            $existing = AboutSchool::where('type', $data['type'])->first();
            if ($existing && $existing->image) {
                $this->deleteImage($existing->image);
            }
            $data['image'] = $this->uploadImage($data['image'], 'about');
        }

        return AboutSchool::updateOrCreate(
            ['type' => $data['type']],
            $data
        );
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
