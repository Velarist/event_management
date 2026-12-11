<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Event extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'created_by',
        'name_en',
        'name_id',
        'slug',
        'type',
        'description_en',
        'description_id',
        'venue_en',
        'venue_id',
        'location',
        'location_address',
        'location_map_url',
        'guidebook_file',
        'start_date',
        'end_date',
        'banner',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name_en')
            ->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getNameAttribute() { return $this->title(); } public function getDescriptionAttribute() { return $this->description(); } // Bilingual helper
    public function title(): string
    {
        $locale = app()->getLocale();
        $value = $locale === 'id' ? $this->name_id : $this->name_en;

        return (string) $value;
    }

    public function description(): ?string
    {
        $locale = app()->getLocale();
        $value = $locale === 'id'
            ? ($this->description_id ?? '')
            : ($this->description_en ?? '');

        return $value !== '' ? $value : null;
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function agendaSessions()
    {
        return $this->hasMany(AgendaSession::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function sponsors()
    {
        return $this->hasMany(Sponsor::class);
    }

    public function galleryItems()
    {
        return $this->hasMany(GalleryItem::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        if (Schema::hasColumn('events', 'is_published')) {
            return $query->where('is_published', true);
        }

        return $query;
    }
}

