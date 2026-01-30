<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PpdbSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'introduction',
        'education_levels',
        'registration_flow',
        'requirements',
        'fee_info',
        'registration_start',
        'registration_end',
        'whatsapp',
        'phone',
        'is_active',
    ];

    protected $casts = [
        'education_levels' => 'array',
        'registration_flow' => 'array',
        'requirements' => 'array',
        'registration_start' => 'date',
        'registration_end' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isRegistrationOpen()
    {
        $now = now();
        return $now->between($this->registration_start, $this->registration_end) && $this->is_active;
    }
}