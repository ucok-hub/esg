<?php
$pageTitle = 'WIKA ESG - Komunikasi & Publikasi';
$pageI18nKey = 'communication.pageTitle';
$activePage = 'komunikasi';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section
      class="relative h-[450px] bg-cover bg-center pt-20"
      style="background-image: url('images/komunikasi/banner.jpg')"
    >
      <div class="absolute inset-0 bg-black/50"></div>
      <div
        class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white"
      >
        <h1
          class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 tracking-tight leading-tight"
          data-i18n="communication.heroTitle"
        >
          Komunikasi & Publikasi
        </h1>

        <p
          class="max-w-4xl text-base md:text-lg text-gray-100 font-light leading-relaxed"
          data-i18n="communication.heroDesc"
        >
          Informasi terkini mengenai kegiatan dan pencapaian ESG WIKA
        </p>
      </div>
    </section>

    <!-- News Section -->
    <section class="bg-white py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4" data-i18n="communication.newsTitle">
            Berita Terkini
          </h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Update terbaru dari kegiatan keberlanjutan WIKA
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- News Card 1 -->
          <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow overflow-hidden group">
            <div class="aspect-video bg-gray-200 overflow-hidden">
              <img src="images/news/news1.jpg" alt="News 1" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="p-6">
              <span class="text-xs text-wikaBlue font-semibold uppercase tracking-wider">ESG</span>
              <h3 class="text-lg font-bold text-gray-900 mt-2 mb-3 line-clamp-2 group-hover:text-wikaBlue transition-colors">
                WIKA Raih Penghargaan ESG Terbaik 2024
              </h3>
              <p class="text-gray-600 text-sm line-clamp-3">
                PT Wijaya Karya (Persero) Tbk berhasil meraih penghargaan sebagai perusahaan dengan implementasi ESG terbaik...
              </p>
              <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                <span class="text-xs text-gray-400">20 Jan 2026</span>
                <a href="detail-berita.php" class="text-wikaBlue text-sm font-medium hover:underline">Baca Selengkapnya →</a>
              </div>
            </div>
          </article>

          <!-- News Card 2 -->
          <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow overflow-hidden group">
            <div class="aspect-video bg-gray-200 overflow-hidden">
              <img src="images/news/news2.jpg" alt="News 2" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="p-6">
              <span class="text-xs text-green-600 font-semibold uppercase tracking-wider">Lingkungan</span>
              <h3 class="text-lg font-bold text-gray-900 mt-2 mb-3 line-clamp-2 group-hover:text-wikaBlue transition-colors">
                Program Penanaman 10.000 Pohon di Area Proyek
              </h3>
              <p class="text-gray-600 text-sm line-clamp-3">
                Sebagai bentuk komitmen terhadap lingkungan, WIKA melaksanakan program penanaman pohon...
              </p>
              <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                <span class="text-xs text-gray-400">15 Jan 2026</span>
                <a href="detail-berita.php" class="text-wikaBlue text-sm font-medium hover:underline">Baca Selengkapnya →</a>
              </div>
            </div>
          </article>

          <!-- News Card 3 -->
          <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow overflow-hidden group">
            <div class="aspect-video bg-gray-200 overflow-hidden">
              <img src="images/news/news3.jpg" alt="News 3" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            </div>
            <div class="p-6">
              <span class="text-xs text-purple-600 font-semibold uppercase tracking-wider">Sosial</span>
              <h3 class="text-lg font-bold text-gray-900 mt-2 mb-3 line-clamp-2 group-hover:text-wikaBlue transition-colors">
                Pelatihan K3 untuk 5.000 Pekerja Konstruksi
              </h3>
              <p class="text-gray-600 text-sm line-clamp-3">
                WIKA mengadakan pelatihan keselamatan dan kesehatan kerja secara massal...
              </p>
              <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                <span class="text-xs text-gray-400">10 Jan 2026</span>
                <a href="detail-berita.php" class="text-wikaBlue text-sm font-medium hover:underline">Baca Selengkapnya →</a>
              </div>
            </div>
          </article>
        </div>

        <div class="text-center mt-12">
          <a href="#" class="inline-flex items-center gap-2 bg-wikaBlue text-white px-8 py-3 rounded-full font-medium hover:bg-blue-600 transition-colors">
            Lihat Semua Berita
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </a>
        </div>
      </div>
    </section>

    <!-- Publications Section -->
    <section class="bg-gray-50 py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4" data-i18n="communication.publicationsTitle">
            Publikasi & Laporan
          </h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Dokumen resmi terkait keberlanjutan WIKA
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <!-- Report Card 1 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Laporan Keberlanjutan 2024</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan tahunan keberlanjutan WIKA</p>
            <a href="#" class="text-wikaBlue text-sm font-medium hover:underline">Unduh PDF →</a>
          </div>

          <!-- Report Card 2 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Annual Report 2024</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan tahunan perusahaan</p>
            <a href="#" class="text-wikaBlue text-sm font-medium hover:underline">Unduh PDF →</a>
          </div>

          <!-- Report Card 3 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">GCG Report 2024</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan tata kelola perusahaan</p>
            <a href="#" class="text-wikaBlue text-sm font-medium hover:underline">Unduh PDF →</a>
          </div>

          <!-- Report Card 4 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">K3 Report 2024</h3>
            <p class="text-gray-600 text-sm mb-4">Laporan keselamatan kerja</p>
            <a href="#" class="text-wikaBlue text-sm font-medium hover:underline">Unduh PDF →</a>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
