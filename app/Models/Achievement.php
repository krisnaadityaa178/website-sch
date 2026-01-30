<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'student_name',
        'competition',
        'rank',
        'achievement_date',
        'order',
        'is_active',
    ];

    protected $casts = [
        'achievement_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeAkademik($query)
    {
        return $query->where('category', 'akademik');
    }

    public function scopeNonAkademik($query)
    {
        return $query->where('category', 'non-akademik');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('achievement_date', 'desc');
    }

    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            'akademik' => 'Akademik',
            'non-akademik' => 'Non-Akademik',
            'lainnya' => 'Lainnya',
            default => $this->category,
        };
    }
}
