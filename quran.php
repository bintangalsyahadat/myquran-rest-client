<?php
$pageTitle = "Al-Qur'an Digital & Audio Murottal";
include 'includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
  
  <!-- HERO BANNER -->
  <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-amber-700 via-amber-800 to-slate-900 text-white p-7 sm:p-12 shadow-2xl shadow-amber-950/20 border border-amber-500/20">
    <div class="absolute -top-24 -left-24 w-72 h-72 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-orange-400/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-10 text-[260px] pointer-events-none font-arabic select-none">
      القرآن
    </div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
      <div class="space-y-4 max-w-2xl">
        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-amber-200 text-xs font-semibold tracking-wide">
          <i class="fa-solid fa-book-open"></i> 114 Surah Lengkap
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
          Kalamullah Penenang Jiwa, <br>
          <span class="bg-gradient-to-r from-amber-300 via-orange-200 to-yellow-100 bg-clip-text text-transparent">Baca & Dengarkan.</span>
        </h1>
        <p class="text-amber-100/80 text-sm sm:text-base leading-relaxed">
          Teks Arab berharakat jelas, transliterasi Latin untuk pemula, terjemahan Indonesia, serta pemutar audio per ayat yang interaktif.
        </p>
      </div>

      <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-6 min-w-[260px] shadow-xl text-center flex flex-col justify-center">
        <div class="w-12 h-12 rounded-2xl bg-amber-500/30 text-amber-300 flex items-center justify-center text-xl mx-auto mb-2">
          <i class="fa-solid fa-book-quran"></i>
        </div>
        <div class="text-xl font-extrabold text-white">114 Surah</div>
        <div class="text-xs text-amber-200/80 mt-1">Makkiyyah & Madaniyyah</div>
      </div>
    </div>
  </div>

  <!-- HEADER BAR & SEARCH BAR SECTION (Hidden secara default, hanya tampil jika data surah berhasil dimuat) -->
  <section id="surahHeaderSection" class="hidden glass-card rounded-3xl p-4 sm:p-6 shadow-sm space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <!-- Title & Badge -->
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-lg shadow-inner shrink-0">
            <i class="fa-solid fa-list"></i>
          </div>
          <div>
            <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Daftar Surah Al-Qur'an</h2>
            <p class="text-xs text-slate-400">Pilih surah untuk membaca ayat-ayatnya</p>
          </div>
        </div>
        <!-- Badge di mobile sebaris dengan judul -->
        <span id="surahCountBadge" class="md:hidden text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-100 px-3 py-1 rounded-xl shrink-0 whitespace-nowrap">
          114 Surah
        </span>
      </div>

      <!-- Search Input & Badge Desktop -->
      <div class="flex items-center gap-3 w-full md:w-auto">
        <div class="relative w-full md:w-80">
          <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input 
            type="text" 
            id="searchSurahInput" 
            placeholder="Cari surah (contoh: Yasin, Al-Kahf, 18)..." 
            class="w-full pl-11 pr-10 py-2.5 bg-white border border-slate-200/90 rounded-2xl text-xs sm:text-sm focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-600 transition shadow-sm"
          >
          <!-- Tombol Clear Search -->
          <button id="clearSearchBtn" type="button" class="hidden absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs transition">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <!-- Badge di desktop -->
        <div id="surahCountBadgeDesktop" class="hidden md:inline-flex text-xs font-bold text-amber-700 bg-amber-50 border border-amber-100 px-4 py-2.5 rounded-2xl shrink-0 whitespace-nowrap">
          Total: 114 Surah
        </div>
      </div>
    </div>

    <!-- FILTER TABS: SEMUA, MAKKIYYAH, MADANIYYAH -->
    <div class="pt-2 border-t border-slate-100 flex items-center gap-2 overflow-x-auto no-scrollbar">
      <button type="button" onclick="filterByRevelation('all')" id="filterTab-all" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-amber-600 text-white shadow-sm shadow-amber-600/20">
        Semua (114)
      </button>
      <button type="button" onclick="filterByRevelation('makkiyyah')" id="filterTab-makkiyyah" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 text-slate-600 hover:bg-slate-200">
        Makkiyyah (86)
      </button>
      <button type="button" onclick="filterByRevelation('madaniyyah')" id="filterTab-madaniyyah" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 text-slate-600 hover:bg-slate-200">
        Madaniyyah (28)
      </button>
    </div>
  </section>

  <!-- GRID LIST 114 SURAH -->
  <section class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" id="surahGrid">
      <div class="col-span-full py-16 text-center text-slate-400">
        <i class="fa-solid fa-spinner fa-spin text-2xl mr-2 text-amber-600"></i> Mengambil 114 surah dari API...
      </div>
    </div>
  </section>

