<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'type',
        'message',
        'status',
        'admin_response',
        'responded_at',
        'is_featured', // ✅ WAJIB
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'is_featured' => 'boolean', // ✅ WAJIB
    ];

    /* ========= SCOPES ========= */

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeResponded($query)
    {
        return $query->where('status', 'responded');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
