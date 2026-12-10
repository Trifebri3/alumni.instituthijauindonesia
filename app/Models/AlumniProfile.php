<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlumniProfile extends Model
{
    protected $fillable = [
        'master_user_id', 'email', 'name', 'slug', 'alumni_number', 'avatar_url',
        'role', 'membership_status', 'headline', 'bio', 'province', 'city',
        'profession', 'organization', 'programs_json', 'skills_json',
        'education_json', 'experience_json', 'emblems_json',
        'is_public_portfolio', 'is_featured', 'show_forum_activity', 'impact_score', 'last_active_at',
    ];

    protected $casts = [
        'programs_json' => 'array',
        'skills_json' => 'array',
        'education_json' => 'array',
        'experience_json' => 'array',
        'emblems_json' => 'array',
        'is_public_portfolio' => 'boolean',
        'is_featured' => 'boolean',
        'show_forum_activity' => 'boolean',
        'last_active_at' => 'datetime',
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(ImpactPost::class);
    }

    public function impactReports(): HasMany
    {
        return $this->hasMany(ImpactReport::class);
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(AlumniOpportunity::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'alumni_follows', 'following_id', 'follower_id')->withTimestamps();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'alumni_follows', 'follower_id', 'following_id')->withTimestamps();
    }

    public function chapters(): BelongsToMany
    {
        return $this->belongsToMany(AlumniChapter::class, 'alumni_chapter_members')->withPivot('role')->withTimestamps();
    }

    public function warnings(): HasMany
    {
        return $this->hasMany(AlumniWarning::class)->latest();
    }

    public function scopeNonAdmin($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('role')->orWhereNotIn('role', ['super_admin', 'admin_program']);
        });
    }
}
