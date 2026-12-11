<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'profession_en',
        'profession_id',
        'institution',
        'biography_en',
        'biography_id',
        'photo',
    ];

    public function profession(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'id' ? $this->profession_id : $this->profession_en;
    }

    public function biography(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'id' ? $this->biography_id : $this->biography_en;
    }

    public function agendaSessions()
    {
        return $this->belongsToMany(AgendaSession::class, 'session_speakers')
            ->withTimestamps();
    }
}
