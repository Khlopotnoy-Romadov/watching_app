<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'status',
        'rating',
        'notes',
        'poster_url',
        'episodes_watched',
        'total_episodes'
    ];

    protected $casts = [
        'rating' => 'integer',
        'episodes_watched' => 'integer',
        'total_episodes' => 'integer'
    ];

    // Дополнительные методы (опционально)
    public function isMovie(): bool
    {
        return $this->type === 'movie';
    }

    public function progressPercentage(): ?float
    {
        if (!$this->total_episodes) return null;
        return ($this->episodes_watched / $this->total_episodes) * 100;
    }
}
