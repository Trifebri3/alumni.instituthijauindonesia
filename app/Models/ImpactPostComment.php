<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactPostComment extends Model
{
    protected $fillable = ['impact_post_id', 'alumni_profile_id', 'body'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(ImpactPost::class, 'impact_post_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(AlumniProfile::class, 'alumni_profile_id');
    }
}
