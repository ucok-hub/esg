<?php
$pageTitle = 'WIKA ESG - Komitmen Sosial';
$pageI18nKey = 'social.pageTitle';
$activePage = 'sosial';
$useSwiper = true;
include 'includes/header.php';
?>

<style>
    .hero-card-glass {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
</style>

    <!-- Hero Section -->
    <section
      class="relative h-[550px] bg-cover bg-center pt-20"
      style="background-image: url('images/sosial/banner.jpg')"
    >
      <div class="absolute inset-0 bg-black/40"></div>
      <div
        class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white"
      >
        <h1
          class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 tracking-tight leading-tight"
          data-i18n="social.heroTitle"
        >
          Komitmen Sosial
        </h1>

        <p
          class="max-w-4xl text-base md:text-lg text-gray-100 font-light leading-relaxed"
          data-i18n="social.heroDesc"
        >
          WIKA berkomitmen untuk menciptakan dampak sosial positif melalui berbagai program yang 
          mendukung kesejahteraan karyawan, masyarakat, dan pemangku kepentingan lainnya.
        </p>
      </div>
    </section>

    <!-- Social Programs Section -->
    <section class="bg-white py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4" data-i18n="social.programsTitle">
            Program Sosial WIKA
          </h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Berbagai inisiatif untuk mendukung pembangunan sosial yang berkelanjutan
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- K3 Section -->
          <a href="komitmen-sistem-pengelolaan-k3.php" class="group bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 hover:shadow-xl transition-all">
            <div class="w-14 h-14 bg-blue-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Kesehatan & Keselamatan Kerja</h3>
            <p class="text-gray-600 text-sm">Sistem manajemen K3 yang komprehensif untuk melindungi seluruh pekerja.</p>
          </a>

          <!-- Fasilitas Kesehatan -->
          <a href="fasilitas-kesehatan.php" class="group bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 hover:shadow-xl transition-all">
            <div class="w-14 h-14 bg-green-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Fasilitas Kesehatan</h3>
            <p class="text-gray-600 text-sm">Penyediaan fasilitas kesehatan untuk mendukung kesejahteraan pekerja.</p>
          </a>

          <!-- Pelatihan -->
          <a href="pelatihan-sertifikasi-pembinaan.php" class="group bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 hover:shadow-xl transition-all">
            <div class="w-14 h-14 bg-purple-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Pelatihan & Sertifikasi</h3>
            <p class="text-gray-600 text-sm">Program pengembangan kompetensi dan sertifikasi karyawan.</p>
          </a>

          <!-- Identifikasi Bahaya -->
          <a href="identifikasi-bahaya-pengendalian-risiko.php" class="group bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-6 hover:shadow-xl transition-all">
            <div class="w-14 h-14 bg-orange-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Identifikasi Bahaya</h3>
            <p class="text-gray-600 text-sm">Sistem identifikasi dan pengendalian risiko yang efektif.</p>
          </a>

          <!-- Komunikasi K3 -->
          <a href="komunikasi-k3-keterlibatan-pekerja.php" class="group bg-gradient-to-br from-cyan-50 to-blue-50 rounded-2xl p-6 hover:shadow-xl transition-all">
            <div class="w-14 h-14 bg-cyan-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Komunikasi K3</h3>
            <p class="text-gray-600 text-sm">Keterlibatan pekerja dalam program keselamatan kerja.</p>
          </a>

          <!-- Monitoring -->
          <a href="monitoring-evaluasi-kinerja.php" class="group bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 hover:shadow-xl transition-all">
            <div class="w-14 h-14 bg-indigo-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Monitoring & Evaluasi</h3>
            <p class="text-gray-600 text-sm">Pemantauan dan evaluasi kinerja sosial secara berkala.</p>
          </a>
        </div>
      </div>
    </section>

    <!-- Statistics Section -->
    <section class="bg-gray-50 py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
          <div>
            <h3 class="text-4xl font-bold text-wikaBlue mb-2">79</h3>
            <p class="text-gray-600">Skor Sosial S&P Global</p>
          </div>
          <div>
            <h3 class="text-4xl font-bold text-wikaBlue mb-2">10,000+</h3>
            <p class="text-gray-600">Karyawan Terlatih</p>
          </div>
          <div>
            <h3 class="text-4xl font-bold text-wikaBlue mb-2">98%</h3>
            <p class="text-gray-600">Tingkat Kepatuhan K3</p>
          </div>
          <div>
            <h3 class="text-4xl font-bold text-wikaBlue mb-2">500+</h3>
            <p class="text-gray-600">Program CSR</p>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
