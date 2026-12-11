import i18next from 'i18next';

const resources = {
    en: {
        translation: {
            nav: {
                about: 'About',
                congress: 'Visitors',
                expo: 'Exhibitions',
                schedule: 'Exhibition Agenda',
                speakers: 'Speakers',
                gallery: 'Gallery',
                sponsors: 'Sponsors',
                venue: 'Venue',
                contact: 'Contact',
                register: 'Register',
                login: 'Login',
                logout: 'Logout',
                participantMenu: 'Participant Menu',
            },
            hero: {
                title: 'Fashion & F&B Festival\nJakarta 2027',
                tagline: 'One stage for style, taste, and Indonesian creativity.',
                congressDate: 'March 4, 2027',
                expoDate: 'March 4, 2027',
                attendees: '500+ Style & Food Lovers',
                perks: 'Runway, tastings, fresh ideas',
                registerCongress: 'Register as a Visitor',
                registerExpo: 'Register as an Exhibitor',
                organizer: 'Bringing together designers, chefs, local brands, buyers, and creative communities.',
                days: 'Days',
                hours: 'Hours',
                minutes: 'Minutes',
            },
            trust: { title: 'One stage, endless inspiration' },
            home: { learn_more: 'Discover More', highlights: 'Festival Highlights', sponsorship: 'Partner with the Festival', venues: 'One Festival Venue', congress: 'Visitors', expo: 'Fashion & F&B Exhibitions', directions: 'Get Directions' },
            about: {
                title: 'Where style meets taste',
                mission: 'Fashion & F&B Festival brings together designers, culinary creators, brands, and communities to celebrate local talent, share fresh perspectives, and spark new collaborations.',
            },
            congress: {
                name: 'Festival Visitor Registration',
                about: 'Register as a visitor to the Fashion & F&B Festival.',
                benefits: 'Explore two exhibitions at one venue',
                networking: 'Meet designers, chefs, and local brands',
                sessions: 'Enjoy the Fashion and F&B exhibitions',
                attendees: 'Visitor Categories',
                ready: 'Ready to visit the festival?',
                secureSpot: 'Register as a visitor to receive your e-ticket.',
            },
            expo: {
                name: 'Fashion & F&B Festival 2027',
                about: 'One event featuring Fashion and F&B exhibitions at Blok M Hub.',
                boothInformation: 'A space for your brand',
                visit: 'Visit and find your new favorites',
                registerNow: 'Experience fashion showcases, culinary demos, and products from local creators.',
                bookBooth: 'Showcase your brand',
                exhibiting: 'Meet new customers, introduce your products, and grow collaborations.',
                exhibitors: 'Curated fashion & F&B brands',
                networking: 'Room for new connections and collaborations',
                booth_price: 'Booth price',
                whatsapp: 'Contact via WhatsApp',
                floor_plan: 'Festival Floor Plan',
            },
            form: {
                name: 'Full Name',
                email: 'Email Address',
                phone: 'Phone Number',
                institution: 'Institution',
                category: 'Category',
                position: 'Position',
                city: 'City',
                companyName: 'Company Name',
                registrationType: 'Registration Type',
                boothInterest: 'Number of Booths Interested In',
                boothNumber: 'Booth Number',
                selectBooth: 'Select Booth Number',
                boothHint: 'Choose a booth in the Fashion or F&B zone on the festival floor plan.',
                boothAfterRegistration: 'After registration and email verification, choose your booth through the Floor Plan on this page.',
                selectCategory: 'Select Category',
                selectType: 'Select Type',
                password: 'Password',
                passwordConfirmation: 'Confirm Password',
                passwordHint: 'Minimum 8 characters. Used to log in to the participant dashboard.',
                consent: 'I consent to the storage and use of my personal data for event administration purposes.',
                terms: 'I agree to the Terms of Service and event participation rules.',
                privacy: 'I agree to the Privacy Policy and the processing of my personal data.',
                subject: 'Subject',
                message: 'Message',
                submit: 'Submit',
                categories: {
                    government: 'Buyer & Retail',
                    industry: 'Fashion & F&B',
                    academic: 'Designers & Creators',
                    ngo: 'Creative Community',
                    mui_board: 'Brands & Business',
                    islamic_org: 'Chefs & Culinary',
                    public: 'Visitors',
                },
                registrationTypes: {
                    visitor: 'Visitor',
                    exhibitor: 'Exhibitor',
                    sponsor: 'Sponsor',
                    media: 'Media',
                    participant: 'Participant',
                },
            },
            participant: {
                title: 'Participant Dashboard | Fashion & F&B Festival 2027',
                dashboardLabel: 'Participant Dashboard',
                greeting: 'Hello, {{name}}',
                registrationCode: 'Registration Code',
                email: 'Email',
                verified: 'Verified',
                registered: 'Registered',
                checkedIn: 'Checked in',
                downloadTicket: 'Download E-Ticket (PDF)',
                downloadCertificate: 'Download Attendance Certificate',
                countdownLabel: 'Countdown to Fashion & F&B Festival',
                days: 'Days',
                hours: 'Hours',
                minutes: 'Minutes',
                seconds: 'Seconds',
                venue: 'Venue Information',
                materials: 'Materials & Documents',
                noGuidebook: 'The guidebook is not available yet.',
                downloadGuidebook: 'Download Guidebook / Rundown',
                openJournal: 'Read Style & Taste Stories',
                openMap: 'Open in Google Maps',
                announcements: 'Announcements',
                noAnnouncements: 'There are no announcements at this time.',
                schedule: 'Festival Agenda',
                downloadMaterial: 'Download Material',
                noSchedule: 'The schedule is not available yet.',
                chooseTrack: 'Choose the track you want to attend',
                saveTrack: 'Save Track Selection',
                contactHelp: 'Contact & Help',
                secretariat: 'Secretariat',
                faq: {
                    parkingQuestion: 'How do I access parking?',
                    parkingAnswer: 'Follow the venue staff instructions and have your e-ticket ready when entering the event area.',
                    dressCodeQuestion: 'What is the dress code?',
                    dressCodeAnswer: 'Bring your own style and choose comfortable attire for the runway, showcases, and food areas.',
                    venueAccessQuestion: 'How do I get to the venue?',
                    venueAccessAnswer: 'Use the Google Maps link in Venue Information and arrive before the first session.',
                },
                qrHint: 'Show this QR code at event check-in.',
                registrationDetails: 'Registration Details',
                phoneNumber: 'Phone Number',
                institution: 'Institution',
                category: 'Category',
                position: 'Position',
                city: 'City of Origin',
                companyName: 'Company Name',
                registrationType: 'Registration Type',
                boothInterestQty: 'Booth Quantity Interest',
                notes: 'Notes',
            },
            sponsors: {
                title: 'Our Sponsors',
                empty: 'Sponsors will be announced soon.',
            },
            journal: {
                title: 'Stories Behind Style & Taste',
                subtitle: 'Ideas, trends, and stories from fashion and F&B creators.',
                all: 'All Journals',
                read: 'Read Journal',
                download: 'Download PDF',
                empty: 'No journals have been published yet.',
            },
            register: {
                title: 'Be part of the festival',
                description: 'Choose your festival experience and complete the registration form below.',
            },
            contact: {
                description: 'Have questions about the events? Get in touch with our team.',
                address: 'Address',
                email: 'Email',
                phone: 'Phone / WhatsApp',
                sendMessage: 'Send us a message',
            },
            footer: {
                quickLinks: 'Quick Links',
                contact: 'Contact Us',
            },
        },
    },
    id: {
        translation: {
            nav: {
                about: 'Tentang',
                congress: 'Pengunjung',
                expo: 'Pameran',
                schedule: 'Agenda Pameran',
                speakers: 'Pembicara',
                gallery: 'Galeri',
                sponsors: 'Sponsor',
                venue: 'Venue',
                contact: 'Kontak',
                register: 'Daftar',
                login: 'Login',
                logout: 'Keluar',
                participantMenu: 'Menu Peserta',
            },
            hero: {
                title: 'Fashion & F&B Festival\nJakarta 2027',
                tagline: 'Satu panggung untuk gaya, rasa, dan kreativitas Indonesia.',
                congressDate: '4 Maret 2027',
                expoDate: '4 Maret 2027',
                attendees: '500+ Pecinta Gaya & Kuliner',
                perks: 'Runway, tasting, dan ide segar',
                registerCongress: 'Daftar sebagai Pengunjung',
                registerExpo: 'Daftar sebagai Peserta Pameran',
                organizer: 'Mempertemukan desainer, chef, brand lokal, buyer, dan komunitas kreatif.',
                days: 'Hari',
                hours: 'Jam',
                minutes: 'Menit',
            },
            trust: { title: 'Satu panggung, banyak inspirasi' },
            home: { learn_more: 'Kenali Festival', highlights: 'Sorotan Festival', sponsorship: 'Jadi Mitra Festival', venues: 'Satu Lokasi Festival', congress: 'Pengunjung', expo: 'Pameran Fashion & F&B', directions: 'Lihat Petunjuk Arah' },
            about: {
                title: 'Gaya bertemu rasa',
                mission: 'Fashion & F&B Festival mempertemukan desainer, pelaku kuliner, brand, dan komunitas untuk merayakan karya lokal, berbagi wawasan, serta membuka peluang kolaborasi baru.',
            },
            congress: {
                name: 'Pendaftaran Pengunjung Festival',
                about: 'Daftar sebagai pengunjung Fashion & F&B Festival.',
                benefits: 'Jelajahi dua pameran dalam satu lokasi',
                networking: 'Temui desainer, chef, dan brand lokal',
                sessions: 'Nikmati pameran Fashion dan F&B',
                attendees: 'Kategori Pengunjung',
                ready: 'Ingin mengunjungi festival?',
                secureSpot: 'Daftar sebagai pengunjung untuk menerima e-ticket.',
            },
            expo: {
                name: 'Fashion & F&B Festival 2027',
                about: 'Satu acara dengan pameran Fashion dan F&B di Blok M Hub.',
                boothInformation: 'Ruang untuk brand Anda',
                visit: 'Datang dan temukan favorit baru',
                registerNow: 'Nikmati showcase fashion, demo kuliner, dan produk pilihan kreator lokal.',
                bookBooth: 'Tampilkan brand Anda',
                exhibiting: 'Bertemu pelanggan baru, kenalkan produk, dan tumbuhkan kolaborasi.',
                exhibitors: 'Brand fashion & F&B pilihan',
                networking: 'Peluang kolaborasi dan jejaring',
                booth_price: 'Harga booth',
                whatsapp: 'Hubungi via WhatsApp',
                floor_plan: 'Denah Area Festival',
            },
            form: {
                name: 'Nama Lengkap',
                email: 'Alamat Email',
                phone: 'Nomor Telepon',
                institution: 'Institusi',
                category: 'Kategori',
                position: 'Jabatan',
                city: 'Kota',
                companyName: 'Nama Perusahaan',
                registrationType: 'Tipe Pendaftaran',
                boothInterest: 'Jumlah Booth yang Diminati',
                boothNumber: 'Nomor Booth',
                selectBooth: 'Pilih Nomor Booth',
                boothHint: 'Pilih nomor booth pada zona Fashion atau F&B di denah festival.',
                boothAfterRegistration: 'Setelah registrasi dan verifikasi email, pilih booth melalui Floor Plan di halaman ini.',
                selectCategory: 'Pilih Kategori',
                selectType: 'Pilih Tipe',
                password: 'Password',
                passwordConfirmation: 'Konfirmasi Password',
                passwordHint: 'Minimal 8 karakter. Dipakai untuk login ke dashboard peserta.',
                consent: 'Saya menyetujui penyimpanan dan penggunaan data pribadi saya untuk keperluan administrasi acara.',
                terms: 'Saya menyetujui Syarat dan Ketentuan Layanan serta peraturan keikutsertaan acara.',
                privacy: 'Saya menyetujui Kebijakan Privasi dan pemrosesan data pribadi saya.',
                subject: 'Subjek',
                message: 'Pesan',
                submit: 'Kirim',
                categories: {
                    government: 'Buyer & Retail',
                    industry: 'Fashion & F&B',
                    academic: 'Desainer & Kreator',
                    ngo: 'Komunitas Kreatif',
                    mui_board: 'Brand & Bisnis',
                    islamic_org: 'Chef & Pelaku Kuliner',
                    public: 'Pengunjung',
                },
                registrationTypes: {
                    visitor: 'Pengunjung',
                    exhibitor: 'Peserta Pameran',
                    sponsor: 'Sponsor',
                    media: 'Media',
                    participant: 'Peserta',
                },
            },
            participant: {
                title: 'Dashboard Peserta | Fashion & F&B Festival 2027',
                dashboardLabel: 'Dashboard Peserta',
                greeting: 'Halo, {{name}}',
                registrationCode: 'Kode Registrasi',
                email: 'Email',
                verified: 'Terverifikasi',
                registered: 'Terdaftar',
                checkedIn: 'Hadir',
                downloadTicket: 'Unduh E-Ticket (PDF)',
                downloadCertificate: 'Unduh Sertifikat Kehadiran',
                countdownLabel: 'Menuju Fashion & F&B Festival',
                days: 'Hari',
                hours: 'Jam',
                minutes: 'Menit',
                seconds: 'Detik',
                venue: 'Informasi Venue',
                materials: 'Materi & Dokumen',
                noGuidebook: 'Buku panduan belum tersedia.',
                downloadGuidebook: 'Unduh Buku Panduan / Rundown',
                openJournal: 'Baca Cerita Style & Taste',
                openMap: 'Buka di Google Maps',
                announcements: 'Pengumuman',
                noAnnouncements: 'Belum ada pengumuman saat ini.',
                schedule: 'Agenda Festival',
                downloadMaterial: 'Unduh Materi',
                noSchedule: 'Jadwal belum tersedia.',
                chooseTrack: 'Pilih track yang ingin Anda ikuti',
                saveTrack: 'Simpan Pilihan Track',
                contactHelp: 'Kontak & Bantuan',
                secretariat: 'Sekretariat',
                faq: {
                    parkingQuestion: 'Bagaimana akses parkir?',
                    parkingAnswer: 'Ikuti petunjuk petugas venue dan siapkan e-ticket saat memasuki area acara.',
                    dressCodeQuestion: 'Apa dress code acara?',
                    dressCodeAnswer: 'Tampil dengan gaya Anda sendiri; pilih pakaian yang nyaman untuk menikmati runway, showcase, dan area kuliner.',
                    venueAccessQuestion: 'Bagaimana akses menuju venue?',
                    venueAccessAnswer: 'Gunakan tautan Google Maps pada bagian Informasi Venue dan datang sebelum sesi pertama dimulai.',
                },
                qrHint: 'Tunjukkan QR code ini saat check-in di lokasi acara.',
                registrationDetails: 'Detail Pendaftaran',
                phoneNumber: 'Nomor Telepon',
                institution: 'Institusi',
                category: 'Kategori',
                position: 'Jabatan',
                city: 'Kota Asal',
                companyName: 'Nama Perusahaan',
                registrationType: 'Tipe Pendaftaran',
                boothInterestQty: 'Minat Jumlah Booth',
                notes: 'Catatan',
            },
            sponsors: {
                title: 'Sponsor',
                empty: 'Sponsor akan segera diumumkan.',
            },
            journal: {
                title: 'Cerita di Balik Gaya & Rasa',
                subtitle: 'Ide, tren, dan kisah para kreator fashion dan F&B.',
                all: 'Semua Jurnal',
                read: 'Baca Jurnal',
                download: 'Unduh PDF',
                empty: 'Belum ada jurnal yang dipublikasikan.',
            },
            register: {
                title: 'Jadilah bagian dari festival',
                description: 'Pilih pengalaman yang ingin Anda ikuti, lalu lengkapi formulir pendaftaran.',
            },
            contact: {
                description: 'Punya pertanyaan tentang acara? Hubungi tim kami.',
                address: 'Alamat',
                email: 'Email',
                phone: 'Telepon / WhatsApp',
                sendMessage: 'Kirim pesan',
            },
            footer: {
                quickLinks: 'Tautan Cepat',
                contact: 'Kontak Kami',
            },
        },
    },
};

