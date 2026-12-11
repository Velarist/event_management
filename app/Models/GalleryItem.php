<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'title_en',
        'title_id',
        'media_type',
        'media_url',
        'description_en',
        'description_id',
    ];

    public function title(): ?string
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
}
