<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = ['phase_id', 'name', 'description'];

    public function phase(): BelongsTo
    {
        return $this->belongsTo(Phase::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
