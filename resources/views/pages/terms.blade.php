@extends('layouts.app')

@section('title', 'Terms of Service — Fashion & F&B Festival 2027')
@section('meta_description', 'Syarat dan Ketentuan penggunaan layanan Fashion & F&B Festival 2027.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-primary mb-2">Terms of Service</h1>
    <p class="text-sm text-gray-500 mb-8">Terakhir diperbarui: {{ date('d F Y') }}</p>

    <div class="prose prose-green max-w-none text-gray-700 space-y-8">

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">1. Penerimaan Syarat</h2>
            <p>
                Dengan mendaftar atau mengakses layanan Fashion &amp; F&amp;B Festival 2027 ("Acara"), Anda menyatakan telah membaca,
                memahami, dan menyetujui seluruh syarat dan ketentuan berikut. Jika Anda tidak menyetujui syarat ini,
                harap tidak menggunakan layanan kami.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">2. Pendaftaran &amp; Data Exhibitor</h2>
            <p>
                Anda wajib memberikan informasi yang akurat, lengkap, dan terkini saat mendaftar. Data yang Anda
                berikan akan digunakan untuk keperluan administrasi acara, pengiriman tiket, dan komunikasi resmi
                terkait Acara.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">3. Tiket &amp; Pembatalan</h2>
            <ul class="list-disc list-inside space-y-2">
                <li>Tiket bersifat non-refundable kecuali Acara dibatalkan oleh penyelenggara.</li>
                <li>Pemindahtanganan tiket kepada pihak lain hanya diperbolehkan dengan pemberitahuan tertulis kepada panitia.</li>
                <li>Penyelenggara berhak membatalkan pendaftaran jika data yang diberikan terbukti tidak valid.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">4. Kode Etik Exhibitor</h2>
            <p>
                Semua exhibitor diharapkan menjaga sikap profesional dan saling menghormati selama Acara berlangsung.
                Penyelenggara berhak mengeluarkan exhibitor yang melanggar kode etik tanpa pengembalian biaya.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">5. Hak Kekayaan Intelektual</h2>
            <p>
                Seluruh materi presentasi, makalah, dan konten yang ditampilkan selama Acara merupakan milik masing-masing
                pembicara/exhibitor. Perekaman atau reproduksi tanpa izin tertulis dilarang.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">6. Batasan Tanggung Jawab</h2>
            <p>
                Penyelenggara tidak bertanggung jawab atas kehilangan barang, cedera pribadi, atau kerugian lain yang
                dialami exhibitor selama Acara, kecuali yang disebabkan oleh kelalaian penyelenggara secara langsung.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">7. Perubahan Syarat</h2>
            <p>
                Penyelenggara berhak mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan diumumkan melalui
                situs resmi dan/atau email terdaftar. Penggunaan layanan yang berkelanjutan setelah perubahan dianggap
                sebagai penerimaan syarat yang baru.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">8. Hukum yang Berlaku</h2>
            <p>
                Syarat dan ketentuan ini diatur oleh hukum Republik Indonesia. Setiap sengketa akan diselesaikan
                melalui jalur musyawarah atau pengadilan yang berwenang di Jakarta.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">9. Kontak</h2>
            <p>
                Pertanyaan terkait syarat ini dapat diajukan ke:<br>
                <strong>Formulir kontak:</strong> <a class="text-primary underline" href="{{ route('contact') }}">Hubungi kami</a><br>
                <strong>WhatsApp:</strong> {{ config('event.booth_whatsapp_display') }}
            </p>
        </section>

    </div>

    <div class="mt-10">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:underline font-medium">
            ← Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
