<?php
$pageTitle = 'WIKA ESG - Tata Kelola';
$pageI18nKey = 'governance.pageTitle';
$activePage = 'tata-kelola';
$additionalCss = 'assets/tata-kelola.css';
$additionalJs = 'assets/tata-kelola.js';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section
      class="relative h-[550px] bg-cover bg-center pt-20"
      style="background-image: url('images/tata-kelola/banner.jpg')"
    >
      <div class="absolute inset-0 bg-black/40"></div>
      <div
        class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white"
      >
        <h1
          class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 tracking-tight leading-tight"
          data-i18n="governance.heroTitle"
        >
          Tata Kelola Perusahaan yang Baik
        </h1>

        <p
          class="max-w-4xl text-base md:text-lg text-gray-100 font-light leading-relaxed"
          data-i18n="governance.heroDesc"
        >
          WIKA menerapkan prinsip-prinsip tata kelola perusahaan yang baik (Good Corporate Governance) 
          untuk memastikan transparansi, akuntabilitas, dan keberlanjutan bisnis.
        </p>
      </div>
    </section>

    <!-- GCG Principles Section -->
    <section class="bg-white py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4" data-i18n="governance.principlesTitle">
            Prinsip Tata Kelola
          </h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Lima pilar tata kelola perusahaan yang baik
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
          <!-- Transparency -->
          <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Transparansi</h3>
            <p class="text-gray-600 text-sm">Keterbukaan informasi yang relevan dan akurat</p>
          </div>

          <!-- Accountability -->
          <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Akuntabilitas</h3>
            <p class="text-gray-600 text-sm">Kejelasan fungsi dan pertanggungjawaban</p>
          </div>

          <!-- Responsibility -->
          <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
            <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Responsibilitas</h3>
            <p class="text-gray-600 text-sm">Kepatuhan terhadap peraturan perundang-undangan</p>
          </div>

          <!-- Independence -->
          <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
            <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Independensi</h3>
            <p class="text-gray-600 text-sm">Pengelolaan tanpa dominasi pihak manapun</p>
          </div>

          <!-- Fairness -->
          <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow">
            <div class="w-16 h-16 bg-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
              </svg>
            </div>
            <h3 class="font-bold text-gray-900 mb-2">Kewajaran</h3>
            <p class="text-gray-600 text-sm">Kesetaraan dalam memenuhi hak stakeholder</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Related Pages Section -->
    <section class="bg-gray-50 py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">
            Area Tata Kelola
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Transparansi & Pelaporan -->
          <a href="transparansi-pelaporan-etika.php" class="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all">
            <div class="flex items-start gap-4">
              <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-wikaBlue transition-colors">Transparansi & Pelaporan</h3>
                <p class="text-gray-600">Keterbukaan informasi dan pelaporan keuangan yang akurat dan tepat waktu.</p>
              </div>
            </div>
          </a>

          <!-- Etika Bisnis -->
          <a href="transparansi-pelaporan-etika.php" class="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all">
            <div class="flex items-start gap-4">
              <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
              </div>
              <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-wikaBlue transition-colors">Etika Bisnis</h3>
                <p class="text-gray-600">Penerapan standar etika bisnis dan anti-korupsi yang ketat.</p>
              </div>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Score Section -->
    <section class="bg-white py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 rounded-3xl p-8 md:p-12">
          <div class="flex flex-col md:flex-row items-center justify-between gap-8">
            <div>
              <h3 class="text-2xl font-bold text-gray-900 mb-2">Skor Tata Kelola S&P Global</h3>
              <p class="text-gray-600">Pencapaian WIKA dalam penilaian tata kelola perusahaan</p>
            </div>
            <div class="text-center">
              <div class="w-32 h-32 bg-amber-400 rounded-full flex items-center justify-center">
                <span class="text-4xl font-bold text-white">47</span>
              </div>
              <p class="text-gray-600 mt-2">Governance Score</p>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
