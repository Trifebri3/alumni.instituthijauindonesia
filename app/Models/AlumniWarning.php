<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniWarning extends Model
{
    protected $fillable = [
        'alumni_profile_id',
        'issued_by_name',
        'issued_by_role',
        'severity',
        'reason',
        'notes',
    ];

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(AlumniProfile::class, 'alumni_profile_id');
    }
}
