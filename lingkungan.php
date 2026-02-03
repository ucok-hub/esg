<?php
$pageTitle = 'WIKA ESG - Komitmen Lingkungan';
$pageI18nKey = 'environment.pageTitle';
$activePage = 'lingkungan';
$useSwiper = true;
include 'includes/header.php';
?>

<style>
    .bg-orange-custom { background-color: #fd7e14; }
    .text-orange-custom { color: #fd7e14; }
    .bg-blue-custom { background-color: #0ea5e9; }
    .bg-green-custom { background-color: #22c55e; }
    .text-green-custom { color: #22c55e; }
</style>

    <!-- Hero Section -->
    <section
      class="relative h-[550px] bg-cover bg-center pt-20"
      style="background-image: url('images/lingkungan/banner.jpg')"
    >
      <div class="absolute inset-0 bg-[#1018281A]"></div>
      <div
        class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white"
      >
        <h1
          class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 tracking-tight leading-tight"
          data-i18n="environment.heroTitle"
        >
          Komitmen Lingkungan Berkelanjutan
        </h1>

        <p
          class="max-w-4xl text-base md:text-lg text-gray-100 font-light leading-relaxed"
          data-i18n="environment.heroDesc"
        >
          Setiap langkah operasional WIKA diarahkan untuk mewujudkan lingkungan
          berkelanjutan. Pemanfaatan penerapan aksi iklim yang nyata, efisiensi
          penggunaan sumber daya, pengelolaan limbah dan polutan dengan
          disiplin, hingga pelestarian biodiversitas dan ekosistem, merupakan
          beberapa strategi yang ditempuh.
        </p>
      </div>
    </section>

    <!-- Stats -->
    <section class="bg-white py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <!-- Card 1: Penurunan Emisi Karbon -->
          <div
            class="bg-white border border-gray-100 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] p-6 flex flex-col h-full hover:shadow-lg transition-shadow"
          >
            <div
              class="w-11 h-11 bg-orange-500 rounded-xl flex items-center justify-center mb-5 text-white shrink-0"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 9.293a1 1 0 011.414 0L10 12.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <h3 class="text-2xl font-semibold text-gray-900 mb-2" data-i18n="environment.stats.carbonReductionValue">7,5%</h3>
            <p class="text-gray-700 font-medium mb-3 leading-snug text-sm" data-i18n="environment.stats.carbonReduction">
              Penurunan Emisi Karbon Cakupan 1, 2
            </p>
            <p class="text-xs text-gray-400 mt-auto" data-i18n="environment.stats.carbonReductionTarget">target tahun 2030</p>
          </div>

          <!-- Card 2: Jumlah Air Bersih Dikonsumsi -->
          <div
            class="bg-white border border-gray-100 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] p-6 flex flex-col h-full hover:shadow-lg transition-shadow"
          >
            <div
              class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center mb-5 text-white shrink-0"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v4a1 1 0 002 0V5z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <h3 class="text-2xl font-semibold text-gray-900 mb-2" data-i18n="environment.stats.waterConsumptionValue">
              13.649 Megaliter
            </h3>
            <p class="text-gray-700 font-medium mb-3 leading-snug text-sm" data-i18n="environment.stats.waterConsumption">
              Jumlah Air Bersih Dikonsumsi
            </p>
            <p class="text-xs text-gray-400 mt-auto" data-i18n="environment.stats.waterConsumptionLocation">
              di Kantor Pusat dan Proyek
            </p>
          </div>

          <!-- Card 3: Penggunaan Panel Surya -->
          <div
            class="bg-white border border-gray-100 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] p-6 flex flex-col h-full hover:shadow-lg transition-shadow"
          >
            <div
              class="w-11 h-11 bg-green-500 rounded-xl flex items-center justify-center mb-5 text-white shrink-0"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1z"></path>
              </svg>
            </div>
            <h3 class="text-2xl font-semibold text-gray-900 mb-2" data-i18n="environment.stats.solarPanelValue">
              25.756 kWh
            </h3>
            <p class="text-gray-700 font-medium mb-3 leading-snug text-sm" data-i18n="environment.stats.solarPanel">
              Penggunaan Panel Surya
            </p>
            <p class="text-xs text-gray-400 mt-auto" data-i18n="environment.stats.solarPanelYear">pada 2024</p>
          </div>

          <!-- Card 4: Limbah Cair Didaur Ulang -->
          <div
            class="bg-white border border-gray-100 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] p-6 flex flex-col h-full hover:shadow-lg transition-shadow"
          >
            <div
              class="w-11 h-11 rounded-xl flex items-center justify-center mb-5 text-white shrink-0"
              style="background: linear-gradient(135deg, #ec4899 0%, #a855f7 100%);"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <h3 class="text-2xl font-semibold text-gray-900 mb-2" data-i18n="environment.stats.wasteRecycledValue">
              4.364,8 Liter
            </h3>
            <p class="text-gray-700 font-medium mb-3 leading-snug text-sm" data-i18n="environment.stats.wasteRecycled">
              Limbah Cair Didaur Ulang
            </p>
            <p class="text-xs text-gray-400 mt-auto" data-i18n="environment.stats.wasteRecycledLocation">
              dari limbah total di kantor pusat
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Main Content Section -->
    <section class="bg-gray-50 py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12" data-i18n="environment.managementTitle">
          Manajemen Lingkungan
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Card 1 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Kebijakan Lingkungan</h3>
            <p class="text-gray-600 text-sm">Implementasi kebijakan lingkungan yang komprehensif untuk operasi berkelanjutan.</p>
          </div>
          
          <!-- Card 2 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Efisiensi Energi</h3>
            <p class="text-gray-600 text-sm">Optimalisasi penggunaan energi dan transisi ke sumber energi terbarukan.</p>
          </div>
          
          <!-- Card 3 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Pengelolaan Air</h3>
            <p class="text-gray-600 text-sm">Konservasi dan pengelolaan air yang bertanggung jawab di seluruh operasi.</p>
          </div>
          
          <!-- Card 4 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Pengelolaan Limbah</h3>
            <p class="text-gray-600 text-sm">Sistem pengelolaan limbah terintegrasi dengan prinsip reduce, reuse, recycle.</p>
          </div>
          
          <!-- Card 5 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Biodiversitas</h3>
            <p class="text-gray-600 text-sm">Pelestarian keanekaragaman hayati di area operasi dan sekitarnya.</p>
          </div>
          
          <!-- Card 6 -->
          <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Strategi Iklim</h3>
            <p class="text-gray-600 text-sm">Komitmen pengurangan emisi karbon sesuai target Paris Agreement.</p>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
