<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactReport extends Model
{
    protected $fillable = [
        'alumni_profile_id', 'title', 'program_name', 'category',
        'province', 'city', 'district', 'latitude', 'longitude',
        'activity_date', 'beneficiaries_count', 'team_size',
        'description', 'outcomes', 'documentation_url',
        'verification_status', 'verified_by', 'verified_at',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'verified_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(AlumniProfile::class, 'alumni_profile_id');
    }
}
