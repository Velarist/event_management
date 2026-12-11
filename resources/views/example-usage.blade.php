{{--
    Contoh penempatan di halaman (misal resources/views/home.blade.php),
    ditaruh sebagai section baru, mengikuti pola section lain (#about, #expo, dst)
    dan warna tema kamu (primary #241815).
--}}

<section id="sponsors" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-center text-2xl md:text-3xl font-bold text-primary mb-2">
            Didukung Oleh
        </h2>
        <p class="text-center text-gray-500 mb-8">
            Sponsor & mitra Fashion &amp; F&amp;B Festival 2027
        </p>

        {{-- Semua sponsor published, urut sesuai sort_order --}}
        <x-sponsor-marquee :speed="25" />

        {{-- Contoh kalau mau pisahkan baris khusus Platinum & Gold saja --}}
        {{-- <x-sponsor-marquee :speed="20" :tiers="['platinum', 'gold']" /> --}}

        {{-- Contoh kalau sponsor difilter per event tertentu --}}
        {{-- <x-sponsor-marquee :event-id="$event->id" /> --}}
    </div>
</section>
