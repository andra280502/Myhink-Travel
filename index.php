<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Myhink Travel - Sistem Reservasi &amp; Wisata Terpadu</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .session-banner {
            background-color: #0284c7;
            color: white;
            padding: 8px 8%;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .session-banner a {
            color: #fef08a;
            text-decoration: underline;
            margin-left: 8px;
        }
    </style>
</head>
<body>
    <?php if ($isLoggedIn): ?>
    <div class="session-banner">
        <span>Login sebagai: <strong><?php echo htmlspecialchars($currentUser); ?></strong></span>
        <div>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><a href="dashboard.php">Buka Dashboard</a> | <?php endif; ?>
            <a href="logout.php" style="color: #fca5a5;">Keluar (Logout)</a>
        </div>
    </div>
    <?php endif; ?>

    <nav>
        <a href="index.php" class="logo">Myhink Travel</a>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="categories/categories.php">Paket Wisata</a></li>
            <li><a href="pemesanan.php">Pemesanan</a></li>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <li><a href="dashboard.php" class="btn-primary">Dashboard</a></li>
                <li><a href="logout.php" style="color: #ef4444; font-weight: 500;">Logout</a></li>
            <?php elseif ($isLoggedIn): ?>
                <li><span>Halo, <?php echo htmlspecialchars($currentUser); ?></span></li>
                <li><a href="logout.php" style="color: #ef4444; font-weight: 500;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-primary">Masuk</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section class="hero">
        <div class="hero-text">
            <h1>Jelajahi Dunia Tanpa Batas Bersama Kami</h1>
            <p>Sistem reservasi wisata, penyewaan armada, dan kasir terpadu. Nikmati kemudahan bertransaksi dengan Myhink Travel berbasis PHP.</p>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="dashboard.php" class="btn-primary" style="padding: 14px 30px; font-size: 16px;">Buka Dashboard Admin</a>
            <?php elseif (!$isLoggedIn): ?>
                <a href="register.php" class="btn-primary" style="padding: 14px 30px; font-size: 16px;">Mulai Sekarang</a>
            <?php endif; ?>
            <button type="button" class="btn-primary promo-button" id="promoButton">Lihat Promo</button>
            <p class="trip-note" id="tripNote">Mulai rencanakan perjalananmu hari ini.</p>
        </div>
        <div class="hero-image">
            <div class="hero-art" id="heroArt" role="img" aria-label="Ilustrasi perjalanan"></div>
            <button type="button" class="art-button" id="artButton">Ganti suasana</button>
        </div>
    </section>

    <section class="travel-tools" aria-labelledby="toolsTitle">
        <h2 id="toolsTitle">Rencanakan Perjalananmu</h2>
        <p>Kenali dulu sapaan untuk perjalananmu, lalu pilih destinasi.</p>
        <div class="tool-controls">
            <button type="button" class="btn-primary" id="welcomeButton">Sapa saya</button>
            <label for="destinationSelect">Destinasi pilihan</label>
            <select id="destinationSelect">
                <option value="">Pilih destinasi</option>
            </select>
            <button type="button" class="art-button" id="clearPreference">Hapus preferensi tersimpan</button>
        </div>
        <p id="destinationInfo" aria-live="polite">Memuat destinasi...</p>
        <p id="savedPreference" aria-live="polite"></p>
        <div class="destination-card" id="destinationCard" hidden>
            <h3 id="destinationTitle"></h3>
            <p id="destinationDescription"></p>
        </div>
    </section>

    <section class="booking-tools" aria-labelledby="bookingTitle">
        <h2 id="bookingTitle">Simulasi Reservasi Cepat</h2>
        <p>Isi formulir untuk membuat simulasi reservasi lokal, atau buka <a href="pemesanan.php" style="color: #0284c7; font-weight: 600;">Form Pemesanan Paket Wisata</a> dengan validasi &amp; fitur diskon 10%.</p>
        <form id="bookingForm">
            <label for="travelerName">Nama</label>
            <input id="travelerName" name="name" required minlength="2" placeholder="Nama lengkap" value="<?php echo htmlspecialchars($currentUser ?? ''); ?>">
            <label for="travelerEmail">Email</label>
            <input id="travelerEmail" name="email" type="email" required placeholder="nama@email.com">
            <label for="bookingDestination">Destinasi</label>
            <select id="bookingDestination" name="destination" required>
                <option value="">Pilih destinasi</option>
            </select>
            <label for="travelDate">Tanggal perjalanan</label>
            <input id="travelDate" name="date" type="date" required>
            <button type="submit" class="btn-primary">Cek &amp; Simpan Reservasi</button>
        </form>
        <p id="bookingStatus" aria-live="polite"></p>
        <div id="bookingList" class="booking-list"></div>
    </section>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script>
        const promoButton = document.getElementById('promoButton');
        const toast = document.getElementById('toast');
        const tripNote = document.getElementById('tripNote');
        const heroArt = document.getElementById('heroArt');
        const artButton = document.getElementById('artButton');
        const welcomeButton = document.getElementById('welcomeButton');
        const destinationSelect = document.getElementById('destinationSelect');
        const destinationInfo = document.getElementById('destinationInfo');
        const savedPreference = document.getElementById('savedPreference');
        const bookingForm = document.getElementById('bookingForm');
        const bookingDestination = document.getElementById('bookingDestination');
        const bookingStatus = document.getElementById('bookingStatus');
        const bookingList = document.getElementById('bookingList');

        let loadedDestinations = [];
        let toastTimer;

        // POPUP BOX — ALERT: klik dua kali tombol promo untuk melihat informasi promo.
        promoButton.addEventListener('dblclick', () => {
            alert('Promo Myhink Travel: pesan perjalanan impianmu sekarang!');
        });

        // POPUP BOX — PROMPT dan CONFIRM: ambil nama traveler lalu minta persetujuan sapaan.
        welcomeButton.addEventListener('click', () => {
            const name = prompt('Siapa nama kamu?', 'Traveler');
            if (name === null || name.trim() === '') return;
            if (confirm(`Kami boleh menyapa kamu sebagai ${name.trim()}?`)) {
                alert(`Halo, ${name.trim()}! Selamat merencanakan perjalanan bersama Myhink Travel.`);
                localStorage.setItem('myhinkTravelerName', name.trim());
                savedPreference.textContent = `Nama traveler tersimpan: ${name.trim()}`;
            }
        });

        // EVENT CHANGE: simpan destinasi pilihan dan tampilkan kartu informasi destinasi.
        destinationSelect.addEventListener('change', () => {
            const destination = destinationSelect.value;
            if (!destination) return;
            localStorage.setItem('myhinkDestination', destination);
            const chosen = destinationSelect.selectedOptions[0].textContent;
            const details = loadedDestinations.find((item) => item.name === destination);
            destinationInfo.textContent = `Destinasi pilihanmu: ${chosen}`;
            savedPreference.textContent = `Preferensi tersimpan: ${chosen}`;
            document.getElementById('destinationCard').hidden = false;
            document.getElementById('destinationTitle').textContent = chosen;
            document.getElementById('destinationDescription').textContent = details?.description || 'Destinasi menarik untuk rencana perjalananmu.';
        });

        // EVENT KEYDOWN: tombol Escape menghapus preferensi traveler yang tersimpan.
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') clearSavedPreference();
        });

        // EVENT SUBMIT: validasi formulir, konfirmasi (confirm), lalu simpan secara asynchronous.
        bookingForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!bookingForm.reportValidity()) return;

            const booking = Object.fromEntries(new FormData(bookingForm).entries());

            const confirmed = confirm(`Konfirmasi reservasi ${booking.destination} untuk ${booking.name} pada ${booking.date}?`);
            if (!confirmed) {
                bookingStatus.textContent = 'Reservasi dibatalkan. Data belum disimpan.';
                return;
            }

            bookingStatus.textContent = 'Memproses reservasi...';
            try {
                const savedBooking = await saveBooking(booking);
                const bookings = JSON.parse(localStorage.getItem('myhinkBookings') || '[]');
                bookings.push(savedBooking);
                localStorage.setItem('myhinkBookings', JSON.stringify(bookings));
                renderBookings();
                bookingStatus.textContent = `Reservasi ${savedBooking.code} berhasil disimpan di browser.`;
                bookingForm.reset();
            } catch (error) {
                bookingStatus.textContent = `Reservasi gagal: ${error.message}`;
            }
        });

        // EVENT SCROLL: tampilkan pesan terima kasih satu kali per sesi saat mencapai akhir halaman.
        window.addEventListener('scroll', () => {
            const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 80;
            if (nearBottom && !sessionStorage.getItem('myhinkEndNotice')) {
                sessionStorage.setItem('myhinkEndNotice', 'shown');
                showToast('Terima kasih sudah melihat Myhink Travel!');
            }
        }, { passive: true });

        // EVENT FOCUS: beri pesan saat pengguna kembali fokus ke tab browser.
        window.addEventListener('focus', () => {
            destinationInfo.textContent = 'Selamat kembali! Preferensi perjalananmu tersimpan otomatis.';
        });

        document.getElementById('clearPreference').addEventListener('click', clearSavedPreference);

        function clearSavedPreference() {
            localStorage.removeItem('myhinkDestination');
            localStorage.removeItem('myhinkTravelerName');
            destinationSelect.value = '';
            savedPreference.textContent = 'Preferensi perjalanan berhasil dihapus.';
        }

        const previousDestination = localStorage.getItem('myhinkDestination');
        const previousName = localStorage.getItem('myhinkTravelerName');
        if (previousName) savedPreference.textContent = `Nama traveler tersimpan: ${previousName}`;

        function showToast(message) {
            toast.textContent = message;
            toast.classList.add('show');
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(() => toast.classList.remove('show'), 3000);
        }

        promoButton.addEventListener('click', () => {
            showToast('Promo perjalanan seru segera hadir. Nantikan ya!');
        });

        tripNote.addEventListener('click', () => {
            tripNote.textContent = 'Destinasi impianmu tinggal selangkah lagi.';
        });

        artButton.addEventListener('click', () => {
            heroArt.classList.toggle('hero-art-alt');
        });

        function saveBooking(booking) {
            return new Promise((resolve, reject) => {
                window.setTimeout(() => {
                    if (!booking.name || !booking.email || !booking.destination || !booking.date) {
                        reject(new Error('Semua data reservasi harus lengkap.'));
                        return;
                    }
                    resolve({ ...booking, code: `MH-${Date.now().toString().slice(-7)}`, createdAt: new Date().toISOString() });
                }, 500);
            });
        }

        function fetchDestinations() {
            return new Promise((resolve, reject) => {
                window.setTimeout(async () => {
                    try {
                        const response = await fetch('https://jsonplaceholder.typicode.com/posts?_limit=5');
                        if (!response.ok) throw new Error('Server destinasi tidak merespons.');
                        const posts = await response.json();
                        resolve(posts.map((post, index) => ({
                            id: `destination-${index + 1}`,
                            name: ['Bali', 'Yogyakarta', 'Lombok', 'Bandung', 'Raja Ampat'][index],
                            description: post.title
                        })));
                    } catch (error) {
                        reject(error);
                    }
                }, 300);
            });
        }

        window.addEventListener('load', async () => {
            try {
                const destinations = await fetchDestinations();
                renderDestinations(destinations);
                destinationInfo.textContent = 'Daftar destinasi berhasil dimuat dari layanan data.';
                document.getElementById('destinationSelect').dispatchEvent(new Event('change'));
            } catch (error) {
                console.warn('Fetch destinasi gagal, menggunakan data cadangan:', error.message);
                renderDestinations([
                    { id: 'bali', name: 'Bali' },
                    { id: 'yogyakarta', name: 'Yogyakarta' },
                    { id: 'lombok', name: 'Lombok' },
                    { id: 'bandung', name: 'Bandung' },
                    { id: 'raja-ampat', name: 'Raja Ampat' }
                ]);
                destinationInfo.textContent = 'Destinasi dimuat dari data cadangan (koneksi internet tidak tersedia).';
                document.getElementById('destinationSelect').dispatchEvent(new Event('change'));
            }
        });

        function renderDestinations(destinations) {
            loadedDestinations = destinations;
            destinations.forEach((destination) => {
                [destinationSelect, bookingDestination].forEach((select) => {
                    const option = document.createElement('option');
                    option.value = destination.name;
                    option.textContent = destination.name;
                    select.appendChild(option);
                });
            });
            renderBookings();
            if (previousDestination) {
                destinationSelect.value = previousDestination;
                if (destinationSelect.value) {
                    savedPreference.textContent = `Preferensi tersimpan: ${previousDestination}`;
                    const details = loadedDestinations.find((item) => item.name === previousDestination);
                    document.getElementById('destinationCard').hidden = false;
                    document.getElementById('destinationTitle').textContent = previousDestination;
                    document.getElementById('destinationDescription').textContent = details?.description || 'Destinasi menarik untuk rencana perjalananmu.';
                }
            }
        }

        function renderBookings() {
            const bookings = JSON.parse(localStorage.getItem('myhinkBookings') || '[]');
            bookingList.replaceChildren();
            if (bookings.length === 0) {
                bookingList.textContent = 'Belum ada reservasi tersimpan.';
                return;
            }

            const heading = document.createElement('h3');
            heading.textContent = 'Riwayat Reservasi';
            bookingList.appendChild(heading);
            bookings.slice().reverse().forEach((booking) => {
                const card = document.createElement('article');
                card.className = 'booking-item';
                const title = document.createElement('strong');
                title.textContent = `${booking.code} — ${booking.destination}`;
                const detail = document.createElement('p');
                detail.textContent = `${booking.name} · ${booking.date} · ${booking.email}`;
                card.append(title, detail);
                bookingList.appendChild(card);
            });
        }

        renderBookings();
    </script>
</body>
</html>
