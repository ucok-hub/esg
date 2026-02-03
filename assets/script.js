tailwind.config = {
    theme: {
        extend: {
            colors: {
                'wika-bg': '#cceefb',
                'wika-blue': '#005eb8',
                'page-bg': '#eef9fe',
                'roadmap-teal': '#4cbfa6',
                'badge-green': '#5bb75b',
                'card-bg-hover': '#f8fafc',
                'icon-bg': '#e0f2fe',
                'archive-bg': '#fcfcfd',
                'darkOverlay': 'rgba(0, 0, 0, 0.35)',
                'glass': 'rgba(255, 255, 255, 0.1)',
                'glassBorder': 'rgba(255, 255, 255, 0.2)',

                // Tata Kelola Colors
                'wikaBlue': '#00A9E0',
                'primary': '#10B981',
                'btnBlue': '#0EA5E9',
                'chartOrange': '#F97316',
                'chartBlue': '#06B6D4',
                'chartGreen': '#34D399',
                'brand-pink': '#E91E63',
                'brand-dark': '#1F2937',
                'graph-orange': '#FF5722',
                'graph-blue': '#03A9F4',
                'graph-green': '#4CAF50',
                'topic-pink': '#EC4899',
                'topic-blue': '#00AEEF',
                'status-green': '#10B981',
                'status-bg-green': '#ECFDF5',
                'icon-purple': '#D946EF',
                'text-main': '#333333',
                'text-muted': '#6B7280',
                'bio-pill': '#00C49A',
                'bio-btn': '#0EA5E9',
                'bio-bg-start': '#F0FDF4',
                'bio-bg-end': '#DCFCE7',
                'bio-overlay': 'rgba(23, 37, 84, 0.8)',
                'emisi-bg': '#FFFFFF',
                'emisi-text': '#374151',
                'emisi-heading': '#111827',
                'scope-orange': '#FF6B00',
                'scope-cyan': '#00B5E2',
                'scope-green': '#4CAF50',
                'scope-navy': '#3F51B5',
                'scope3-orange': '#FF5722',
                'scope3-blue': '#03A9F4',
                'scope3-green': '#4CAF50',
                'scope3-navy': '#3949AB',
                'scope3-light': '#9FA8DA',
                'tooltip-bg': '#555555',
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
            fontSize: {
                'xxs': '0.6rem',
            },
            boxShadow: {
                'soft': '0 20px 40px -10px rgba(0, 0, 0, 0.05)',
                'glow-blue': '0 10px 20px -5px rgba(59, 130, 246, 0.4)',
                'glow-teal': '0 10px 20px -5px rgba(45, 212, 191, 0.4)',
                'glow-slate': '0 10px 20px -5px rgba(71, 85, 105, 0.4)',
                'glow-purple': '0 10px 20px -5px rgba(99, 102, 241, 0.4)',
                'glow-pink': '0 10px 20px -5px rgba(217, 70, 239, 0.4)',
                'card': '0 4px 20px rgba(0, 0, 0, 0.03)',
                'book': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                'report': '0 4px 25px rgba(0, 0, 0, 0.08)',
            }
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // === Main Swiper ===
    if (document.querySelector('.mySwiper')) {
        var swiper = new Swiper(".mySwiper", {
            spaceBetween: 0,
            centeredSlides: true,
            effect: "fade",
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-next-custom",
                prevEl: ".swiper-prev-custom",
            },
            on: {
                init: function (swiper) {
                    updateMainSliderCounter(swiper);
                },
                slideChange: function (swiper) {
                    updateMainSliderCounter(swiper);
                }
            }
        });
    }

    function updateMainSliderCounter(swiper) {
        let current = swiper.realIndex + 1;
        let total = swiper.slides.length;

        if (swiper.params.loop) {
            // Adjust total for loop mode (subtract duplicate slides)
            total = swiper.el.querySelectorAll('.swiper-slide:not(.swiper-slide-duplicate)').length;
        }

        const counterEl = document.getElementById('hero-slider-counter');
        if (counterEl) {
            counterEl.innerText = `${current} / ${total}`;
        }
    }

    // === Awards Swiper Config ===
    const awardSwiperConfig = {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        loop: true,
        loopedSlides: 10,
        initialSlide: 3,
        speed: 600,
        observer: true, // Auto update saat parent visible
        observeParents: true, // Auto update saat parent visible
        coverflowEffect: {
            rotate: 0,
            stretch: 180,
            depth: 250,
            modifier: 1,
            slideShadows: false,
        },
        autoplay: {
            delay: 3000,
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
    };

    if (document.querySelector('.awardsSwiper2024')) {
        window.awardsSwiper2024 = new Swiper(".awardsSwiper2024", awardSwiperConfig);
    }
    if (document.querySelector('.awardsSwiper2025')) {
        window.awardsSwiper2025 = new Swiper(".awardsSwiper2025", awardSwiperConfig);
    }

    if (document.querySelector('.certSwiper')) {
        var certSwiper = new Swiper(".certSwiper", {
            // Tidak pakai effect: 'coverflow', kita pakai default slide biasa
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            grabCursor: true,

            // === BAGIAN INI YANG DIPERBAIKI ===
            navigation: {
                nextEl: ".cert-next", // Harus sama dengan class di HTML <button class="cert-next ...">
                prevEl: ".cert-prev", // Harus sama dengan class di HTML <button class="cert-prev ...">
            },
            // ==================================

            // Responsif Breakpoints (Sesuai Gambar)
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 5, // Tampil 5 item seperti di gambar
                    spaceBetween: 30,
                },
            },

            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            }
        });
    }

    // Mobile Menu Toggle Script
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            // Optional: Change icon or animate
        });
    }

    // Roadmap Modal Event
    if (document.getElementById('roadmap-modal')) {
        document.getElementById('roadmap-modal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeRoadmapModal();
            }
        });
    }

    // === Hero Cards Swiper (Sosial Page) ===
    if (document.querySelector('.heroCardsSwiper')) {
        let heroSwiper;

        const initHeroSwiper = () => {
            heroSwiper = new Swiper(".heroCardsSwiper", {
                slidesPerView: 1.2,
                spaceBetween: 16,
                centeredSlides: false,
                loop: false,
                grabCursor: true,
                breakpoints: {
                    640: {
                        slidesPerView: 2.2,
                        spaceBetween: 16,
                    },
                    768: {
                        slidesPerView: 3.2,
                        spaceBetween: 20,
                    }
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                    dynamicBullets: true,
                },
            });
        };

        const handleHeroSwiper = () => {
            if (window.innerWidth < 1024) {
                if (!heroSwiper) initHeroSwiper();
            } else {
                if (heroSwiper) {
                    heroSwiper.destroy(true, true);
                    heroSwiper = undefined;
                }
            }
        };

        handleHeroSwiper();
        window.addEventListener('resize', handleHeroSwiper);
    }
});

