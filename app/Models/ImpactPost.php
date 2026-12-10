<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImpactPost extends Model
{
    protected $fillable = [
        'alumni_profile_id', 'post_type', 'title', 'content', 'category', 'location',
        'cover_image_url', 'external_url', 'hashtags_json', 'likes_count', 'comments_count',
        'reposts_count', 'is_featured', 'shared_to_forum',
        'moderation_status', 'moderation_reason', 'moderated_by', 'moderated_at',
    ];

    protected $casts = [
        'hashtags_json' => 'array',
        'is_featured' => 'boolean',
        'shared_to_forum' => 'boolean',
        'moderated_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(AlumniProfile::class, 'alumni_profile_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ImpactPostComment::class)->latest();
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ImpactPostLike::class);
    }
}
