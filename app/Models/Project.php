<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function partners()
    {
        return $this->belongsToMany(Partner::class)->withPivot('role')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
