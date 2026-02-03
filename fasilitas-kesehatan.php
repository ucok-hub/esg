<?php
$pageTitle = 'Fasilitas Kesehatan - WIKA ESG';
$pageI18nKey = 'social.healthFacilities';
$activePage = 'sosial';
$bodyClass = 'bg-slate-50';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section
      class="relative h-[400px] bg-cover bg-center pt-20"
      style="background-image: url('images/sosial/fasilitas-kesehatan.jpg')"
    >
      <div class="absolute inset-0 bg-black/50"></div>
      <div
        class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white"
      >
        <nav class="flex items-center gap-2 text-sm mb-6">
          <a href="index.php" class="hover:text-wikaBlue transition-colors">Beranda</a>
          <span>/</span>
          <a href="sosial.php" class="hover:text-wikaBlue transition-colors">Sosial</a>
          <span>/</span>
          <span class="text-wikaBlue">Fasilitas Kesehatan</span>
        </nav>
        <h1
          class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 tracking-tight"
          data-i18n="social.healthFacilities"
        >
          Fasilitas Kesehatan
        </h1>
        <p class="max-w-2xl text-gray-200 font-light">
          Penyediaan fasilitas kesehatan yang komprehensif untuk mendukung kesejahteraan pekerja
        </p>
      </div>
    </section>

    <!-- Content Section -->
    <section class="py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Main Content -->
          <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm">
              <h2 class="text-2xl font-bold text-gray-900 mb-6">Komitmen Kesehatan Pekerja</h2>
              <p class="text-gray-600 leading-relaxed mb-6">
                WIKA berkomitmen untuk menyediakan fasilitas kesehatan yang memadai bagi seluruh pekerja. 
                Hal ini meliputi penyediaan klinik kesehatan di lokasi proyek, pemeriksaan kesehatan berkala, 
                dan program promosi kesehatan.
              </p>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-green-50 rounded-xl p-6">
                  <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                  </div>
                  <h3 class="font-bold text-gray-900 mb-2">Klinik Proyek</h3>
                  <p class="text-gray-600 text-sm">Klinik kesehatan tersedia di setiap lokasi proyek besar</p>
                </div>
                
                <div class="bg-blue-50 rounded-xl p-6">
                  <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                  </div>
                  <h3 class="font-bold text-gray-900 mb-2">Medical Check-Up</h3>
                  <p class="text-gray-600 text-sm">Pemeriksaan kesehatan berkala untuk seluruh pekerja</p>
                </div>
              </div>
            </div>
            
            <div class="bg-white rounded-2xl p-8 shadow-sm">
              <h2 class="text-2xl font-bold text-gray-900 mb-6">Program Kesehatan</h2>
              <ul class="space-y-4">
                <li class="flex items-start gap-3">
                  <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </div>
                  <p class="text-gray-600">Pemeriksaan kesehatan sebelum kerja (Pre-Employment Medical Check-up)</p>
                </li>
                <li class="flex items-start gap-3">
                  <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </div>
                  <p class="text-gray-600">Pemeriksaan kesehatan berkala tahunan</p>
                </li>
                <li class="flex items-start gap-3">
                  <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </div>
                  <p class="text-gray-600">Program vaksinasi dan imunisasi</p>
                </li>
                <li class="flex items-start gap-3">
                  <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </div>
                  <p class="text-gray-600">Penyediaan P3K dan obat-obatan darurat</p>
                </li>
                <li class="flex items-start gap-3">
                  <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center shrink-0 mt-1">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </div>
                  <p class="text-gray-600">Kerjasama dengan rumah sakit rujukan</p>
                </li>
              </ul>
            </div>
          </div>
          
          <!-- Sidebar -->
          <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm">
              <h3 class="font-bold text-gray-900 mb-4">Halaman Terkait</h3>
              <ul class="space-y-3">
                <li>
                  <a href="komitmen-sistem-pengelolaan-k3.php" class="flex items-center gap-3 text-gray-600 hover:text-wikaBlue transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    Sistem Pengelolaan K3
                  </a>
                </li>
                <li>
                  <a href="pelatihan-sertifikasi-pembinaan.php" class="flex items-center gap-3 text-gray-600 hover:text-wikaBlue transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    Pelatihan & Sertifikasi
                  </a>
                </li>
                <li>
                  <a href="identifikasi-bahaya-pengendalian-risiko.php" class="flex items-center gap-3 text-gray-600 hover:text-wikaBlue transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    Identifikasi Bahaya
                  </a>
                </li>
              </ul>
            </div>
            
            <div class="bg-gradient-to-br from-wikaBlue to-blue-600 rounded-2xl p-6 text-white">
              <h3 class="font-bold mb-2">Butuh Bantuan?</h3>
              <p class="text-blue-100 text-sm mb-4">Hubungi tim K3 kami untuk informasi lebih lanjut</p>
              <a href="mailto:k3@wika.co.id" class="inline-block bg-white text-wikaBlue px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-50 transition-colors">
                Hubungi Kami
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