// === Awards Switcher Script ===
// Make global so onclick works
window.switchAwardTab = function (year) {
    // Update Tab Buttons
    document.querySelectorAll('[id^="tab-"]').forEach(btn => {
        btn.classList.remove('text-slate-900', 'font-bold', 'border-b-2', 'border-[#00B8DB]');
        btn.classList.add('text-slate-500', 'font-medium', 'border-transparent');
    });

    const activeTab = document.getElementById(`tab-${year}`);
    if (activeTab) {
        activeTab.classList.remove('text-slate-500', 'font-medium', 'border-transparent');
        activeTab.classList.add('text-slate-900', 'font-bold', 'border-b-2', 'border-[#00B8DB]');
    }

    // Update Tab Content
    const content2024 = document.getElementById('content-2024');
    const content2025 = document.getElementById('content-2025');
    if (content2024) content2024.classList.add('hidden');
    if (content2025) content2025.classList.add('hidden');

    const targetContent = document.getElementById(`content-${year}`);
    if (targetContent) targetContent.classList.remove('hidden');

    // Force Swiper Update (to prevent layout glitches)
    if (year === '2024' && window.awardsSwiper2024) {
        window.awardsSwiper2024.update();
        window.awardsSwiper2024.autoplay.start();
    }
    if (year === '2025' && window.awardsSwiper2025) {
        window.awardsSwiper2025.update();
        window.awardsSwiper2025.autoplay.start();
    }
};

