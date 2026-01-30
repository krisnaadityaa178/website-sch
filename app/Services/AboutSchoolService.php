<?php
// app/Services/AboutSchoolService.php (UPDATED)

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

    // NEW: Updated method untuk vision_mission_values
    public function getVisionMissionValues()
    {
        return $this->getByType('vision_mission');
    }

    // NEW: Advantages instead of history
    public function getAdvantages()
    {
        return $this->getByType('advantages');
    }

    // OLD: Keep for backward compatibility
    public function getHistory()
    {
        // Try advantages first, fallback to history
        $data = $this->getByType('advantages');
        if (!$data) {
            $data = $this->getByType('history');
        }
        return $data;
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