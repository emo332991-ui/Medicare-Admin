<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class OtpCode extends Model
{
    protected $fillable = [
        'email',
        'code',
        'type',
        'used',
        'expires_at',
    ];

    protected $casts = [
        'used'       => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Generate and store a fresh 6-digit OTP.
     * Deletes any previous unused codes for the same email + type.
     */
    public static function generate(string $email, string $type): self
    {
        static::where('email', $email)->where('type', $type)->delete();

        return static::create([
            'email'      => $email,
            'code'       => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'type'       => $type,
            'used'       => false,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);
    }

    /**
     * Verify an OTP code. Returns the record on success, null on failure.
     */
    public static function verify(string $email, string $code, string $type): ?self
    {
        return static::where('email', $email)
            ->where('code', $code)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();
    }

    /** Mark the OTP as used so it cannot be reused. */
    public function markUsed(): void
    {
        $this->update(['used' => true]);
    }
}
