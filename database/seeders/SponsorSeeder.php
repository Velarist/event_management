<?php

namespace Database\Seeders;

use App\Models\Sponsor;
use Illuminate\Database\Seeder;

class SponsorSeeder extends Seeder
{
    public function run(): void
    {
        $sponsors = [
            ['name' => 'Atelier Nusantara', 'level' => 'platinum', 'logo' => null, 'website' => null],
            ['name' => 'Rasa Collective', 'level' => 'gold', 'logo' => null, 'website' => null],
            ['name' => 'Studio Lokal', 'level' => 'gold', 'logo' => null, 'website' => null],
            ['name' => 'Kreasi Pangan', 'level' => 'silver', 'logo' => null, 'website' => null],
            ['name' => 'Daily Form', 'level' => 'silver', 'logo' => null, 'website' => null],
            ['name' => 'Ruang Rasa', 'level' => 'bronze', 'logo' => null, 'website' => null],
            ['name' => 'Pasar Kreatif', 'level' => 'partner', 'logo' => null, 'website' => null],
            ['name' => 'The Style Paper', 'level' => 'partner', 'logo' => null, 'website' => null],
        ];

        $legacyNames = [
            'Envirotech' => 'Atelier Nusantara',
            'Greenpower' => 'Rasa Collective',
            'Nusantara Hijau' => 'Studio Lokal',
            'Bumi Lestari' => 'Kreasi Pangan',
            'Eco Jaya' => 'Daily Form',
            'Hijau Abadi' => 'Ruang Rasa',
            'Mitra Alam' => 'Pasar Kreatif',
            'Eco News' => 'The Style Paper',
        ];

        foreach ($legacyNames as $legacyName => $replacementName) {
            $replacement = collect($sponsors)->firstWhere('name', $replacementName);
            $legacyRecords = Sponsor::where('name', $legacyName)->get();

            foreach ($legacyRecords as $index => $legacyRecord) {
                if ($index === 0 && ! Sponsor::where('name', $replacementName)->exists()) {
                    $legacyRecord->update($replacement);
                    continue;
                }

                $legacyRecord->delete();
            }
        }

        foreach ($sponsors as $data) {
            Sponsor::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
