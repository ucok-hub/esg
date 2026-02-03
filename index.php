<?php
$pageTitle = 'WIKA ESG - Beranda';
$pageI18nKey = 'hero.mainTitle';
$useSwiper = true;
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <main class="pt-20">
      <div class="swiper mySwiper h-[calc(100vh-80px)] w-full group relative">
        <div class="swiper-wrapper">
          <!-- Slide 1: Wikasatrian -->
          <div class="swiper-slide relative flex items-center justify-center">
            <img
              src="images/banner/1.jpg"
              alt="WIKASATRIAN"
              class="absolute inset-0 w-full h-full object-cover"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"
            ></div>
            <div
              class="relative z-10 container mx-auto px-4 text-center max-w-5xl -mt-40 md:-mt-56 lg:-mt-72"
            >
              <h1
                class="text-2xl md:text-3xl lg:text-[49px] font-bold text-white leading-tight md:leading-snug mb-10 drop-shadow-lg"
                data-i18n="hero.slide1Title"
              >
                Memimpin Infrastruktur Berkelanjutan <br />
                untuk Indonesia dan Dunia
              </h1>
              <p
                class="text-base md:text-lg text-white/90 max-w-4xl mx-auto leading-loose drop-shadow-md font-light"
                data-i18n="hero.slide1Desc"
              >
                Setiap proyek WIKA mengutamakan inovasi dan praktik ramah
                lingkungan. Hal ini sejalan dengan tujuan untuk menjadi pemimpin
                infrastruktur berkelanjutan, baik di Indonesia dan mancanegara.
              </p>
            </div>
            <div class="absolute bottom-28 z-10 w-full text-center">
              <p
                class="text-xs text-white drop-shadow-md mb-1 uppercase tracking-widest"
                data-i18n="hero.slide1Caption"
              >
                WIKASATRIAN
              </p>
            </div>
          </div>

          <!-- Slide 2: High Speed Railway -->
          <div class="swiper-slide relative flex items-center justify-center">
            <img
              src="images/banner/2.jpg"
              alt="Kereta Cepat Whoosh"
              class="absolute inset-0 w-full h-full object-cover"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"
            ></div>
            <div
              class="relative z-10 container mx-auto px-4 text-center max-w-5xl -mt-40 md:-mt-56 lg:-mt-72"
            >
              <h1
                class="text-2xl md:text-3xl lg:text-[49px] font-bold text-white leading-tight md:leading-snug mb-10 drop-shadow-lg"
                data-i18n="hero.slide2Title"
              >
                Melesat tanpa Polusi
              </h1>
              <p
                class="text-base md:text-lg text-white/90 max-w-4xl mx-auto leading-loose drop-shadow-md font-light"
                data-i18n="hero.slide2Desc"
              >
                Perjalanan lebih cepat membuat kita punya waktu untuk keluarga,
                bisnis, dan masa depan yang lebih baik. Sebuah langkah untuk
                transportasi yang bersih, mengurangi polusi, dan percepatan
                perjalanan antarkota.
              </p>
            </div>
            <div class="absolute bottom-28 z-10 w-full text-center">
              <p
                class="text-xs text-white drop-shadow-md mb-1 uppercase tracking-widest"
                data-i18n="hero.slide2Caption"
              >
                High Speed Railway (Kereta Cepat Whoosh)
              </p>
            </div>
          </div>

          <!-- Slide 3: Istana Negara IKN -->
          <div class="swiper-slide relative flex items-center justify-center">
            <img
              src="images/banner/3.jpg"
              alt="Istana Negara IKN"
              class="absolute inset-0 w-full h-full object-cover"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"
            ></div>
            <div
              class="relative z-10 container mx-auto px-4 text-center max-w-5xl -mt-40 md:-mt-56 lg:-mt-72"
            >
              <h1
                class="text-2xl md:text-3xl lg:text-[49px] font-bold text-white leading-tight md:leading-snug mb-10 drop-shadow-lg"
                data-i18n="hero.slide3Title"
              >
                Membangun Nusantara yang Cerdas dan Hijau
              </h1>
              <p
                class="text-base md:text-lg text-white/90 max-w-4xl mx-auto leading-loose drop-shadow-md font-light"
                data-i18n="hero.slide3Desc"
              >
                WIKA Menghadirkan Istana Kepresidenan IKN sebagai pusat
                pemerintahan yang berbasis teknologi dan juga berkelanjutan.
              </p>
            </div>
            <div class="absolute bottom-28 z-10 w-full text-center">
              <p
                class="text-xs text-white drop-shadow-md mb-1 uppercase tracking-widest"
                data-i18n="hero.slide3Caption"
              >
                Istana Negara IKN
              </p>
            </div>
          </div>

          <!-- Slide 4: Pompa Ancol Sentiong -->
          <div class="swiper-slide relative flex items-center justify-center">
            <img
              src="images/banner/4.jpg"
              alt="Pompa Ancol Sentiong"
              class="absolute inset-0 w-full h-full object-cover"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"
            ></div>
            <div
              class="relative z-10 container mx-auto px-4 text-center max-w-5xl -mt-40 md:-mt-56 lg:-mt-72"
            >
              <h1
                class="text-2xl md:text-3xl lg:text-[49px] font-bold text-white leading-tight md:leading-snug mb-10 drop-shadow-lg"
                data-i18n="hero.slide4Title"
              >
                Menanggulangi Banjir, Melindungi Masa Depan
              </h1>
              <p
                class="text-base md:text-lg text-white/90 max-w-4xl mx-auto leading-loose drop-shadow-md font-light"
                data-i18n="hero.slide4Desc"
              >
                Mengurangi potensi banjir dengan infrastruktur air yang kokoh
                dan berkelanjutan. Membantu masyarakat agar tetap efektif, WIKA
                membangun sistem pengelolan air yang handal demi mencegah
                bencana alam.
              </p>
            </div>
            <div class="absolute bottom-28 z-10 w-full text-center">
              <p
                class="text-xs text-white drop-shadow-md mb-1 uppercase tracking-widest"
                data-i18n="hero.slide4Caption"
              >
                Pompa Ancol Sentiong
              </p>
            </div>
          </div>

          <!-- Slide 5: RDF Plant -->
          <div class="swiper-slide relative flex items-center justify-center">
            <img
              src="images/banner/5.jpg"
              alt="RDF Plant"
              class="absolute inset-0 w-full h-full object-cover"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"
            ></div>
            <div
              class="relative z-10 container mx-auto px-4 text-center max-w-5xl -mt-40 md:-mt-56 lg:-mt-72"
            >
              <h1
                class="text-2xl md:text-3xl lg:text-[49px] font-bold text-white leading-tight md:leading-snug mb-10 drop-shadow-lg"
                data-i18n="hero.slide5Title"
              >
                Konversi Sampah menjadi Energi
              </h1>
              <p
                class="text-base md:text-lg text-white/90 max-w-4xl mx-auto leading-loose drop-shadow-md font-light"
                data-i18n="hero.slide5Desc"
              >
                Salah satu proyek unggulan WIKA adalah Fasilitas RDF terbesar di
                Asia Tenggara, yang membantu mengurangi sampah di tempat
                pembuangan akhir dan menekan emisi.
              </p>
            </div>
            <div class="absolute bottom-28 z-10 w-full text-center">
              <p
                class="text-xs text-white drop-shadow-md mb-1 uppercase tracking-widest"
                data-i18n="hero.slide5Caption"
              >
                RDF (Refuse Derived Fuel) Plant
              </p>
            </div>
          </div>

          <!-- Slide 6: SPAM Jatiluhur -->
          <div class="swiper-slide relative flex items-center justify-center">
            <img
              src="images/banner/6.jpg"
              alt="SPAM Regional Jatiluhur"
              class="absolute inset-0 w-full h-full object-cover"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-black/20"
            ></div>
            <div
              class="relative z-10 container mx-auto px-4 text-center max-w-5xl -mt-40 md:-mt-56 lg:-mt-72"
            >
              <h1
                class="text-2xl md:text-3xl lg:text-[49px] font-bold text-white leading-tight md:leading-snug mb-10 drop-shadow-lg"
                data-i18n="hero.slide6Title"
              >
                Ketahanan Air untuk Masa Depan Bangsa
              </h1>
              <p
                class="text-base md:text-lg text-white/90 max-w-4xl mx-auto leading-loose drop-shadow-md font-light"
                data-i18n="hero.slide6Desc"
              >
                Ketersediaan air adalah ketahanan bangsa. Melalui SPAM
                Jatiluhur, WIKA mendukung Asta Cita 2 dengan menyediakan
                infrastruktur air bersih yang terjamin.
              </p>
            </div>
            <div class="absolute bottom-28 z-10 w-full text-center">
              <p
                class="text-xs text-white drop-shadow-md mb-1 uppercase tracking-widest"
                data-i18n="hero.slide6Caption"
              >
                SPAM REGIONAL JATILUHUR - DC CILINCING
              </p>
            </div>
          </div>
        </div>

        <!-- Custom Navigation Control -->
        <div
          class="absolute bottom-10 w-full z-50 flex items-center justify-center gap-12 text-white"
        >
          <button
            class="swiper-prev-custom hover:opacity-75 transition-opacity p-2 focus:outline-none"
          >
            <svg
              width="10"
              height="20"
              viewBox="0 0 12 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M10 2L2 10L10 18"
                stroke="currentColor"
                stroke-width="3"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </button>
          <div
            class="font-normal text-base tracking-widest tabular-nums select-none"
            id="hero-slider-counter"
          >
            1 / 6
          </div>
          <button
            class="swiper-next-custom hover:opacity-75 transition-opacity p-2 focus:outline-none"
          >
            <svg
              width="10"
              height="20"
              viewBox="0 0 12 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M2 2L10 10L2 18"
                stroke="currentColor"
                stroke-width="3"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </button>
        </div>
      </div>
    </main>

    <!-- ESG Achievement Section -->
    <section
      id="pencapaian-esg"
      style="
        background: linear-gradient(
          135deg,
          #f9fafb 0%,
          #ffffff 50%,
          rgba(0, 171, 233, 0.2) 100%
        );
      "
      class="min-h-screen text-gray-700 font-sans"
    >
      <div class="max-w-[1536px] mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
          <h2
            class="text-3xl md:text-4xl font-bold text-slate-900 mb-3 tracking-tight"
            data-i18n="esgAchievement.title"
          >
            Pencapaian ESG
          </h2>
          <p
            class="text-slate-500 text-sm md:text-base max-w-2xl mx-auto"
            data-i18n="esgAchievement.subtitle"
          >
            WIKA telah mencapai posisi yang kuat dalam Penilaian Keberlanjutan
            Perusahaan S&P Global.
          </p>
        </div>

        <div
          class="award-card-bg bg-white rounded-[32px] md:rounded-[48px] p-6 lg:p-12 shadow-xl border border-white/60 relative overflow-hidden"
        >
          <div
            class="absolute -top-24 -right-24 w-96 h-96 bg-blue-100/50 rounded-full blur-3xl pointer-events-none z-0"
          ></div>

          <div
            class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch"
          >
            <!-- LEFT COLUMN: S&P Global Card -->
            <div
              class="lg:col-span-4 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow"
            >
              <img
                src="images/s&pglobal.png"
                alt="S&P Global CSA Score 2024"
                class="w-full h-auto object-contain"
              />
            </div>

            <!-- MIDDLE COLUMN: Badges Stack -->
            <div
              class="lg:col-span-2 flex flex-row lg:flex-col flex-wrap justify-center lg:justify-start gap-8 lg:gap-8 py-2"
            >
              <div>
                <h3
                  class="text-[10px] font-semibold italic text-slate-500 uppercase tracking-wider mb-3"
                  data-i18n="esgAchievement.constructionEngineering"
                >
                  Construction & Engineering
                </h3>
                <div class="grid grid-cols-2 gap-2 w-fit">
                  <div class="w-20 transition-transform hover:-translate-y-1">
                    <img
                      src="images/award-badge/Logo_Award_005 1.png"
                      class="w-full h-auto drop-shadow-sm"
                    />
                  </div>
                  <div class="w-20 transition-transform hover:-translate-y-1">
                    <img
                      src="images/award-badge/Logo_Award_005 2.png"
                      class="w-full h-auto drop-shadow-sm"
                    />
                  </div>
                  <div class="w-20 transition-transform hover:-translate-y-1">
                    <img
                      src="images/award-badge/Logo_Award_005 3.png"
                      class="w-full h-auto drop-shadow-sm"
                    />
                  </div>
                </div>
              </div>

              <div>
                <h3
                  class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3"
                  data-i18n="esgAchievement.bumnRanking"
                >
                  Peringkat BUMN
                </h3>
                <div class="w-20 transition-transform hover:-translate-y-1">
                  <img
                    src="images/award-badge/Logo_Award_005 5.svg"
                    class="w-full h-auto drop-shadow-sm"
                  />
                </div>
              </div>
            </div>

            <!-- RIGHT COLUMN: MSCI & Sustainalytics Info -->
            <div
              class="lg:col-span-6 flex flex-col gap-8 py-2 pl-0 lg:pl-6 border-t lg:border-t-0 border-l-0 lg:border-l border-white/50 lg:border-slate-200/50 pt-8 lg:pt-2"
            >
              <!-- MSCI -->
              <div class="flex flex-col sm:flex-row gap-4">
                <div
                  class="shrink-0 w-full sm:w-[240px] flex flex-col items-center"
                >
                  <img
                    src="images/award-badge/msci-badge.png"
                    alt="MSCI ESG Ratings"
                    class="w-full h-auto"
                  />
                  <p
                    class="mb-0 text-[11px] text-slate-500"
                    data-i18n="esgAchievement.ratingDateValue"
                  >
                    Tanggal penetapan peringkat: 20 Maret 2023
                  </p>
                </div>
                <div>
                  <img
                    src="images/award-badge/msci.png"
                    alt="MSCI"
                    class="h-6 w-auto mb-3"
                  />
                  <p
                    class="text-[11px] lg:text-xs text-slate-500 leading-relaxed"
                    data-i18n="esgAchievement.msciDesc"
                  >
                    Sejak 2018, WIKA mempertahankan peringkat 'B' dari MSCI.
                  </p>
                </div>
              </div>

              <!-- Sustainalytics -->
              <div class="flex flex-col sm:flex-row gap-4 mt-2">
                <div
                  class="shrink-0 w-full sm:w-[240px] flex flex-col items-center"
                >
                  <div class="mb-4 text-center flex flex-col items-center">
                    <img
                      src="images/award-badge/high-risk.png"
                      class="h-18 w-auto object-contain"
                    />
                  </div>
                  <div class="flex items-center justify-center gap-1.5">
                    <img
                      src="images/award-badge/esg-industry.png"
                      class="h-12 w-auto object-contain"
                    />
                    <img
                      src="images/award-badge/rated.png"
                      class="h-12 w-auto object-contain"
                    />
                    <img
                      src="images/award-badge/morningstart-sustain.png"
                      class="h-8 w-auto object-contain"
                    />
                  </div>
                </div>
                <div>
                  <img
                    src="images/award-badge/sustainalytics.png"
                    alt="Morningstar Sustainalytics"
                    class="h-5 w-auto mb-2 opacity-90"
                  />
                  <p
                    class="text-[11px] lg:text-xs text-slate-500 leading-relaxed"
                    data-i18n="esgAchievement.sustainalyticsDesc"
                  >
                    Pada tahun 2025, WIKA mencatat skor ESG Risk Rating 34,3
                    dari Sustainalytics.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ESG Assessment Cards -->
        <div class="mt-24">
          <div class="text-center mb-12">
            <h2
              class="text-3xl md:text-3xl font-bold text-slate-900 mb-2"
              data-i18n="esgAchievement.sectionTitle"
            >
              Penilaian Penerapan ESG
            </h2>
            <p
              class="text-slate-500 text-sm"
              data-i18n="esgAchievement.sectionSource"
            >
              Berdasarkan S&P Global
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1: Lingkungan -->
            <a href="lingkungan.php" class="group rounded-[32px] overflow-hidden bg-[#F0FBFF] bg-white border border-blue-50 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full">
              <div class="relative h-48 overflow-hidden rounded-t-[32px] mx-2 mt-2">
                <img
                  src="images/penilaian-esg/1.jpeg"
                  alt="Lingkungan"
                  class="w-full h-full object-cover rounded-t-[28px]"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-t-[28px]"></div>
                <div class="absolute top-4 left-4 bg-[#00C853] w-12 h-12 rounded-xl flex items-center justify-center shadow-lg z-10">
                  <span class="text-white text-xl font-bold">34</span>
                </div>
                <h3 class="absolute bottom-4 left-4 text-2xl font-bold text-white tracking-wide z-10" data-i18n="environment.heroTitle">
                  Lingkungan
                </h3>
              </div>
              <div class="p-6 flex-grow">
                <ul class="space-y-3">
                  <li class="text-sm text-slate-600 border-b border-blue-100 pb-2">Kebijakan & Manajemen Lingkungan</li>
                  <li class="text-sm text-slate-600 border-b border-blue-100 pb-2">Energi</li>
                  <li class="text-sm text-slate-600 border-b border-blue-100 pb-2">Sampah & Pencemar</li>
                  <li class="text-sm text-slate-600 border-b border-blue-100 pb-2">Air</li>
                  <li class="text-sm text-slate-600 border-b border-blue-100 pb-2">Strategi Iklim</li>
                </ul>
              </div>
            </a>

            <!-- Card 2: Sosial -->
            <a href="sosial.php" class="group rounded-[32px] overflow-hidden bg-[#E0F7FA] bg-white border border-blue-50 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full">
              <div class="relative h-48 overflow-hidden rounded-t-[32px] mx-2 mt-2">
                <img
                  src="images/penilaian-esg/2.jpeg"
                  alt="Sosial"
                  class="w-full h-full object-cover rounded-t-[28px]"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-t-[28px]"></div>
                <div class="absolute top-4 left-4 bg-[#29B6F6] w-12 h-12 rounded-xl flex items-center justify-center shadow-lg z-10">
                  <span class="text-white text-xl font-bold">79</span>
                </div>
                <h3 class="absolute bottom-4 left-4 text-2xl font-bold text-white tracking-wide z-10" data-i18n="social.heroTitle">
                  Sosial
                </h3>
              </div>
              <div class="p-6 flex-grow">
                <ul class="space-y-3">
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Praktik Ketenagakerjaan</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Hak Asasi Manusia</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Manajemen Modal Manusia</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Kesehatan & Keselamatan Kerja</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Hubungan Pelanggan</li>
                </ul>
              </div>
            </a>

            <!-- Card 3: Tata Kelola -->
            <a href="tata-kelola.php" class="group rounded-[32px] overflow-hidden bg-[#E1F5FE] bg-white border border-blue-50 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full">
              <div class="relative h-48 overflow-hidden rounded-t-[32px] mx-2 mt-2">
                <img
                  src="images/penilaian-esg/3.jpeg"
                  alt="Tata Kelola"
                  class="w-full h-full object-cover rounded-t-[28px]"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-t-[28px]"></div>
                <div class="absolute top-4 left-4 bg-[#FFCA28] w-12 h-12 rounded-xl flex items-center justify-center shadow-lg z-10">
                  <span class="text-white text-xl font-bold">47</span>
                </div>
                <h3 class="absolute bottom-4 left-4 text-2xl font-bold text-white tracking-wide z-10" data-i18n="governance.heroTitle">
                  Tata Kelola
                </h3>
              </div>
              <div class="p-6 flex-grow">
                <ul class="space-y-3">
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Transparansi & Pelaporan</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Tata Kelola Perusahaan</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Materialitas</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Manajemen Risiko & Krisis</li>
                  <li class="text-sm text-slate-600 border-b border-blue-200/50 pb-2">Etika Bisnis</li>
                </ul>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
