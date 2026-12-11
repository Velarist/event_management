/**
 * Sponsor Marquee JS
 * Menduplikasi konten track secara dinamis agar animasi infinite-loop
 * selalu mulus tanpa celah, apapun jumlah sponsor dan lebar layar.
 */
document.addEventListener('DOMContentLoaded', () => {
    initSponsorMarquees();
});

function initSponsorMarquees() {
    document.querySelectorAll('[data-marquee]').forEach((wrapper) => {
        const track = wrapper.querySelector('.sponsor-marquee-track');
        if (!track || track.dataset.initialized === 'true') return;

        const originalHTML = track.innerHTML;
        if (!originalHTML.trim()) return;

        const fillTrack = () => {
            track.innerHTML = originalHTML;

            let safety = 0;
            // Pastikan track minimal 2x lebar wrapper supaya translateX(-50%) mulus
            while (track.scrollWidth < wrapper.clientWidth * 2 && safety < 15) {
                track.innerHTML += originalHTML;
                safety++;
            }
            // Tambahan buffer duplikasi terakhir untuk loop sempurna
            track.innerHTML += originalHTML;
        };

        fillTrack();
        track.dataset.initialized = 'true';

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(fillTrack, 200);
        });
    });
}

// Re-init otomatis kalau dipakai dengan Livewire (opsional, aman jika tidak ada Livewire)
document.addEventListener('livewire:navigated', initSponsorMarquees);
