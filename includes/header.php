<!doctype html>
<html lang="id" style="scroll-behavior: smooth">
  <head>
    <!-- FOUC Prevention - must load first -->
    <link rel="stylesheet" href="assets/fouc.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($pageTitle) ? $pageTitle : 'WIKA ESG'; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <?php if (isset($useSwiper) && $useSwiper): ?>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <?php endif; ?>
    <link rel="stylesheet" href="assets/style.css" />
    <?php if (isset($additionalCss)): ?>
    <link rel="stylesheet" href="<?php echo $additionalCss; ?>" />
    <?php endif; ?>

    <!-- i18next for internationalization -->
    <script src="https://unpkg.com/i18next/dist/umd/i18next.min.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              wikaBlue: "#00A9E0",
            },
            fontFamily: {
              sans: ["Inter", "sans-serif"],
            },
          },
        },
      };
    </script>
  </head>

  <body
    class="font-sans antialiased overflow-x-hidden <?php echo isset($bodyClass) ? $bodyClass : ''; ?>"
    <?php if (isset($pageI18nKey)): ?>data-i18n-title-page="<?php echo $pageI18nKey; ?>"<?php endif; ?>
  >
    <!-- Header -->
    <header
      class="bg-white fixed w-full top-0 z-50 shadow-sm transition-all duration-300"
    >
      <div
        class="max-w-[1536px] mx-auto px-4 sm:px-6 xl:px-[140px] h-20 flex items-center justify-between"
      >
        <a href="index.php" class="flex items-center gap-4">
          <img
            src="images/Wika.png"
            alt="WIKA Logo"
            class="h-10 w-auto object-contain"
          />
          <div class="h-8 w-px bg-gray-300 mx-1"></div>
          <img
            src="images/esg-logo.png"
            alt="ESG"
            class="h-10 w-auto object-contain"
          />
        </a>

        <nav
          class="hidden lg:flex items-center gap-8 text-[15px] font-medium text-gray-600"
        >
          <a
            href="lingkungan.php"
            class="hover:text-wikaBlue transition-colors <?php echo (isset($activePage) && $activePage == 'lingkungan') ? 'text-wikaBlue' : ''; ?>"
            data-i18n="nav.environment"
            >Lingkungan</a
          >
          <a
            href="sosial.php"
            class="hover:text-wikaBlue transition-colors <?php echo (isset($activePage) && $activePage == 'sosial') ? 'text-wikaBlue' : ''; ?>"
            data-i18n="nav.social"
            >Sosial</a
          >
          <a
            href="tata-kelola.php"
            class="hover:text-wikaBlue transition-colors <?php echo (isset($activePage) && $activePage == 'tata-kelola') ? 'text-wikaBlue' : ''; ?>"
            data-i18n="nav.governance"
            >Tata Kelola Perusahaan yang Baik</a
          >
          <a
            href="komunikasi-publikasi.php"
            class="hover:text-wikaBlue transition-colors <?php echo (isset($activePage) && $activePage == 'komunikasi') ? 'text-wikaBlue' : ''; ?>"
            data-i18n="nav.communication"
            >Komunikasi & Publikasi</a
          >
          <a
            href="inovasi-keberlanjutan.php"
            class="hover:text-wikaBlue transition-colors <?php echo (isset($activePage) && $activePage == 'inovasi') ? 'text-wikaBlue' : ''; ?>"
            data-i18n="nav.innovation"
            >Inovasi Berkelanjutan</a
          >
        </nav>

        <div class="flex items-center gap-4">
          <!-- Language Selector -->
          <div class="relative group">
            <button
              id="lang-menu-button"
              class="flex items-center gap-2 border border-gray-200 rounded-full px-4 py-1.5 hover:bg-gray-50 transition-colors"
            >
              <span id="current-flag" class="flex items-center">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-4 w-6 rounded-sm shadow-sm"
                  viewBox="0 0 640 480"
                >
                  <g fill-rule="evenodd" stroke-width="1pt">
                    <path fill="#e11d2d" d="M0 0h640v240H0z" />
                    <path fill="#fff" d="M0 240h640v240H0z" />
                  </g>
                </svg>
              </span>
              <span
                id="current-lang"
                class="text-sm font-semibold text-gray-700"
                >ID</span
              >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                class="w-4 h-4 text-gray-400"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M19.5 8.25l-7.5 7.5-7.5-7.5"
                />
              </svg>
            </button>

            <div
              class="absolute right-0 mt-2 w-40 bg-white border border-gray-100 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1"
            >
              <!-- English Option -->
              <a
                href="javascript:void(0)"
                onclick="setLanguage('en')"
                id="opt-en"
                class="flex items-center gap-3 px-4 py-2 text-sm hover:bg-gray-50 text-gray-700 rounded-lg transition-colors"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 60 30"
                  class="h-3 w-5 rounded-sm shadow-sm shrink-0"
                >
                  <clipPath id="s">
                    <path d="M0,0v30h60v-30z" />
                  </clipPath>
                  <clipPath id="t">
                    <path d="M30,15h30v15zv15h-30zh-30v-15zv-15h30z" />
                  </clipPath>
                  <g clip-path="url(#s)">
                    <path d="M0,0v30h60v-30z" fill="#012169" />
                    <path
                      d="M0,0l60,30m0-30l-60,30"
                      stroke="#fff"
                      stroke-width="6"
                    />
                    <path
                      d="M0,0l60,30m0-30l-60,30"
                      clip-path="url(#t)"
                      stroke="#C8102E"
                      stroke-width="4"
                    />
                    <path
                      d="M30,0v30m-30-15h60"
                      stroke="#fff"
                      stroke-width="10"
                    />
                    <path
                      d="M30,0v30m-30-15h60"
                      stroke="#C8102E"
                      stroke-width="6"
                    />
                  </g>
                </svg>
                English
              </a>

              <!-- Indonesia Option (Hidden by default) -->
              <a
                href="javascript:void(0)"
                onclick="setLanguage('id')"
                id="opt-id"
                class="hidden flex items-center gap-3 px-4 py-2 text-sm hover:bg-gray-50 text-gray-700 rounded-lg transition-colors"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-3 w-5 rounded-sm shadow-sm shrink-0"
                  viewBox="0 0 640 480"
                >
                  <g fill-rule="evenodd" stroke-width="1pt">
                    <path fill="#e11d2d" d="M0 0h640v240H0z" />
                    <path fill="#fff" d="M0 240h640v240H0z" />
                  </g>
                </svg>
                Indonesia
              </a>
            </div>
          </div>

          <!-- Hamburger Button (Mobile) -->
          <button
            id="mobile-menu-btn"
            class="lg:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-200"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div
        id="mobile-menu"
        class="hidden lg:hidden absolute top-20 left-0 w-full bg-white shadow-lg border-t border-gray-100 z-40"
      >
        <nav class="flex flex-col p-6 space-y-4 font-medium text-gray-600">
          <a
            href="lingkungan.php"
            class="hover:text-wika-blue transition-colors block py-2 border-b border-gray-50"
            data-i18n="nav.environment"
            >Lingkungan</a
          >
          <a
            href="sosial.php"
            class="hover:text-wika-blue transition-colors block py-2 border-b border-gray-50"
            data-i18n="nav.social"
            >Sosial</a
          >
          <a
            href="tata-kelola.php"
            class="hover:text-wika-blue transition-colors block py-2 border-b border-gray-50"
            data-i18n="nav.governance"
            >Tata Kelola Perusahaan yang Baik</a
          >
          <a
            href="komunikasi-publikasi.php"
            class="hover:text-wika-blue transition-colors block py-2 border-b border-gray-50"
            data-i18n="nav.communication"
            >Komunikasi & Publikasi</a
          >
          <a
            href="inovasi-keberlanjutan.php"
            class="hover:text-wika-blue transition-colors block py-2"
            data-i18n="nav.innovation"
            >Inovasi Berkelanjutan</a
          >
        </nav>
      </div>
    </header>
