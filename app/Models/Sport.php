<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sport extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory,
    
    protected $fillable = [
        'name',
        'slug',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
        ];
    }

    public function athletes(): HasMany
    {
        return $this->hasMany(Athlete::class);
    }
}
