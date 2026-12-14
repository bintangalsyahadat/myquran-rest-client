<?php
$pageTitle = 'Beranda & Jadwal Sholat';
include 'includes/header.php';
?>

<section class="rounded-3xl bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white p-6 sm:p-10 shadow-lg mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold mb-3">
                <i class="fa-solid fa-circle-check text-emerald-200"></i>
                REST Client &bull; PHP Native
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-2">MyQuran Islamic Platform</h1>
            <p class="text-emerald-50/90 text-sm sm:text-base max-w-xl">
                Aplikasi REST Client sederhana menggunakan Public API MyQuran &amp; eQuran untuk menampilkan Jadwal Sholat, Al-Qur'an, Doa Harian, dan Asmaul Husna.
            </p>
        </div>
        <div class="bg-white/15 backdrop-blur-md rounded-2xl px-5 py-4 text-center min-w-[180px]">
            <p class="text-xs uppercase tracking-wider text-emerald-100 font-semibold mb-1">Waktu Lokal</p>
            <p id="realtimeClock" class="text-3xl font-extrabold tabular-nums">--:--:--</p>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
            <i class="fa-solid fa-clock"></i>
        </div>
        <h2 class="font-bold text-lg mb-1">Jadwal Sholat</h2>
        <p class="text-sm text-slate-500">Jadwal 8 waktu sholat se-Indonesia &amp; pencarian kota.</p>
    </div>

    <a href="quran.php" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all block">
        <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-4">
            <i class="fa-solid fa-book-quran"></i>
        </div>
        <h2 class="font-bold text-lg mb-1">Al-Qur'an Digital</h2>
        <p class="text-sm text-slate-500">114 Surah, terjemahan Indonesia, &amp; audio murottal.</p>
    </a>

    <a href="doa.php" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all block">
        <div class="w-11 h-11 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center mb-4">
            <i class="fa-solid fa-hands-praying"></i>
        </div>
        <h2 class="font-bold text-lg mb-1">Doa Harian</h2>
        <p class="text-sm text-slate-500">Kumpulan doa harian lengkap dengan transliterasi Latin.</p>
    </a>

    <a href="asmaul-husna.php" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all block">
        <div class="w-11 h-11 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center mb-4">
            <i class="fa-solid fa-moon"></i>
        </div>
        <h2 class="font-bold text-lg mb-1">Asmaul Husna</h2>
        <p class="text-sm text-slate-500">99 Nama Agung Allah &amp; konversi Kalender Hijriah.</p>
    </a>
</section>

<script>
    function updateClock() {
        const el = document.getElementById('realtimeClock');
        if (!el) return;
        const now = new Date();
        el.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>

<?php include 'includes/footer.php'; ?>
