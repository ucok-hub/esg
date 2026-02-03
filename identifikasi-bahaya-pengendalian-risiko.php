<?php
$pageTitle = 'Identifikasi Bahaya & Pengendalian Risiko - WIKA ESG';
$activePage = 'sosial';
$bodyClass = 'bg-slate-50';
include 'includes/header.php';
?>

    <section class="relative h-[400px] bg-cover bg-center pt-20" style="background-image: url('images/sosial/hiradc.jpg')">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white">
        <nav class="flex items-center gap-2 text-sm mb-6">
          <a href="index.php" class="hover:text-wikaBlue transition-colors">Beranda</a>
          <span>/</span>
          <a href="sosial.php" class="hover:text-wikaBlue transition-colors">Sosial</a>
          <span>/</span>
          <span class="text-wikaBlue">Identifikasi Bahaya</span>
        </nav>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Identifikasi Bahaya & Pengendalian Risiko</h1>
        <p class="max-w-2xl text-gray-200 font-light">Sistem HIRADC untuk pengelolaan risiko K3</p>
      </div>
    </section>

    <section class="py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="bg-white rounded-2xl p-8 shadow-sm mb-8">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Proses HIRADC</h2>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl font-bold text-red-600">1</span>
              </div>
              <h3 class="font-bold text-gray-900 mb-2">Identifikasi</h3>
              <p class="text-gray-600 text-sm">Identifikasi potensi bahaya di tempat kerja</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl font-bold text-orange-600">2</span>
              </div>
              <h3 class="font-bold text-gray-900 mb-2">Penilaian</h3>
              <p class="text-gray-600 text-sm">Menilai tingkat risiko bahaya</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl font-bold text-blue-600">3</span>
              </div>
              <h3 class="font-bold text-gray-900 mb-2">Pengendalian</h3>
              <p class="text-gray-600 text-sm">Menentukan langkah pengendalian</p>
            </div>
            <div class="text-center">
              <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl font-bold text-green-600">4</span>
              </div>
              <h3 class="font-bold text-gray-900 mb-2">Monitoring</h3>
              <p class="text-gray-600 text-sm">Pemantauan efektivitas pengendalian</p>
            </div>
          </div>
        </div>
        <div class="text-center">
          <a href="sosial.php" class="inline-flex items-center gap-2 text-wikaBlue font-medium hover:underline">← Kembali ke Halaman Sosial</a>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
