<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactPostLike extends Model
{
    protected $fillable = ['impact_post_id', 'alumni_profile_id'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(ImpactPost::class, 'impact_post_id');
    }
}
