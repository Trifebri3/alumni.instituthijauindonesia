<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AlumniChapter extends Model
{
    protected $fillable = ['slug', 'name', 'chapter_type', 'region_or_topic', 'description', 'coordinator_name'];

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(AlumniProfile::class, 'alumni_chapter_members')->withPivot('role')->withTimestamps();
    }
}
