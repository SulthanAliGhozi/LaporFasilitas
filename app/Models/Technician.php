<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Technician extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'specialty',
        'phone',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (Technician $technician): void {
            if ($technician->user_id) {
                return;
            }

            $base = Str::slug($technician->name, '.') ?: 'teknisi';
            $email = "{$base}@laporfasilitas.test";
            $suffix = 1;
            while (User::where('email', $email)->exists()) {
                $email = "{$base}.{$suffix}@laporfasilitas.test";
                $suffix++;
            }

            $user = User::create([
                'name' => $technician->name,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'technician',
                'phone' => $technician->phone,
                'unit_name' => 'Teknisi — ' . $technician->specialty,
            ]);

            $technician->user_id = $user->id;
        });

        static::updated(function (Technician $technician): void {
            if (! $technician->user_id) {
                return;
            }

            $technician->user()->update([
                'name' => $technician->name,
                'phone' => $technician->phone,
                'unit_name' => 'Teknisi — ' . $technician->specialty,
                'role' => 'technician',
            ]);
        });
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
