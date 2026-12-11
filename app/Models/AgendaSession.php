<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'title_en',
        'title_id',
        'description_en',
        'description_id',
        'session_date',
        'start_time',
        'end_time',
        'location',
        'track_group',
        'capacity',
        'material_file',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'capacity' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function title(): string
    {
        $locale = app()->getLocale();
        return $locale === 'id' ? $this->title_id : $this->title_en;
    }

    public function description(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'id' ? $this->description_id : $this->description_en;
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function speakers()
    {
        return $this->belongsToMany(Speaker::class, 'session_speakers')
            ->withTimestamps();
    }

    public function selectedByRegistrations()
    {
        return $this->hasMany(Registration::class, 'selected_track_id');
    }
}
