<?php

namespace App\Services;

use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class SliderService 
{
    public function getActiveSliders()
    {
        return Slider::active()->ordered()->get();
    }

    public function createSlider(array $data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image'], 'sliders');
        }

        return Slider::create($data);
    }

    public function updateSlider(Slider $slider, array $data)
    {
        if (isset($data['image'])) {
            $this->deleteImage($slider->image);
            $data['image'] = $this->uploadImage($data['image'], 'sliders');
        }

        $slider->update($data);
        return $slider;
    }

    public function deleteSlider(Slider $slider)
    {
        $this->deleteImage($slider->image);
        return $slider->delete();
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