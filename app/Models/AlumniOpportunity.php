<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniOpportunity extends Model
{
    protected $fillable = [
        'alumni_profile_id', 'type', 'title', 'organization', 'location',
        'description', 'required_skills', 'contact_or_url', 'status',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(AlumniProfile::class, 'alumni_profile_id');
    }
}
