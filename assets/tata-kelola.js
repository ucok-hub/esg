
/* =========================================
   TATA KELOLA WIZARD & CHARTS
   ========================================= */

function switchTab(tabName) {
    const btnDirectors = document.getElementById('btn-directors');
    const btnCommissioners = document.getElementById('btn-commissioners');
    const directorsContent = document.getElementById('directors-content');
    const commissionersContent = document.getElementById('commissioners-content');
    const titlePill = document.getElementById('section-title-pill');

    if (tabName === 'directors') {
        // Update Buttons
        btnDirectors.classList.remove('border-transparent', 'text-gray-500');
        btnDirectors.classList.add('border-blue-500', 'text-blue-600');
        btnCommissioners.classList.remove('border-blue-500', 'text-blue-600');
        btnCommissioners.classList.add('border-transparent', 'text-gray-500');

        // Update Content
        directorsContent.classList.remove('hidden');
        directorsContent.classList.add('grid');
        commissionersContent.classList.add('hidden');
        commissionersContent.classList.remove('grid');

        // Update Pill
        titlePill.textContent = '01 — Struktur Dewan Direksi';
        titlePill.classList.remove('bg-orange-500');
        titlePill.classList.add('bg-orange-500');
    } else {
        // Update Buttons
        btnCommissioners.classList.remove('border-transparent', 'text-gray-500');
        btnCommissioners.classList.add('border-blue-500', 'text-blue-600');
        btnDirectors.classList.remove('border-blue-500', 'text-blue-600');
        btnDirectors.classList.add('border-transparent', 'text-gray-500');

        // Update Content
        commissionersContent.classList.remove('hidden');
        commissionersContent.classList.add('grid');
        directorsContent.classList.add('hidden');
        directorsContent.classList.remove('grid');

        // Update Pill
        titlePill.textContent = '02 — Independensi Dewan Komisaris';
    }
}

