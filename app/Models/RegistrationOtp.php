<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class RegistrationOtp extends Model
{
    use Prunable;

    protected $fillable = [
        'email',
        'name',
        'password',
        'otp_hash',
        'expires_at',
        'attempts',
        'last_sent_at',
        'verified_at',
    ];

    protected $hidden = [
        'password',
        'otp_hash',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function prunable(): Builder
    {
        return static::query()
            ->whereNull('verified_at')
            ->where('last_sent_at', '<=', now()->subDay());
    }
}
