<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    protected $fillable = [
        'visitor_hash',
        'visited_on',
    ];

    protected $casts = [
        'visited_on' => 'date',
    ];
}