// Language Switcher Logic
window.setLanguage = function (lang) {
    const currentFlag = document.getElementById('current-flag');
    const currentLabel = document.getElementById('current-lang');
    const optEn = document.getElementById('opt-en');
    const optId = document.getElementById('opt-id');

    // SVGs
    const flagID = `<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-6 rounded-sm shadow-sm" viewBox="0 0 640 480"><g fill-rule="evenodd" stroke-width="1pt"><path fill="#e11d2d" d="M0 0h640v240H0z"/><path fill="#fff" d="M0 240h640v240H0z"/></g></svg>`;

    const flagEN = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30" class="h-4 w-6 rounded-sm shadow-sm"><clipPath id="s"><path d="M0,0v30h60v-30z"/></clipPath><clipPath id="t"><path d="M30,15h30v15zv15h-30zh-30v-15zv-15h30z"/></clipPath><g clip-path="url(#s)"><path d="M0,0v30h60v-30z" fill="#012169"/><path d="M0,0l60,30m0-30l-60,30" stroke="#fff" stroke-width="6"/><path d="M0,0l60,30m0-30l-60,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/><path d="M30,0v30m-30-15h60" stroke="#fff" stroke-width="10"/><path d="M30,0v30m-30-15h60" stroke="#C8102E" stroke-width="6"/></g></svg>`;

    if (lang === 'en') {
        currentLabel.textContent = 'EN';
        currentFlag.innerHTML = flagEN;
        optEn.classList.add('hidden');
        optEn.classList.remove('flex');
        optId.classList.remove('hidden');
        optId.classList.add('flex');
    } else {
        currentLabel.textContent = 'ID';
        currentFlag.innerHTML = flagID;
        optId.classList.add('hidden');
        optId.classList.remove('flex');
        optEn.classList.remove('hidden');
        optEn.classList.add('flex');
    }
};

const roadmapData = {
    'prepare': {
        title: 'Prepare',
        badge: 'Phase 1 • 2024',
        desc: 'ESG memandu setiap langkah transformasi dan memperkokoh tata kelola perusahaan.',
        color: '#00B8DB', // Cyan
        bgGradient: 'linear-gradient(90deg, #2B7FFF 0%, #00B8DB 100%)',
        progressGradient: 'bg-gradient-to-r from-blue-400 via-[#00B8DB] to-cyan-300',
        subtitle: 'Langkah-langkah Strategis',
        items: [
            'Penetapan <b>struktur tata Kelola berkelanjutan</b> di lingkup WIKA.',
            'Implementasi kebijakan ESG beserta turunannya',
            'Menyusun <b>framework keuangan berkelanjutan</b>, termasuk panduan terkait. (Bagi skema Obligasi Hijau, Obligasi Terkait Keberlanjutan, dan/atau Pinjaman Terkait Keberlanjutan)',
            'Meningkatkan <b>kesadaran</b> dan memperkuat <b>budaya ESG</b>, melalui sosialisasinya, pelatihan, dan sertifikasi karyawan.',
            'Penyusunan dokumen <b>White Paper</b> identifikasi hak atas karbon dan analisis alokasi beban emisi berdasarkan proses bisnis konstruksi'
        ]
    },
    'move': {
        title: 'Move',
        badge: 'Phase 2 • 2025-2026',
        desc: 'Menjadi pelopor ESG di sektor konstruksi.',
        color: '#E91E63', // Pink
        bgGradient: 'linear-gradient(90deg, #EC4899 0%, #D946EF 100%)', // Pink to Purple
        progressGradient: 'bg-gradient-to-r from-pink-400 via-pink-500 to-purple-400',
        isTabbed: true,
        tabs: [
            {
                id: 'p1',
                label: 'Langkah-langkah Strategis: Phase 1 • 2025',
                items: [
                    'Penguatan tata kelola',
                    'Penetapan titik awal dekarbonisasi cakupan 1, 2, dan 3',
                    'Penetapan peta arah dan target NZE',
                    'Identifikasi risiko iklim',
                    'Pengembangan dasbor penilaian ESG'
                ]
            },
            {
                id: 'p2',
                label: 'Langkah-langkah Strategis: Phase 2 • 2026',
                items: [
                    'Memasukkan <b>risiko iklim</b> ke dalam risiko perusahaan',
                    'Penerapan <b>strategi pengurangan emisi</b> karbon cakupan 1 dan 2',
                    '<b>Menginventarisasi sampah</b> yang dihasilkan oleh kantor pusat dan proyek',
                    'Kampanye dan sosialisasi <b>waste management</b> di kantor pusat dan proyek',
                    'Pengawasan <b>Dasbor Penilaian ESG</b> untuk peningkatan score ESG',
                    'Komunikasi ESG secara aktif melalui saluran <b>Situs Web Keberlanjutan dan media sosial</b>',
                    'Menetapkan titik awal konsumsi air.',
                    'Menginventarisir penggunaan energi terbarukan.',
                    'Pengelolaan sampah dengan pihak ketiga untuk monitoring dan evaluasi yang terukur.'
                ]
            }
        ]
    },
    'resilience': {
        title: 'Resilience',
        badge: 'Phase 3 • 2027-2028',
        desc: 'Konsisten menerapkan ESG demi pertumbuhan bisnis yang tangguh dan berkelanjutan.',
        color: '#22C55E', // Green
        bgGradient: 'linear-gradient(90deg, #4ADE80 0%, #22C55E 100%)', // Green Gradient
        progressGradient: 'bg-gradient-to-r from-green-400 via-green-500 to-emerald-400',
        subtitle: 'Langkah-langkah Strategis',
        items: [
            'Penguatan tata kelola dengan <b>digitalisasi</b> yang terintegrasi',
            'Peningkatan <b>talenta wanita</b> WIKA Group di level manajemen sebesar 10%',
            '<b>Integrasi dasbor ESG dan HSE</b> untuk monitoring emisi scope 1, 2, air dan waste',
            'Strategi pengelolaan limbah untuk penekanannya',
            'Penyelarasan strategi bisnis WIKA Group berdasarkan prinsip ESG',
            '<b>Daftar produk berkelanjutan</b> WIKA Group.',
            'Program CSR yang bersinergi dengan AP & Proyek yang terukur dan berdampak.',
            'Mengukur kinerja ESG dari dampak pengurangan emisi karbon cakupan  1, 2 & pengelolaan limbah.',
            'Menetapkan strategi Pengadaan Ramah Lingkungan untuk pengurangan emisi scope 3 dan pengurangan limbah.',
            'Sustainability Report dengan <b>Kelompok Tugas untuk Pengungkapan Keuangan Terkait Iklim (TCFD).</b>',
            'Ekonomi sirkular untuk pengelolaan limbah seragam dan APD dengan melibatkan pihak ketiga dan mitra UMKM.'
        ]
    },
    'grow': {
        title: 'Grow',
        badge: 'Phase 4 • 2029-2030',
        desc: 'Mengakselerasi performa ESG ke level yang lebih tinggi',
        color: '#FF6900', // Orange matching SVG
        bgGradient: 'linear-gradient(90deg, #FF6900 0%, #FE9A00 100%)',
        progressGradient: 'bg-gradient-to-r from-orange-400 via-orange-500 to-amber-400',
        subtitle: 'Langkah-langkah Strategis',
        items: [
            'Diversifikasi <b>Daftar Proyek Berkelanjutan</b> dan <b>pendanaan hijau</b>.',
            'Rekanan lintas sektor untuk inovasi yang berkelanjutan',
            'Perluasan program dekarbonisasi WIKA Group',
            'Laporan berkelanjutan mengacu pada <b>IFRS</b>',
            'Penguatan <b>Penilaian ESG</b> dengan lembaga rating Internasional lainnya',
            'Ekspansi penggunaan energi terbarukan di seluruh proyek strategis.',
            '<b>Pengurangan limbah</b> sebesar 20%.',
            '<b>Penurunan emisi karbon</b> sebesar 20%.',
            '<b>Peningkatan kesejahteraan karyawan</b> 10%.'
        ]
    },
    'mature': {
        title: 'Mature',
        badge: 'Phase 5 • 2029-2030',
        desc: 'Menjadi perusahaan “Nasional” yang menjadi tolok ukur dalam Implementasi ESG',
        color: '#8B5CF6', // Violet/Purple matching the image
        bgGradient: 'linear-gradient(90deg, #A78BFA 0%, #8B5CF6 100%)',
        progressGradient: 'bg-gradient-to-r from-violet-400 via-purple-500 to-fuchsia-400',
        subtitle: 'Langkah-langkah Strategis',
        items: [
            'Diversifikasi daftar pembiayaan ramah lingkungan untuk peningkatan skala bisnis',
            'Kesesuaian bisnis antar industri untuk memperluas ekosistem hijau',
            'Penerapan karbon dengan pendekatan Ai dan penelusuran limbah',
            'Ekspansi daftar proyek ramah lingkungan'
        ]
    }
};

window.openRoadmapModal = function (type) {
    const data = roadmapData[type];
    if (!data) return;

    // Update Basic Content
    document.getElementById('modal-title').innerText = data.title;
    document.getElementById('modal-badge').innerText = data.badge;
    document.getElementById('modal-desc').innerText = data.desc;

    // Update Colors
    document.getElementById('modal-badge').style.backgroundColor = data.color;

    // Toggle main indicator visibility based on isTabbed
    const mainIndicator = document.getElementById('modal-bar-indicator');
    if (data.isTabbed) {
        mainIndicator.style.display = 'none';
        mainIndicator.style.backgroundColor = data.color; // Keep color update just in case
    } else {
        mainIndicator.style.display = 'block';
        mainIndicator.style.backgroundColor = data.color;
    }

    document.getElementById('modal-bg-gradient').style.background = data.bgGradient;

    const progress = document.getElementById('modal-progress-gradient');
    progress.className = `absolute inset-y-0 left-0 w-full opacity-80 ${data.progressGradient}`;

    // Handle Subtitle / Tabs
    const subtitleContainer = document.getElementById('modal-subtitle');
    const listContainer = document.getElementById('modal-list');
    listContainer.innerHTML = ''; // Clear existing

    if (data.isTabbed) {
        // Clear subtitle container for custom tab rendering
        subtitleContainer.innerHTML = '';
        subtitleContainer.className = 'flex flex-wrap items-center gap-4 text-sm md:text-base';

        data.tabs.forEach((tab, index) => {
            // Divider Logic (Visual separator between tabs, not the tab indicator)
            if (index > 0) {
                const separator = document.createElement('div');
                separator.className = 'h-6 w-px bg-slate-200 mx-2'; // Thin vertical line separator
                subtitleContainer.appendChild(separator);
            }

            // Create Tab Container (Button)
            const tabBtn = document.createElement('button');
            tabBtn.className = 'flex items-center gap-3 group focus:outline-none transition-all';

            // Create Indicator (The rounded vertical bar)
            const indicator = document.createElement('div');
            indicator.className = 'w-1.5 h-6 rounded-full transition-colors duration-300';

            // Create Label
            const label = document.createElement('span');
            label.className = 'transition-colors duration-300';
            label.innerText = tab.label;

            tabBtn.appendChild(indicator);
            tabBtn.appendChild(label);

            // Function to apply Active State
            const setActive = () => {
                indicator.style.backgroundColor = data.color; // Active color
                label.className = 'font-bold text-slate-800';
            };

            // Function to apply Inactive State
            const setInactive = () => {
                indicator.style.backgroundColor = '#f1f5f9'; // bg-slate-100/200 equivalent
                label.className = 'font-medium text-slate-400 group-hover:text-slate-600';
            };

            // Initial State Logic
            if (index === 0) {
                setActive();
                // Store active update function for internal switching
                tabBtn.dataset.status = 'active';
            } else {
                setInactive();
                tabBtn.dataset.status = 'inactive';
            }

            // Click Handler
            tabBtn.onclick = () => {
                // Reset ALL tabs to inactive first
                const allTabs = subtitleContainer.querySelectorAll('button');
                allTabs.forEach(btn => {
                    const ind = btn.querySelector('div'); // The indicator
                    const lbl = btn.querySelector('span'); // The label

                    if (ind && lbl) {
                        ind.style.backgroundColor = '#f1f5f9';
                        lbl.className = 'font-medium text-slate-400 group-hover:text-slate-600';
                    }
                });

                // Set THIS tab to active
                setActive();

                // Render Items
                renderModalItems(tab.items, data.color);
            };

            subtitleContainer.appendChild(tabBtn);
        });

        // Initial Render (First Tab)
        renderModalItems(data.tabs[0].items, data.color);

    } else {
        // Standard Layout
        subtitleContainer.className = 'text-lg font-bold text-slate-700';
        subtitleContainer.innerText = data.subtitle;
        renderModalItems(data.items, data.color);
    }

    // Show Modal
    const modal = document.getElementById('roadmap-modal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
};

function renderModalItems(items, color) {
    const listContainer = document.getElementById('modal-list');
    listContainer.innerHTML = '';

    items.forEach(item => {
        const el = document.createElement('div');
        el.className = 'flex items-center gap-4 p-4 bg-slate-50 border border-slate-100 rounded-xl hover:bg-white hover:shadow-md transition-all group animate-fade-in-up';
        el.innerHTML = `
            <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-white" style="background-color: ${color}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <span class="text-slate-700 font-medium leading-relaxed group-hover:text-slate-900 transition-colors">${item}</span>
        `;
        listContainer.appendChild(el);
    });
}

window.closeRoadmapModal = function () {
    const modal = document.getElementById('roadmap-modal');
    modal.classList.add('hidden');
    document.body.style.overflow = ''; // Restore scrolling
};

// === Policy Modal Script ===
window.openPolicyModal = function (title, imageSrc, pdfPath) {
    const modal = document.getElementById('policy-modal');
    const modalTitle = document.getElementById('policy-modal-title');
    const modalImage = document.getElementById('policy-modal-image');
    const modalPdf = document.getElementById('policy-modal-pdf');
    const downloadBtn = document.getElementById('policy-download-btn');

    if (modal && modalTitle) {
        modalTitle.innerText = title;

        // Handle Content Display (PDF vs Image)
        if (pdfPath && modalPdf) {
            // Show PDF
            modalPdf.src = pdfPath;
            modalPdf.classList.remove('hidden');
            if (modalImage) modalImage.classList.add('hidden');
        } else if (modalImage) {
            // Fallback to Image
            modalImage.src = imageSrc || 'images/kebijakan-wika/policy-viewer-placeholder.png';
            modalImage.classList.remove('hidden');
            if (modalPdf) modalPdf.classList.add('hidden');
        }

        // Update Download Button
        if (downloadBtn && pdfPath) {
            downloadBtn.href = pdfPath;
            downloadBtn.setAttribute('download', ''); // Force download
        } else if (downloadBtn) {
            downloadBtn.href = '#';
            downloadBtn.removeAttribute('download');
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }
};

window.closePolicyModal = function () {
    const modal = document.getElementById('policy-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = ''; // Restore scrolling
    }
};

window.openSimpleImageModal = function (imageSrc) {
    const modal = document.getElementById('simple-image-modal');
    const modalImg = document.getElementById('simple-image-modal-img');

    if (modal && modalImg) {
        modalImg.src = imageSrc;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
};

window.closeSimpleImageModal = function () {
    const modal = document.getElementById('simple-image-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
};

