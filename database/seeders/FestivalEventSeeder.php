<?php

namespace Database\Seeders;

use App\Models\AgendaSession;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FestivalEventSeeder extends Seeder
{
    public function run(): void
    {
        $festival = Event::updateOrCreate(['slug' => 'expo'], [
            'name_en' => 'Fashion & F&B Festival 2027',
            'name_id' => 'Fashion & F&B Festival 2027',
            'type' => 'expo',
            'start_date' => '2027-03-04',
            'end_date' => '2027-03-04',
            'location' => 'Blok M Hub, Jakarta Selatan',
            'venue_en' => 'Blok M Hub, South Jakarta',
            'venue_id' => 'Blok M Hub, Jakarta Selatan',
            'location_address' => 'Kawasan Blok M, Jakarta Selatan',
            'description_en' => 'One festival featuring two exhibitions: fashion and food & beverage, together at Blok M Hub.',
            'description_id' => 'Satu festival yang menghadirkan dua pameran: fashion dan makanan & minuman, bersama di Blok M Hub.',
            'is_published' => true,
        ]);
        DB::table('events')->where('id', $festival->id)->update(['slug' => 'expo']);
        $festival->slug = 'expo';

        DB::transaction(function () use ($festival): void {
            $legacyEvent = Event::where('slug', 'kongres')->first();

            if (! $legacyEvent) {
                return;
            }

            foreach (['registrations', 'agenda_sessions', 'gallery_items', 'announcements', 'sponsors'] as $table) {
                DB::table($table)
                    ->where('event_id', $legacyEvent->id)
                    ->update(['event_id' => $festival->id]);
            }

            $legacyEvent->delete();
        });

        $schedule = [
            [
                'title_en' => 'Festival Registration and Welcome',
                'title_id' => 'Registrasi dan Sambutan Festival',
                'description_en' => 'Visitor check-in and welcome to the Fashion and F&B exhibitions.',
                'description_id' => 'Check-in pengunjung dan sambutan untuk pameran Fashion dan F&B.',
                'start_time' => '07:30',
                'end_time' => '08:30',
                'location' => 'Main Entrance, Blok M Hub',
            ],
            [
                'title_en' => 'Fashion & F&B Festival Opening',
                'title_id' => 'Pembukaan Festival Fashion & F&B',
                'description_en' => 'Opening remarks for both exhibitions.',
                'description_id' => 'Sambutan pembukaan untuk kedua pameran.',
                'start_time' => '08:30',
                'end_time' => '09:15',
                'location' => 'Main Stage, Blok M Hub',
            ],
            [
                'title_en' => 'Fashion Exhibition Showcase',
                'title_id' => 'Showcase Pameran Fashion',
                'description_en' => 'Discover local designers, collections, and independent fashion brands.',
                'description_id' => 'Temukan desainer lokal, koleksi, dan brand fashion independen.',
                'start_time' => '09:15',
                'end_time' => '10:15',
                'location' => 'Fashion Zone, Blok M Hub',
            ],
            [
                'title_en' => 'Fashion Brand Showcase',
                'title_id' => 'Showcase Brand Fashion',
                'description_en' => 'Meet fashion brands and explore their products.',
                'description_id' => 'Temui brand fashion dan jelajahi produk mereka.',
                'start_time' => '10:45',
                'end_time' => '12:15',
                'location' => 'Fashion Zone, Blok M Hub',
            ],
            [
                'title_en' => 'Local Food & Beverage Tasting',
                'title_id' => 'Cicipan Makanan & Minuman Lokal',
                'description_en' => 'Explore local flavors and products from F&B makers.',
                'description_id' => 'Jelajahi cita rasa lokal dan produk dari pelaku F&B.',
                'start_time' => '12:15',
                'end_time' => '13:30',
                'location' => 'F&B Zone, Blok M Hub',
            ],
            [
                'title_en' => 'F&B Exhibition Showcase',
                'title_id' => 'Showcase Pameran F&B',
                'description_en' => 'Meet food creators and discover new culinary products.',
                'description_id' => 'Temui kreator kuliner dan temukan produk makanan baru.',
                'start_time' => '13:30',
                'end_time' => '15:30',
                'location' => 'F&B Zone, Blok M Hub',
            ],
            [
                'title_en' => 'Fashion Runway and Festival Closing',
                'title_id' => 'Runway Fashion dan Penutupan Festival',
                'description_en' => 'A final fashion showcase and closing for both exhibitions.',
                'description_id' => 'Showcase fashion penutup dan penutupan kedua pameran.',
                'start_time' => '15:45',
                'end_time' => '16:30',
                'location' => 'Main Stage, Blok M Hub',
            ],
        ];

        foreach ($schedule as $session) {
            $agendaSession = AgendaSession::query()
                ->where('event_id', $festival->id)
                ->where('start_time', 'like', $session['start_time'] . '%')
                ->first() ?? new AgendaSession();

            $agendaSession->fill([
                ...$session,
                'event_id' => $festival->id,
                'session_date' => '2027-03-04',
                'is_published' => true,
            ])->save();
        }
    }
}
