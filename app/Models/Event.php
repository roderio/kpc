<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'location',
        'starts_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'location' => 'array',
            'starts_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsToMany<Athlete, $this>
     */
    public function athletes(): BelongsToMany
    {
        return $this->belongsToMany(Athlete::class)
            ->withPivot('position', 'medal');
    }
}