</div>

<script>
  let allSurahs = [];

  // Fetch 114 Surah dari REST API MyQuran
  async function loadSurahList() {
    const grid = document.getElementById('surahGrid');
    const headerSection = document.getElementById('surahHeaderSection');
    const badgeMobile = document.getElementById('surahCountBadge');
    const badgeDesktop = document.getElementById('surahCountBadgeDesktop');

    if (headerSection) headerSection.classList.add('hidden');
    grid.innerHTML = `
      <div class="col-span-full py-16 text-center text-slate-400">
        <i class="fa-solid fa-spinner fa-spin text-2xl mr-2 text-amber-600"></i> Mengambil 114 surah dari API...
      </div>
    `;

    try {
      const res = await fetch('https://api.myquran.com/v2/quran/surat/semua');
      const data = await res.json();

      if (data.status && data.data && data.data.length > 0) {
        allSurahs = data.data;
        if (badgeMobile) badgeMobile.textContent = `${allSurahs.length} Surah`;
        if (badgeDesktop) badgeDesktop.textContent = `Total: ${allSurahs.length} Surah`;
        if (headerSection) headerSection.classList.remove('hidden');
        renderSurahs(allSurahs);
      } else {
        if (headerSection) headerSection.classList.add('hidden');
        grid.innerHTML = `
          <div class="col-span-full py-16 px-4">
            <div class="max-w-md mx-auto text-center bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm space-y-4">
              <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-2xl mx-auto shadow-inner">
                <i class="fa-solid fa-triangle-exclamation"></i>
              </div>
              <div class="space-y-1">
                <h3 class="font-extrabold text-base text-slate-900">Gagal Memuat Daftar Surah</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                  Terjadi kendala saat mengambil data dari server API MyQuran. Silakan periksa koneksi internet Anda.
                </p>
              </div>
              <button onclick="loadSurahList()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-md shadow-amber-600/20 hover:scale-105 active:scale-95 transition-all">
                <i class="fa-solid fa-rotate-right"></i>
                <span>Coba Muat Ulang</span>
              </button>
            </div>
          </div>
        `;
      }
    } catch (err) {
      console.error(err);
      if (headerSection) headerSection.classList.add('hidden');
      grid.innerHTML = `
        <div class="col-span-full py-16 px-4">
          <div class="max-w-md mx-auto text-center bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
              <i class="fa-solid fa-wifi"></i>
            </div>
            <div class="space-y-1">
              <h3 class="font-extrabold text-base text-slate-900">Koneksi Internet Terputus</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Tidak dapat terhubung ke server. Pastikan perangkat Anda terhubung ke internet dan coba lagi.
              </p>
            </div>
            <button onclick="loadSurahList()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-md shadow-amber-600/20 hover:scale-105 active:scale-95 transition-all">
              <i class="fa-solid fa-rotate-right"></i>
              <span>Coba Lagi</span>
            </button>
          </div>
        </div>
      `;
    }
  }

  // Render Card Surah Grid
  function renderSurahs(surahs) {
    const grid = document.getElementById('surahGrid');
    const badgeMobile = document.getElementById('surahCountBadge');
    const badgeDesktop = document.getElementById('surahCountBadgeDesktop');

    if (badgeMobile) badgeMobile.textContent = `${surahs.length} Surah`;
    if (badgeDesktop) badgeDesktop.textContent = `Total: ${surahs.length} Surah`;

    if (surahs.length === 0) {
      grid.innerHTML = `
        <div class="col-span-full py-16 px-4">
          <div class="max-w-md mx-auto text-center bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
              <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div class="space-y-1">
              <h3 class="font-extrabold text-base text-slate-900">Surah Tidak Ditemukan</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Tidak ada nama surah, arti, atau nomor yang cocok dengan kata kunci pencarian Anda.
              </p>
            </div>
            <button onclick="clearSearch()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all">
              <i class="fa-solid fa-xmark"></i>
              <span>Bersihkan Pencarian</span>
            </button>
          </div>
        </div>
      `;
      return;
    }

    grid.innerHTML = surahs.map(s => {
      const nomor = s.number || s.nomor;
      const namaLatin = s.name_id || s.name_en || s.nama_latin;
      const namaArab = s.name_short || s.nama || '';
      const arti = s.translation_id || s.arti || '';
      const totalAyat = s.number_of_verses || s.jumlah_ayat || 0;
      const tempatTurun = s.revelation_id || s.tempat_turun || '';

      return `
        <div class="group relative overflow-hidden bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-amber-400/80 hover:-translate-y-1 transition-all flex items-center justify-between cursor-pointer">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 font-extrabold flex items-center justify-center text-sm group-hover:bg-amber-600 group-hover:text-white transition-all shadow-inner">
              ${nomor}
            </div>
            <div>
              <h3 class="font-extrabold text-base text-slate-900 group-hover:text-amber-700 transition">${namaLatin}</h3>
              <p class="text-xs text-slate-400 mt-0.5">${arti} &bull; <span class="font-semibold text-slate-600">${totalAyat} Ayat</span></p>
            </div>
          </div>
          <div class="text-right">
            <div class="font-arabic text-2xl font-bold text-slate-800 group-hover:text-amber-800 transition">${namaArab}</div>
            <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider mt-1">${tempatTurun}</div>
          </div>
        </div>
      `;
    }).join('');
  }

  let currentFilterRevelation = 'all';

  // Filter Pills: Semua, Makkiyyah, Madaniyyah
  function filterByRevelation(type) {
    currentFilterRevelation = type;
    
    // Update styling tabs
    ['all', 'makkiyyah', 'madaniyyah'].forEach(tab => {
      const btn = document.getElementById(`filterTab-${tab}`);
      if (!btn) return;
      if (tab === type) {
        btn.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-amber-600 text-white shadow-sm shadow-amber-600/20';
      } else {
        btn.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 text-slate-600 hover:bg-slate-200';
      }
    });

    applySurahFilters();
  }

  function applySurahFilters() {
    const keyword = (searchInput ? searchInput.value : '').toLowerCase().trim();

    const filtered = allSurahs.filter(s => {
      const namaLatin = (s.name_id || s.nama_latin || '').toLowerCase();
      const arti = (s.translation_id || s.arti || '').toLowerCase();
      const nomor = String(s.number || s.nomor);
      const tempatTurun = (s.revelation_id || s.tempat_turun || '').toLowerCase();

      // Cocokkan keyword
      const matchKeyword = !keyword || namaLatin.includes(keyword) || arti.includes(keyword) || nomor === keyword;

      // Cocokkan tempat turun
      let matchRevelation = true;
      if (currentFilterRevelation === 'makkiyyah') {
        matchRevelation = tempatTurun.includes('makki') || tempatTurun.includes('mekah');
      } else if (currentFilterRevelation === 'madaniyyah') {
        matchRevelation = tempatTurun.includes('madani') || tempatTurun.includes('madinah');
      }

      return matchKeyword && matchRevelation;
    });

    renderSurahs(filtered);
  }

  // Real-time Search Filter Surah
  const searchInput = document.getElementById('searchSurahInput');
  const clearBtn = document.getElementById('clearSearchBtn');

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const keyword = e.target.value.toLowerCase().trim();

      // Tampilkan/sembunyikan tombol clear
      if (clearBtn) {
        if (keyword.length > 0) {
          clearBtn.classList.remove('hidden');
        } else {
          clearBtn.classList.add('hidden');
        }
      }

      applySurahFilters();
    });
  }

  function clearSearch() {
    if (searchInput) {
      searchInput.value = '';
      if (clearBtn) clearBtn.classList.add('hidden');
      applySurahFilters();
      searchInput.focus();
    }
  }

  if (clearBtn) {
    clearBtn.addEventListener('click', clearSearch);
  }

  loadSurahList();
</script>

<?php include 'includes/footer.php'; ?>
