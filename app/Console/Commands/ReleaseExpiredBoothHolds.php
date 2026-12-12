<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ReleaseExpiredBoothHolds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:release-expired-booth-holds';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bebaskan booth yang masa hold-nya sudah habis agar kembali tersedia untuk exhibitor lain.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $released = \App\Models\Registration::query()
            ->whereHas('event', fn ($q) => $q->where('slug', 'expo'))
            ->where('status', '!=', 'confirmed')
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('booth_held_until')
            ->where('booth_held_until', '<', now())
            ->get();

        $count = 0;
        foreach ($released as $registration) {
            $registration->update([
                'booth_number'    => null,
                'booth_numbers'   => null,
                'booth_held_until' => null,
            ]);
            $count++;
        }

        $this->info("Released {$count} expired booth hold(s).");

        return self::SUCCESS;
    }
}
