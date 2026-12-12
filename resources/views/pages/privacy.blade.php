@extends('layouts.app')

@section('title', 'Privacy Policy — Fashion & F&B Festival 2027')
@section('meta_description', 'Kebijakan Privasi pengguna layanan Fashion & F&B Festival 2027.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-primary mb-2">Privacy Policy</h1>
    <p class="text-sm text-gray-500 mb-8">Terakhir diperbarui: {{ date('d F Y') }}</p>

    <div class="prose prose-green max-w-none text-gray-700 space-y-8">

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">1. Pendahuluan</h2>
            <p>
                Penyelenggara Fashion &amp; F&amp;B Festival 2027 ("kami") berkomitmen melindungi privasi
                Anda. Kebijakan ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan menjaga data pribadi
                Anda saat menggunakan layanan pendaftaran acara ini.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">2. Data yang Kami Kumpulkan</h2>
            <p>Kami mengumpulkan data berikut saat Anda mendaftar:</p>
            <ul class="list-disc list-inside space-y-2 mt-2">
                <li>Nama lengkap</li>
                <li>Alamat email</li>
                <li>Nomor WhatsApp / telepon</li>
                <li>Institusi / afiliasi</li>
                <li>Informasi pembayaran (jika berlaku)</li>
                <li>Data teknis: alamat IP, tipe browser, halaman yang diakses</li>
            </ul>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">3. Penggunaan Data</h2>
            <p>Data Anda digunakan untuk:</p>
            <ul class="list-disc list-inside space-y-2 mt-2">
                <li>Memproses pendaftaran dan mengirimkan tiket/kode verifikasi</li>
                <li>Mengirimkan informasi resmi seputar Acara (jadwal, lokasi, perubahan)</li>
                <li>Keperluan administrasi dan pelaporan internal panitia</li>
                <li>Meningkatkan kualitas layanan dan pengalaman pengguna</li>
            </ul>
            <p class="mt-3">Kami <strong>tidak</strong> menjual atau menyewakan data Anda kepada pihak ketiga.</p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">4. Penyimpanan &amp; Keamanan Data</h2>
            <p>
                Data disimpan pada server yang dilindungi dengan enkripsi standar industri. Akses ke data dibatasi
                hanya bagi anggota panitia yang berwenang. Kami menerapkan langkah teknis dan organisasi yang wajar
                untuk mencegah akses, pengungkapan, atau perubahan data tanpa izin.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">5. Berbagi Data dengan Pihak Ketiga</h2>
            <p>
                Kami dapat berbagi data dengan penyedia layanan teknis (hosting, email transaksional) semata-mata
                untuk operasional acara. Pihak ketiga tersebut terikat perjanjian kerahasiaan dan tidak boleh
                menggunakan data Anda untuk tujuan lain.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">6. Cookie</h2>
            <p>
                Situs ini menggunakan cookie sesi untuk menjaga status login dan preferensi bahasa Anda.
                Cookie tidak digunakan untuk tujuan pelacakan komersial.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">7. Hak Anda</h2>
            <p>Anda berhak untuk:</p>
            <ul class="list-disc list-inside space-y-2 mt-2">
                <li>Mengakses data pribadi yang kami simpan tentang Anda</li>
                <li>Meminta koreksi data yang tidak akurat</li>
                <li>Meminta penghapusan data setelah Acara selesai</li>
                <li>Menarik persetujuan penggunaan data (dengan konsekuensi pembatalan pendaftaran)</li>
            </ul>
            <p class="mt-3">
                Untuk mengajukan permintaan tersebut, hubungi kami melalui email di bawah ini.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">8. Retensi Data</h2>
            <p>
                Data exhibitor disimpan selama Acara berlangsung dan hingga 1 (satu) tahun setelahnya untuk keperluan
                pelaporan. Setelah periode tersebut, data akan dianonimkan atau dihapus.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">9. Perubahan Kebijakan</h2>
            <p>
                Kami dapat memperbarui kebijakan privasi ini sewaktu-waktu. Perubahan signifikan akan diinformasikan
                melalui email terdaftar atau pengumuman di situs ini.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-gray-800 mb-3">10. Kontak</h2>
            <p>
                Untuk pertanyaan atau permintaan terkait privasi data Anda:<br>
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
