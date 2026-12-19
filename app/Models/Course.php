<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title', 'institution', 'completed_at'];
    protected function casts(): array { return ['completed_at' => 'date']; }
}
