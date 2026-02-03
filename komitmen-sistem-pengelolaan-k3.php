<?php
$pageTitle = 'Komitmen Sistem Pengelolaan K3 - WIKA ESG';
$pageI18nKey = 'social.k3Management';
$activePage = 'sosial';
$bodyClass = 'bg-slate-50';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="relative h-[400px] bg-cover bg-center pt-20" style="background-image: url('images/sosial/k3.jpg')">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white">
        <nav class="flex items-center gap-2 text-sm mb-6">
          <a href="index.php" class="hover:text-wikaBlue transition-colors">Beranda</a>
          <span>/</span>
          <a href="sosial.php" class="hover:text-wikaBlue transition-colors">Sosial</a>
          <span>/</span>
          <span class="text-wikaBlue">Komitmen Sistem Pengelolaan K3</span>
        </nav>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Komitmen Sistem Pengelolaan K3</h1>
        <p class="max-w-2xl text-gray-200 font-light">Sistem manajemen keselamatan dan kesehatan kerja yang komprehensif</p>
      </div>
    </section>

    <!-- Content -->
    <section class="py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="bg-white rounded-2xl p-8 shadow-sm mb-8">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Kebijakan K3 WIKA</h2>
          <p class="text-gray-600 leading-relaxed mb-6">
            WIKA menerapkan Sistem Manajemen K3 (SMK3) yang terintegrasi dengan standar ISO 45001:2018.
            Komitmen ini diwujudkan melalui kebijakan, prosedur, dan program yang komprehensif.
          </p>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-wikaBlue mb-2">ISO 45001</h3>
              <p class="text-gray-600 text-sm">Sertifikasi Sistem Manajemen K3</p>
            </div>
            <div class="bg-green-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-green-600 mb-2">0</h3>
              <p class="text-gray-600 text-sm">Target Zero Accident</p>
            </div>
            <div class="bg-amber-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-amber-600 mb-2">100%</h3>
              <p class="text-gray-600 text-sm">Kepatuhan Regulasi K3</p>
            </div>
          </div>
        </div>
        
        <div class="text-center">
          <a href="sosial.php" class="inline-flex items-center gap-2 text-wikaBlue font-medium hover:underline">
            ← Kembali ke Halaman Sosial
          </a>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
