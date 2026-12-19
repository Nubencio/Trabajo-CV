<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = ['position', 'company', 'description', 'starts_on', 'ends_on'];
    protected function casts(): array { return ['starts_on' => 'date', 'ends_on' => 'date']; }
}
