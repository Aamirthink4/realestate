<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Otp extends Model
{
    use HasFactory;

    protected $table = 'otps';

    protected $fillable = [
        'phone',
        'otp',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Check if OTP is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Generate new OTP
     */
    public static function generate(string $phone): self
    {
        return self::updateOrCreate(
            ['phone' => $phone],
            [
                'otp' => rand(100000, 999999),
                'expires_at' => now()->addMinutes(5),
            ]
        );
    }

    /**
     * Verify OTP
     */
    public static function verify(string $phone, string $otp): bool
    {
        $record = self::where('phone', $phone)
            ->where('otp', $otp)
            ->where('expires_at', '>', now())
            ->first();

        return (bool) $record;
    }
}