const savedLocale = localStorage.getItem('locale') || document.documentElement.lang || 'en';

function updateTranslations() {
    document.querySelectorAll('[data-i18n]').forEach((element) => {
        const localizedValue = element.dataset[`i18n${i18next.language === 'id' ? 'Id' : 'En'}`];
        const value = localizedValue ?? i18next.t(element.dataset.i18n, {
            name: element.dataset.i18nName,
        });

        if (value !== element.dataset.i18n) {
            if (element.dataset.i18nHtml === 'true') {
                element.innerHTML = value.replaceAll('\n', '<br>');
            } else {
                element.textContent = value;
            }
        }
    });

    document.querySelectorAll('[data-locale]').forEach((element) => {
        const active = element.dataset.locale === i18next.language;
        element.classList.toggle('font-bold', active);
        element.classList.toggle('underline', active);
        element.setAttribute('aria-current', active ? 'true' : 'false');
    });

    document.documentElement.lang = i18next.language;
}

async function changeLocale(locale) {
    if (locale === i18next.language) {
        return;
    }

    await i18next.changeLanguage(locale);
    localStorage.setItem('locale', locale);
    updateTranslations();
}

await i18next.init({
    resources,
    lng: savedLocale,
    fallbackLng: 'en',
    interpolation: { escapeValue: false },
});

updateTranslations();

document.addEventListener('click', (event) => {
    const languageLink = event.target.closest('[data-locale]');

    if (!languageLink) {
        return;
    }

    event.preventDefault();
    changeLocale(languageLink.dataset.locale);
});
