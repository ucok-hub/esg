<?php
$pageTitle = 'Pelatihan, Sertifikasi & Pembinaan - WIKA ESG';
$activePage = 'sosial';
$bodyClass = 'bg-slate-50';
include 'includes/header.php';
?>

    <section class="relative h-[400px] bg-cover bg-center pt-20" style="background-image: url('images/sosial/pelatihan.jpg')">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative z-10 h-full max-w-[1440px] mx-auto px-6 flex flex-col items-center justify-center text-center text-white">
        <nav class="flex items-center gap-2 text-sm mb-6">
          <a href="index.php" class="hover:text-wikaBlue transition-colors">Beranda</a>
          <span>/</span>
          <a href="sosial.php" class="hover:text-wikaBlue transition-colors">Sosial</a>
          <span>/</span>
          <span class="text-wikaBlue">Pelatihan & Sertifikasi</span>
        </nav>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4">Pelatihan, Sertifikasi & Pembinaan</h1>
        <p class="max-w-2xl text-gray-200 font-light">Program pengembangan kompetensi untuk seluruh pekerja</p>
      </div>
    </section>

    <section class="py-16">
      <div class="max-w-[1440px] mx-auto px-6 lg:px-[146px]">
        <div class="bg-white rounded-2xl p-8 shadow-sm mb-8">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">Program Pelatihan</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="border border-gray-200 rounded-xl p-6">
              <h3 class="font-bold text-gray-900 mb-2">K3 Umum</h3>
              <p class="text-gray-600 text-sm">Pelatihan dasar keselamatan dan kesehatan kerja</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-6">
              <h3 class="font-bold text-gray-900 mb-2">Bekerja di Ketinggian</h3>
              <p class="text-gray-600 text-sm">Sertifikasi untuk pekerjaan di atas 2 meter</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-6">
              <h3 class="font-bold text-gray-900 mb-2">Operator Alat Berat</h3>
              <p class="text-gray-600 text-sm">Sertifikasi operator crane, excavator, dll</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-6">
              <h3 class="font-bold text-gray-900 mb-2">P3K</h3>
              <p class="text-gray-600 text-sm">Pelatihan pertolongan pertama pada kecelakaan</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-6">
              <h3 class="font-bold text-gray-900 mb-2">Pemadam Kebakaran</h3>
              <p class="text-gray-600 text-sm">Pelatihan penanganan dan pencegahan kebakaran</p>
            </div>
            <div class="border border-gray-200 rounded-xl p-6">
              <h3 class="font-bold text-gray-900 mb-2">Scaffolding</h3>
              <p class="text-gray-600 text-sm">Sertifikasi pemasangan perancah</p>
            </div>
          </div>
        </div>
        <div class="text-center">
          <a href="sosial.php" class="inline-flex items-center gap-2 text-wikaBlue font-medium hover:underline">← Kembali ke Halaman Sosial</a>
        </div>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>