const wizardData = [
    {
        id: 'k3l',
        title: 'K3L',
        subtitle: 'dari KEP Proyek',
        category: 'esg',
        icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`,
        content: `
            <div class="space-y-6 animate-fade-in">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-1.5 h-8 bg-[#0EA5E9] rounded-full"></div>
                    <h3 class="text-[#0EA5E9] font-bold text-xl md:text-2xl">Keselamatan, Kesehatan Kerja, dan Lingkungan <span class="text-sm font-normal text-slate-500 ml-2">dari KEP Proyek</span></h3>
                </div>
                
                <div class="space-y-2 text-slate-700">
                    <p class="font-semibold">Prosedur Pengadaan & SCM</p>
                    <p class="italic font-bold">WIKA-SCM-PM-01.01 Poin 2.1.3</p>
                    <p class="text-sm leading-relaxed">Proses evaluasi kinerja dilakukan secara periodik untuk seluruh vendor dengan threshold > 2M dan waktu pengerjaan > 1 bulan baik jasa maupun material.</p>
                    <ul class="list-decimal list-inside text-sm pl-2 space-y-1 mt-2 font-medium">
                        <li>Minimum Skor K3L yaitu 120</li>
                        <li>Minimum Skor 5R yaitu 60</li>
                    </ul>
                </div>

                <div class="mt-6">
                    <h4 class="font-bold text-slate-800 mb-3">K3L:</h4>
                    <ol class="list-decimal list-inside text-sm text-slate-600 space-y-2 pl-2 columns-1 md:columns-2 gap-8">
                        <li>Statistik kecelakaan kerja</li>
                        <li>Kepatuhan Penggunaan APD Wajib yang layak pakai</li>
                        <li>Kepatuhan Penggunaan APD Khusus yang layak pakai</li>
                        <li>Pelaksanaan Tool Box Meeting (TBM)</li>
                        <li>Keikutsertaan dalam Safety Morning Talk (SMT)</li>
                        <li>Pesawat Angkat-Angkut dalam kondisi layak (termasuk SIA)</li>
                        <li>Operator pesawat angkat-angkut dilengkapi SIO yang masih valid</li>
                        <li>Tersedia Petugas HSE tersertifikasi sesuai rasio pekerja</li>
                        <li>Pekerja memiliki sertifikat kompetensi sesuai persyaratan</li>
                        <li>Pemenuhan persyaratan Izin Kerja</li>
                        <li>Tersedianya Job Safety Analysis (JSA)</li>
                        <li>Pelaksanaan pekerjaan sesuai Metode Kerja dan mitigasi JSA</li>
                        <li>Tersedia rambu peringatan sesuai potensi bahaya</li>
                        <li>Tindak lanjut terhadap temuan inspeksi K3L</li>
                    </ol>
                </div>
            </div>
        `
    },
    {
        id: '5r',
        title: '5R',
        subtitle: 'dari KEP Proyek',
        category: 'esg',
        icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>`,
        content: `
             <div class="space-y-6 animate-fade-in">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1.5 h-8 bg-[#0EA5E9] rounded-full"></div>
                    <h3 class="text-[#0EA5E9] font-bold text-xl md:text-2xl">Rajin, Ringkas, Rapi, Rawat, dan Resik <span class="text-sm font-normal text-slate-500 ml-2">dari KEP Proyek</span></h3>
                </div>

                <div class="mt-6">
                    <h4 class="font-bold text-slate-800 mb-4">5R:</h4>
                    <ol class="list-decimal list-inside text-sm md:text-base text-slate-600 space-y-3 pl-2">
                        <li>Memenuhi ketentuan dalam pengangkutan / penanganan material</li>
                        <li>Kesesuaian surat jalan</li>
                        <li>Kebersihan area kerja, alat atau material</li>
                        <li>Penempatan material rapi dan tidak membahayakan</li>
                        <li>Penyusunan material sesuai jenis / spek</li>
                    </ol>
                </div>
            </div>
        `
    },
    {
        id: 'approval',
        title: 'Approval',
        subtitle: 'dari Pimp. PPU/Manajer Proyek',
        category: 'esg',
        icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
        content: `
            <div class="flex flex-col items-center justify-center py-12 text-center animate-fade-in space-y-4">
                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                     <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">Proses Persetujuan</h3>
                <p class="text-slate-600 max-w-lg">Evaluasi yang telah dilakukan akan diverifikasi dan disetujui oleh Pimpinan PPU atau Manajer Proyek untuk memastikan validitas data sebelum dilanjutkan ke tahap berikutnya.</p>
            </div>
        `
    },
    {
        id: 'ekap',
        title: 'EKAP',
        subtitle: 'dari Penyedia / Vendor',
        category: 'esg',
        icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>`,
        content: `
             <div class="space-y-6 animate-fade-in">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-1.5 h-8 bg-[#0EA5E9] rounded-full"></div>
                    <h3 class="text-[#0EA5E9] font-bold text-xl md:text-2xl">Evaluasi Kinerja & Administrasi Pemasok/Vendor <span class="text-sm font-normal text-slate-500 ml-2">dari Penyedia / Vendor</span></h3>
                </div>
                
                <div class="space-y-4 text-slate-700">
                     <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
                        <p class="font-semibold mb-2">Prosedur Pengadaan & SCM</p>
                        <p class="italic font-bold text-slate-900 mb-4">WIKA-SCM-PM-01.01 Poin 2.2.2</p>
                        <p class="text-sm mb-4">Proses evaluasi ini berlaku untuk pengadaan > 2/3/5 M dilakukan setelah pekerjaannya selesai.</p>
                        
                        <h4 class="font-bold text-slate-800 mb-2">Indikator:</h4>
                        <ol class="list-decimal list-inside text-sm text-slate-600 space-y-2">
                            <li>Penyedia secara aktif menjaga kepatuhan terhadap kebijakan anti-penyuapan</li>
                            <li>Pelaksanaan SMAP di lingkungan WIKA telah berjalan sesuai standar</li>
                            <li>Penyedia memiliki reputasi baik yang dibuktikan dengan tidak adanya pemberitaan negatif di media massa maupun hasil verifikasi internal WIKA.</li>
                        </ol>
                    </div>
                </div>
            </div>
        `
    },
    {
        id: 'verifikasi',
        title: 'Verifikasi Anti Penyuapan',
        subtitle: 'dari KAP Proyek / SCM',
        category: 'anti-bribery',
        icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>`,
        content: `
            <div class="space-y-6 animate-fade-in">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1.5 h-8 bg-slate-600 rounded-full"></div>
                    <h3 class="text-slate-800 font-bold text-xl md:text-2xl">Evaluasi Kinerja Anti Penyuapan</h3>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-2">Verifikasi Kepatuhan</h4>
                <p class="text-slate-600 max-w-2xl mx-auto">
                    Tim KAP Proyek dan SCM melakukan verifikasi menyeluruh terhadap bukti kepatuhan anti-penyuapan vendor. Hal ini mencakup peninjauan dokumen pakta integritas, rekam jejak, dan audit kepatuhan lapangan untuk memastikan zero tolerance terhadap praktik penyuapan.
                </p>
            </div>
        `
    },
    {
        id: 'terevaluasi',
        title: 'Vendor Terevaluasi',
        subtitle: '',
        category: 'esg',
        icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`,
        content: `
            <div class="flex flex-col items-start justify-center animate-fade-in h-40">
                 <div class="flex items-center gap-4">
                    <div class="w-2 h-12 bg-green-500 rounded-full"></div>
                    <h3 class="text-3xl font-bold text-green-600">Vendor Terevaluasi</h3>
                 </div>
                 <p class="mt-4 text-slate-500 ml-6">Vendor telah melewati seluruh rangkaian proses penilaian dan dinyatakan memenuhi standar kualifikasi WIKA.</p>
            </div>
        `
    }
];

const wizard = {
    activeStepIndex: 0,
    activeCategory: 'esg',

    init() {
        this.renderStepper();
        this.renderContent();
        this.updateCategoryUI();
    },

    setCategory(cat) {
        this.activeCategory = cat;
        // Find first step specific to category
        if (cat === 'anti-bribery') {
            this.setActiveStep(4); // Index 4 is Verifikasi
        } else {
            this.setActiveStep(0);
        }
        this.updateCategoryUI();
    },

    updateCategoryUI() {
        const btnEsg = document.getElementById('btn-esg');
        const btnAnti = document.getElementById('btn-anti-bribery');

        if (this.activeCategory === 'esg') {
            btnEsg.className = "flex-1 py-4 px-6 rounded-xl font-bold text-lg transition-all shadow-md text-white bg-[#194993]";
            btnAnti.className = "flex-1 py-4 px-6 rounded-xl font-bold text-lg transition-all shadow-sm text-slate-500 bg-slate-200 hover:bg-slate-300";
        } else {
            btnEsg.className = "flex-1 py-4 px-6 rounded-xl font-bold text-lg transition-all shadow-sm text-slate-500 bg-slate-200 hover:bg-slate-300";
            btnAnti.className = "flex-1 py-4 px-6 rounded-xl font-bold text-lg transition-all shadow-md text-white bg-slate-600";
        }
    },

    setActiveStep(index) {
        this.activeStepIndex = index;
        this.renderStepper();
        this.renderContent();
    },

    renderStepper() {
        const container = document.getElementById('stepper-container');
        const progressLine = document.getElementById('progress-line');
        // Check if element exists before modifying
        if (!container || !progressLine) return;

        container.innerHTML = '';

        // Calculate progress width
        const progressPercentage = (this.activeStepIndex / (wizardData.length - 1)) * 100;
        progressLine.style.width = `${progressPercentage}%`;

        wizardData.forEach((step, index) => {
            const isActive = index === this.activeStepIndex;
            const isCompleted = index < this.activeStepIndex;

            const stepEl = document.createElement('button');
            stepEl.onclick = () => this.setActiveStep(index);
            stepEl.className = `flex flex-col items-center group relative z-10 w-full md:w-auto mb-6 md:mb-0 transition-all duration-300 ${isActive ? 'scale-110' : 'hover:scale-105 opacity-80 hover:opacity-100'}`;

            let circleClass = isActive
                ? 'bg-white border-2 border-[#0EA5E9] text-[#0EA5E9] shadow-[0_0_0_4px_rgba(14,165,233,0.2)]'
                : (isCompleted ? 'bg-[#0EA5E9] text-white border-2 border-[#0EA5E9]' : 'bg-white border-2 border-slate-300 text-slate-400');

            // Special case for last step (Vendor Terevaluasi) - Green
            if (index === wizardData.length - 1 && isActive) {
                circleClass = 'bg-white border-2 border-green-500 text-green-500 shadow-[0_0_0_4px_rgba(34,197,94,0.2)]';
            } else if (index === wizardData.length - 1 && isCompleted) {
                circleClass = 'bg-green-500 text-white border-2 border-green-500';
            }

            stepEl.innerHTML = `
                <div class="w-12 h-12 md:w-14 md:h-14 rounded-full flex items-center justify-center transition-all duration-300 ${circleClass} mb-3">
                    ${step.icon}
                </div>
                <div class="text-center">
                    <span class="block font-bold text-xs md:text-sm ${isActive ? 'text-slate-900' : 'text-slate-500'}">${step.title}</span>
                    <span class="block text-[10px] text-slate-400 max-w-[100px] mx-auto leading-tight hidden md:block">${step.subtitle}</span>
                </div>
            `;
            container.appendChild(stepEl);
        });
    },

    renderContent() {
        const contentContainer = document.getElementById('wizard-content');
        if (!contentContainer) return;

        const step = wizardData[this.activeStepIndex];

        // Add fade out effect
        contentContainer.style.opacity = '0';

        setTimeout(() => {
            contentContainer.innerHTML = step.content;
            contentContainer.style.opacity = '1';
        }, 200);
    }
};

document.addEventListener("DOMContentLoaded", function () {
    // Initialize Wizard
    if (typeof wizard !== 'undefined' && wizard.init && document.getElementById('stepper-container')) {
        wizard.init();
    }

    // Initialize Vendor Chart
    const ctxVendor = document.getElementById('vendorChart');
    if (ctxVendor) {
        const ctxVendor2d = ctxVendor.getContext('2d');
        // Custom Plugin to draw text values on top of bars
        const dataLabelPlugin = {
            id: 'dataLabelPlugin',
            afterDatasetsDraw(chart, args, options) {
                const { ctx } = chart;
                chart.data.datasets.forEach((dataset, i) => {
                    const meta = chart.getDatasetMeta(i);
                    if (!meta.hidden && meta.data.length > 0) {
                        meta.data.forEach((element, index) => {
                            const dataValue = dataset.data[index];
                            if (dataValue) {
                                ctx.font = 'bold 11px Inter';
                                ctx.fillStyle = '#333';
                                ctx.textAlign = 'center';
                                ctx.textBaseline = 'bottom';
                                ctx.fillText(dataValue, element.x, element.y - 5);
                            }
                        });
                    }
                });
            }
        };

        new Chart(ctxVendor2d, {
            type: 'bar',
            data: {
                labels: ['Status Vendor'],
                datasets: [
                    {
                        label: 'Fill Registration',
                        data: [1456],
                        backgroundColor: '#5C8AE6',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Waiting for Verification',
                        data: [139],
                        backgroundColor: '#FF884D',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Waiting for Approval',
                        data: [14],
                        backgroundColor: '#4CAF50',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Fix Registration',
                        data: [1783],
                        backgroundColor: '#00B0FF',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Hold CQSMS',
                        data: [332],
                        backgroundColor: '#FF4081',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Kualifikasi CQSMS',
                        data: [201],
                        backgroundColor: '#69E2A0',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Active',
                        data: [1975],
                        backgroundColor: '#1E40AF',
                        borderColor: 'transparent',
                        borderRadius: 4,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'center',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                            padding: 15,
                            font: {
                                size: 10,
                                family: "'Inter', sans-serif"
                            },
                            color: '#64748B'
                        }
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        padding: 12,
                        titleFont: { size: 13 },
                        bodyFont: { size: 12 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 2000,
                        border: { display: false },
                        grid: { color: '#F1F5F9' },
                        ticks: { font: { size: 10 }, color: '#94A3B8' }
                    },
                    x: {
                        display: false,
                        grid: { display: false }
                    }
                },
                layout: { padding: { top: 20 } }
            },
            plugins: [dataLabelPlugin]
        });
    }


    // Documentation Swiper Init
    if (document.querySelector('.documentationSwiper')) {
        new Swiper(".documentationSwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            loop: true,
            loopedSlides: 10, // Match index.html config
            initialSlide: 1,
            speed: 600,
            observer: true,
            observeParents: true,
            coverflowEffect: {
                rotate: 0,
                stretch: 180, // Match index.html (was 80)
                depth: 250,   // Match index.html (was 200)
                modifier: 1,
                slideShadows: false,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            on: {
                progress: function (swiper) {
                    swiper.slides.forEach((slide) => {
                        const progress = slide.progress;
                        const absProgress = Math.abs(progress);
                        if (absProgress < 0.5) {
                            slide.style.opacity = 1;
                            slide.style.visibility = "visible";
                        } else if (absProgress <= 1.5) {
                            slide.style.opacity = 0.5;
                            slide.style.visibility = "visible";
                        } else if (absProgress <= 2.5) {
                            slide.style.opacity = 0.2;
                            slide.style.visibility = "visible";
                        } else {
                            slide.style.opacity = 0;
                            slide.style.visibility = "hidden";
                        }
                    });
                },
                setTransition: function (swiper, transition) {
                    swiper.slides.forEach((slide) => {
                        slide.style.transitionDuration = `${transition}ms`;
                    });
                }
            }
        });
    }

});
