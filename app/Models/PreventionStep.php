<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreventionStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'disease_id',
        'step_order',
        'title',
        'description',
    ];

    protected $casts = [
        'step_order' => 'integer',
    ];

    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class);
    }
}
