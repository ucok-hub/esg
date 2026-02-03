<?php
$pageTitle = 'Monitoring & Evaluasi Kinerja - WIKA ESG';
$activePage = 'sosial';
$bodyClass = 'bg-slate-50';
include 'includes/header.php';
?>

    <section class="relative h-[400px] bg-cover bg-center pt-20" style="background-image: url('images/sosial/monitoring.jpg')">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white">
        <nav class="flex items-center gap-2 text-sm mb-6">
          <a href="index.php" class="hover:text-wikaBlue transition-colors">Beranda</a>
          <span>/</span>
          <a href="sosial.php" class="hover:text-wikaBlue transition-colors">Sosial</a>
          <span>/</span>
          <span class="text-wikaBlue">Monitoring & Evaluasi</span>
        </nav>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Monitoring & Evaluasi Kinerja</h1>
        <p class="max-w-2xl text-gray-200 font-light">Pemantauan kinerja K3 secara berkala dan sistematis</p>
      </div>
    </section>

    <section class="py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="bg-white rounded-2xl p-8 shadow-sm mb-8">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Indikator Kinerja K3</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-gray-900 mb-2">LTIR</h3>
              <p class="text-gray-600 text-sm">Lost Time Injury Rate</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-gray-900 mb-2">TRIR</h3>
              <p class="text-gray-600 text-sm">Total Recordable Injury Rate</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-gray-900 mb-2">FR</h3>
              <p class="text-gray-600 text-sm">Frequency Rate</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-6 text-center">
              <h3 class="text-3xl font-bold text-gray-900 mb-2">SR</h3>
              <p class="text-gray-600 text-sm">Severity Rate</p>
            </div>
          </div>
        </div>
        <div class="text-center">
          <a href="sosial.php" class="inline-flex items-center gap-2 text-wikaBlue font-medium hover:underline">← Kembali ke Halaman Sosial</a>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
