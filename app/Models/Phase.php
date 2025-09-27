<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phase extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'points_per_question', 'order'];

    public function themes()
    {
        return $this->hasMany(Theme::class);
    }
}
