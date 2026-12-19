<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    protected $fillable = ['full_name', 'headline', 'photo_url', 'bio', 'education'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function courses(): HasMany { return $this->hasMany(Course::class); }
    public function skills(): HasMany { return $this->hasMany(Skill::class); }
    public function experiences(): HasMany { return $this->hasMany(Experience::class); }
    public function projects(): HasMany { return $this->hasMany(Project::class); }
}
