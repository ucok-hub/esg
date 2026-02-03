<?php
$pageTitle = 'WIKA ESG - Inovasi Berkelanjutan';
$pageI18nKey = 'innovation.pageTitle';
$activePage = 'inovasi';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section
      class="relative h-[550px] bg-cover bg-center pt-20"
      style="background-image: url('images/inovasi/banner.jpg')"
    >
      <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30"></div>
      <div
        class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-start justify-center text-white"
      >
        <h1
          class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 tracking-tight leading-tight max-w-3xl"
          data-i18n="innovation.heroTitle"
        >
          Inovasi Berkelanjutan
        </h1>

        <p
          class="max-w-2xl text-base md:text-lg text-gray-100 font-light leading-relaxed"
          data-i18n="innovation.heroDesc"
        >
          Menghadirkan solusi inovatif untuk konstruksi yang lebih ramah lingkungan dan berkelanjutan.
        </p>
      </div>
    </section>

    <!-- Innovation Highlights -->
    <section class="bg-white py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4" data-i18n="innovation.highlightsTitle">
            Proyek Inovatif WIKA
          </h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Proyek-proyek unggulan yang menerapkan prinsip keberlanjutan
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Project 1: RDF Plant -->
          <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="images/banner/5.jpg" alt="RDF Plant" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <span class="inline-block px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full mb-3">Waste to Energy</span>
              <h3 class="text-xl font-bold text-white mb-2">RDF Plant</h3>
              <p class="text-gray-200 text-sm">Fasilitas RDF terbesar di Asia Tenggara, mengkonversi sampah menjadi energi.</p>
            </div>
          </div>

          <!-- Project 2: Kereta Cepat -->
          <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="images/banner/2.jpg" alt="High Speed Railway" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <span class="inline-block px-3 py-1 bg-blue-500 text-white text-xs font-semibold rounded-full mb-3">Transportasi</span>
              <h3 class="text-xl font-bold text-white mb-2">Kereta Cepat Whoosh</h3>
              <p class="text-gray-200 text-sm">Transportasi massa ramah lingkungan, mengurangi polusi dan emisi karbon.</p>
            </div>
          </div>

          <!-- Project 3: IKN -->
          <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="images/banner/3.jpg" alt="Istana IKN" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <span class="inline-block px-3 py-1 bg-amber-500 text-white text-xs font-semibold rounded-full mb-3">Smart City</span>
              <h3 class="text-xl font-bold text-white mb-2">Istana Negara IKN</h3>
              <p class="text-gray-200 text-sm">Pusat pemerintahan berbasis teknologi dan konsep kota hijau.</p>
            </div>
          </div>

          <!-- Project 4: SPAM -->
          <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="images/banner/6.jpg" alt="SPAM Jatiluhur" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <span class="inline-block px-3 py-1 bg-cyan-500 text-white text-xs font-semibold rounded-full mb-3">Air Bersih</span>
              <h3 class="text-xl font-bold text-white mb-2">SPAM Jatiluhur</h3>
              <p class="text-gray-200 text-sm">Infrastruktur air bersih untuk ketahanan air nasional.</p>
            </div>
          </div>

          <!-- Project 5: Pompa Banjir -->
          <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow">
            <div class="aspect-[4/3] overflow-hidden">
              <img src="images/banner/4.jpg" alt="Pompa Ancol" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <span class="inline-block px-3 py-1 bg-indigo-500 text-white text-xs font-semibold rounded-full mb-3">Mitigasi Bencana</span>
              <h3 class="text-xl font-bold text-white mb-2">Pompa Ancol Sentiong</h3>
              <p class="text-gray-200 text-sm">Sistem penanganan banjir untuk melindungi masyarakat Jakarta.</p>
            </div>
          </div>

          <!-- Project 6: Solar Panel -->
          <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow">
            <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center">
              <svg class="w-24 h-24 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <span class="inline-block px-3 py-1 bg-yellow-500 text-white text-xs font-semibold rounded-full mb-3">Energi Terbarukan</span>
              <h3 class="text-xl font-bold text-white mb-2">Panel Surya</h3>
              <p class="text-gray-200 text-sm">Implementasi panel surya di kantor pusat dan proyek.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Innovation Stats -->
    <section class="bg-gradient-to-r from-wikaBlue to-blue-600 py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center text-white">
          <div>
            <h3 class="text-5xl font-bold mb-2">50+</h3>
            <p class="text-blue-100">Proyek Berkelanjutan</p>
          </div>
          <div>
            <h3 class="text-5xl font-bold mb-2">25K</h3>
            <p class="text-blue-100">kWh Energi Surya</p>
          </div>
          <div>
            <h3 class="text-5xl font-bold mb-2">7.5%</h3>
            <p class="text-blue-100">Penurunan Emisi</p>
          </div>
          <div>
            <h3 class="text-5xl font-bold mb-2">15+</h3>
            <p class="text-blue-100">Penghargaan Inovasi</p>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
