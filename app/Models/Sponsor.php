<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'logo',
        'website',
        'level',
    ];

    public const LEVEL_ORDER = ['platinum', 'gold', 'silver', 'bronze', 'partner', 'media'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function scopeForEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    /**
     * Urutkan sesuai urutan level yang wajar (platinum dulu, dst).
     * Enum di MySQL sebenarnya sudah otomatis urut sesuai definisi enum-nya
     * kalau pakai orderBy('level') biasa, tapi FIELD() ini lebih eksplisit
     * dan aman dipakai lintas database.
     */
    public function scopeOrdered($query)
    {
        $orderCase = implode(' ', array_map(
            fn ($level, $index) => "WHEN '{$level}' THEN {$index}",
            self::LEVEL_ORDER,
            array_keys(self::LEVEL_ORDER)
        ));

        return $query
            ->orderByRaw("CASE level {$orderCase} ELSE " . count(self::LEVEL_ORDER) . " END")
            ->orderBy('name');
    }

    public function getLevelLabelAttribute(): string
    {
        return ucfirst($this->level ?? 'partner');
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

}
