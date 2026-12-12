@extends('layouts.app')

@section('title', 'Check-in Exhibitor | Panitia')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-2xl font-bold text-gray-900 mb-2 text-center">Check-in Exhibitor</h1>
    <p class="text-gray-500 text-sm text-center mb-8">Arahkan kamera ke QR code exhibitor, atau ketik kode secara manual.</p>

    <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100 mb-6">
        <div id="qr-reader" class="w-full rounded-xl overflow-hidden"></div>
        <select id="camera-select" class="hidden mt-3 w-full border-gray-300 rounded-lg shadow-sm text-sm" aria-label="Pilih kamera"></select>
        <label for="qr-file" class="mt-4 block text-gray-700 font-medium mb-2">Atau pindai dari gambar QR</label>
        <input id="qr-file" type="file" accept="image/*" class="block w-full text-sm text-gray-600">
        <div id="qr-file-reader" class="hidden"></div>
    </div>

    <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100 mb-6">
        <label class="block text-gray-700 font-medium mb-2">Input Manual</label>
        <div class="flex gap-2">
            <input id="manual-code" type="text" placeholder="cth. FNF2027-00001"
                   class="flex-1 border-gray-300 rounded-lg shadow-sm uppercase focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
            <button id="manual-submit" class="bg-primary hover:bg-primary/85 text-white font-bold px-6 rounded-lg transition">Cek</button>
        </div>
    </div>

    <div id="profile" class="hidden bg-white rounded-2xl shadow-xl p-6 border border-gray-100 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Profil Exhibitor</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Nama</dt><dd id="profile-name" class="font-semibold text-gray-900"></dd></div>
            <div><dt class="text-gray-500">Email</dt><dd id="profile-email" class="font-semibold text-gray-900"></dd></div>
            <div><dt class="text-gray-500">Telepon</dt><dd id="profile-phone" class="font-semibold text-gray-900"></dd></div>
            <div><dt class="text-gray-500">Event</dt><dd id="profile-event" class="font-semibold text-gray-900"></dd></div>
            <div><dt class="text-gray-500">Brand</dt><dd id="profile-institution" class="font-semibold text-gray-900"></dd></div>
            <div><dt class="text-gray-500">Status</dt><dd id="profile-status" class="font-semibold text-gray-900"></dd></div>
            <div><dt class="text-gray-500">Nomor Booth</dt><dd id="profile-booth" class="font-semibold text-gray-900"></dd></div>
        </dl>
        <button id="confirm-checkin" type="button" class="hidden mt-6 w-full rounded-lg bg-primary px-5 py-3 font-bold text-white hover:bg-primary/85">
            Konfirmasi Check-in
        </button>
    </div>

    <div id="result" class="hidden rounded-2xl p-6 border text-center font-medium"></div>
</div>

<div id="confirm-modal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/60 px-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        <h2 id="confirm-modal-title" class="text-xl font-bold text-gray-900">Konfirmasi Check-in</h2>
        <p class="mt-2 text-sm text-gray-600">Pastikan data exhibitor sesuai sebelum melanjutkan.</p>
        <div class="mt-5 rounded-xl bg-gray-50 p-4 text-sm">
            <p><span class="text-gray-500">Nama:</span> <strong id="modal-name"></strong></p>
            <p class="mt-2"><span class="text-gray-500">Email:</span> <strong id="modal-email"></strong></p>
            <p class="mt-2"><span class="text-gray-500">Event:</span> <strong id="modal-event"></strong></p>
        </div>
        <div class="mt-6 flex gap-3">
            <button id="cancel-checkin" type="button" class="flex-1 rounded-lg border border-gray-300 px-4 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                Batal
            </button>
            <button id="confirm-modal-submit" type="button" class="flex-1 rounded-lg bg-primary px-4 py-3 font-bold text-white hover:bg-primary/85">
                Konfirmasi
            </button>
        </div>
    </div>
</div>

{{-- html5-qrcode: camera QR scanner, no build step needed --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const resultBox = document.getElementById('result');
    const profileBox = document.getElementById('profile');
    const confirmButton = document.getElementById('confirm-checkin');
    const confirmModal = document.getElementById('confirm-modal');
    const cancelCheckinButton = document.getElementById('cancel-checkin');
    const confirmModalSubmit = document.getElementById('confirm-modal-submit');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    let isSubmitting = false;
    let pendingCode = null;
    let lastScan = { code: null, at: 0 };

    function showResult(status, message) {
        resultBox.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200', 'bg-yellow-50', 'text-yellow-700', 'border-yellow-200', 'bg-red-50', 'text-red-700', 'border-red-200');

        if (status === 'success') {
            resultBox.classList.add('bg-green-50', 'text-green-700', 'border-green-200');
        } else if (status === 'warning') {
            resultBox.classList.add('bg-yellow-50', 'text-yellow-700', 'border-yellow-200');
        } else {
            resultBox.classList.add('bg-red-50', 'text-red-700', 'border-red-200');
        }

        resultBox.textContent = message;
    }

    function fillProfile(data) {
        profileBox.classList.remove('hidden');
        document.getElementById('profile-name').textContent = data.name || '-';
        document.getElementById('profile-email').textContent = data.email || '-';
        document.getElementById('profile-phone').textContent = data.phone || '-';
        document.getElementById('profile-event').textContent = data.event || '-';
        document.getElementById('profile-institution').textContent = data.institution || '-';
        document.getElementById('profile-status').textContent = data.checked_in_at
            ? `Sudah check-in: ${data.checked_in_at}`
            : (data.status || '-');
        document.getElementById('profile-booth').textContent = data.booth_numbers?.length
            ? data.booth_numbers.join(', ')
            : (data.booth_number || '-');
    }

    function openConfirmModal() {
        const data = {
            name: document.getElementById('profile-name').textContent,
            email: document.getElementById('profile-email').textContent,
            event: document.getElementById('profile-event').textContent,
        };
        document.getElementById('modal-name').textContent = data.name;
        document.getElementById('modal-email').textContent = data.email;
        document.getElementById('modal-event').textContent = data.event;
        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
    }

    function closeConfirmModal() {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
    }

    async function lookupCode(code) {
        if (isSubmitting || !code) return;
        isSubmitting = true;
        pendingCode = null;
        confirmButton.classList.add('hidden');

        try {
            const res = await fetch('{{ route('staff.checkin.lookup') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code }),
            });

            const data = await res.json();
            if (data.data) fillProfile(data.data);
            if (data.status === 'ready') {
                pendingCode = code;
                confirmButton.classList.remove('hidden');
            }
            showResult(data.status, data.message);
        } catch (e) {
            showResult('error', 'Gagal menghubungi server. Coba lagi.');
        } finally {
            isSubmitting = false;
        }
    }

    async function confirmCheckin() {
        if (!pendingCode || isSubmitting) return;

        openConfirmModal();
    }

    async function submitConfirmedCheckin() {
        if (!pendingCode || isSubmitting) return;

        isSubmitting = true;
        closeConfirmModal();

        try {
            const res = await fetch('{{ route('staff.checkin.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code: pendingCode }),
            });
            const data = await res.json();
            if (data.data) fillProfile(data.data);
            showResult(data.status, data.message);
            confirmButton.classList.add('hidden');
            pendingCode = null;
        } catch (e) {
            showResult('error', 'Gagal mengonfirmasi check-in. Coba lagi.');
        } finally {
            isSubmitting = false;
        }
    }

    confirmButton.addEventListener('click', confirmCheckin);
    cancelCheckinButton.addEventListener('click', closeConfirmModal);
    confirmModalSubmit.addEventListener('click', submitConfirmedCheckin);
    confirmModal.addEventListener('click', function (event) {
        if (event.target === confirmModal) closeConfirmModal();
    });

    // Manual input
    document.getElementById('manual-submit').addEventListener('click', function () {
        const val = document.getElementById('manual-code').value.trim();
        lookupCode(val);
    });
    document.getElementById('manual-code').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('manual-submit').click();
        }
    });

    // Pindai dari file gambar (screenshot / lampiran email)
    document.getElementById('qr-file').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (!window.Html5Qrcode) {
            showResult('error', 'Pemindai QR gagal dimuat. Gunakan input manual.');
            return;
        }

        new Html5Qrcode('qr-file-reader').scanFile(file, false)
            .then((text) => lookupCode(text.trim().toUpperCase()))
            .catch(() => showResult('error', 'QR tidak terbaca dari gambar ini.'))
            .finally(() => { this.value = ''; });
    });

    // Camera scanner
    if (window.Html5Qrcode) {
        const scanner = new Html5Qrcode('qr-reader');
        const select = document.getElementById('camera-select');
        const virtual = /obs|virtual|snap camera|manycam|droidcam|iriun|epoccam/i;
        const back = /back|rear|environment|belakang/i;

        const onScan = (decodedText) => {
            // Kamera membaca QR yang sama berkali-kali: abaikan selama 2 detik.
            const code = decodedText.trim();
            if (code === lastScan.code && Date.now() - lastScan.at < 2000) return;
            lastScan = { code, at: Date.now() };
            lookupCode(code);
        };
        const startCamera = (id) => scanner.start(id, { fps: 10, qrbox: 220 }, onScan, () => {})
            .catch(() => showResult('error', 'Tidak bisa mengakses kamera. Pilih kamera lain atau gunakan input manual.'));

        Html5Qrcode.getCameras().then(cameras => {
            if (! cameras || ! cameras.length) {
                showResult('error', 'Kamera tidak tersedia di perangkat ini. Gunakan input manual.');
                return;
            }

            // Urutan: pilihan terakhir petugas, kamera belakang, kamera asli, apa pun yang ada.
            const real = cameras.filter((camera) => ! virtual.test(camera.label));
            const saved = cameras.find((camera) => camera.id === localStorage.getItem('checkinCamera'));
            const chosen = saved || real.find((camera) => back.test(camera.label)) || real[0] || cameras[0];

            cameras.forEach((camera, index) => select.add(new Option(camera.label || `Kamera ${index + 1}`, camera.id)));
            select.value = chosen.id;
            select.classList.toggle('hidden', cameras.length < 2);
            select.addEventListener('change', () => {
                localStorage.setItem('checkinCamera', select.value);
                select.disabled = true;
                (scanner.isScanning ? scanner.stop() : Promise.resolve())
                    .then(() => startCamera(select.value))
                    .finally(() => { select.disabled = false; });
            });

            startCamera(chosen.id);
        }).catch(() => {
            showResult('error', 'Kamera tidak tersedia di perangkat ini. Gunakan input manual.');
        });
    }
});
</script>
@endsection
