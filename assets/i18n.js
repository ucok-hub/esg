/**
 * WIKA ESG - Internationalization (i18n) Module
 * Using i18next library from CDN: https://unpkg.com/i18next/dist/umd/i18next.min.js
 *
 * Supported languages:
 * - id: Bahasa Indonesia (default)
 * - en: English
 *
 * Language can be set via:
 * 1. URL query parameter: ?lang=en or ?lang=id
 * 2. localStorage (persistent across sessions)
 * 3. Default: 'id' (Bahasa Indonesia)
 */

// Translation resources (will be loaded lazily from JSON files)
let translationResources = {
  id: null,
  en: null,
  ja: null,
  de: null,
  ko: null,
  ru: null,
  zh: null,
};

// Regex pattern to detect HTML tags in translations
const HTML_TAG_REGEX = /<[^>]+>/;

// FOUC prevention: Fallback timeout to reveal content if translations fail
let foucFallbackTimer = null;
const FOUC_FALLBACK_TIMEOUT = 300; // ms

/**
 * Reveal all translatable elements (FOUC prevention)
 * Called after translations are applied or on fallback timeout
 */
function revealTranslations() {
  // Clear fallback timer if it exists
  if (foucFallbackTimer) {
    clearTimeout(foucFallbackTimer);
    foucFallbackTimer = null;
  }

  // Reveal all translatable elements by adding i18n-ready class
  const selectors = [
    "[data-i18n]",
    "[data-i18n-placeholder]",
    "[data-i18n-title]",
    "[data-i18n-alt]",
    "[data-i18n-aria-label]"
  ];

  selectors.forEach(selector => {
    document.querySelectorAll(selector).forEach(el => {
      el.classList.add("i18n-ready");
    });
  });
}

/**
 * Start FOUC fallback timer
 * Ensures content is revealed even if translations fail to load
 */
function startFoucFallbackTimer() {
  foucFallbackTimer = setTimeout(() => {
    console.warn("i18n: Fallback timeout triggered - revealing content");
    revealTranslations();
  }, FOUC_FALLBACK_TIMEOUT);
}

/**
 * Get language from URL query parameter
 * @returns {string|null} Language code from URL or null
 */
function getLanguageFromURL() {
  const urlParams = new URLSearchParams(window.location.search);
  const langParam = urlParams.get("lang");
  if (langParam && ["id", "en"].includes(langParam.toLowerCase())) {
    return langParam.toLowerCase();
  }
  return null;
}

/**
 * Update URL with language parameter without page reload
 * @param {string} lang - Language code
 */
function updateURLWithLanguage(lang) {
  const url = new URL(window.location.href);
  url.searchParams.set("lang", lang);
  window.history.replaceState({}, "", url.toString());
}

/**
 * Get the base path for assets based on current page location
 * @returns {string} Base path for assets
 */
function getBasePath() {
  // Check if we're in a subdirectory or root
  const path = window.location.pathname;
  const depth = (path.match(/\//g) || []).length - 1;

  // For most cases in this project, assets are in the same directory level
  return "";
}

// Determine current language: URL param > localStorage > default
const urlLang = getLanguageFromURL();
let currentLanguage = urlLang || localStorage.getItem("wika-language") || "id";

// If URL has lang param, save it to localStorage for persistence
if (urlLang) {
  localStorage.setItem("wika-language", urlLang);
}

/**
 * Load a single translation JSON file for a specific language
 * @param {string} lang - Language code ('id' or 'en')
 * @returns {Promise<boolean>} Whether loading was successful
 */
async function loadTranslation(lang) {
  // Skip if already loaded
  if (translationResources[lang]) {
    return true;
  }

  try {
    const response = await fetch(`assets/locales/${lang}.json`);
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    translationResources[lang] = await response.json();
    return true;
  } catch (error) {
    console.error(`Error loading ${lang} translations:`, error);
    return false;
  }
}

/**
 * Load translation for the current language only (lazy loading)
 * Other languages will be loaded on demand when user switches
 */
async function loadTranslations() {
  return await loadTranslation(currentLanguage);
}

/**
 * Initialize i18next
 */
async function initI18n() {
  // Start FOUC fallback timer in case translations fail
  startFoucFallbackTimer();

  // Wait for translations to load
  const loaded = await loadTranslations();

  if (!loaded) {
    console.error("Failed to load translations");
    // Still reveal content even if translations failed
    revealTranslations();
    return;
  }

  // Initialize i18next with only the current language loaded
  const initialResources = {};
  initialResources[currentLanguage] = { translation: translationResources[currentLanguage] };

  await i18next.init({
    lng: currentLanguage,
    fallbackLng: "id",
    debug: false,
    resources: initialResources,
    interpolation: {
      escapeValue: false, // Allow HTML in translations
    },
  });

  // Apply translations to the page
  applyTranslations();

  // Reveal translated content (FOUC prevention)
  revealTranslations();

  // Preserve language in internal navigation links
  updateLinksWithLanguage();

  // Update language selector UI
  updateLanguageSelector();

  console.log("i18n initialized with language:", currentLanguage);
}

/**
 * Change language with lazy loading support
 * @param {string} lang - Language code ('id' or 'en')
 */
async function changeLanguage(lang) {
  if (!["id", "en", "ja", "de", "ko", "ru", "zh"].includes(lang)) {
    console.error("Unsupported language:", lang);
    return;
  }

  // Lazy-load the translation if not already loaded
  if (!translationResources[lang]) {
    const loaded = await loadTranslation(lang);
    if (!loaded) {
      console.error(`Failed to load translations for ${lang}`);
      return;
    }
    // Add the newly loaded resource to i18next
    i18next.addResourceBundle(lang, "translation", translationResources[lang], true, true);
  }

  currentLanguage = lang;
  localStorage.setItem("wika-language", lang);

  // Update URL with new language
  updateURLWithLanguage(lang);

  i18next.changeLanguage(lang).then(() => {
    applyTranslations();
    updateLanguageSelector();

    // Update internal links to preserve selected language
    updateLinksWithLanguage();

    // Update HTML lang attribute
    document.documentElement.lang = lang;

    // Dispatch custom event for other components to listen
    window.dispatchEvent(
      new CustomEvent("languageChanged", { detail: { language: lang } }),
    );
  });
}

/**
 * Get translation by key
 * @param {string} key - Translation key (e.g., 'nav.environment')
 * @param {object} options - Interpolation options
 * @returns {string} Translated text
 */
function t(key, options = {}) {
  return i18next.t(key, options);
}

/**
 * Check if a string contains HTML tags using regex
 * @param {string} str - String to check
 * @returns {boolean} True if string contains HTML tags
 */
function containsHtmlTags(str) {
  return HTML_TAG_REGEX.test(str);
}

/**
 * Apply translations to elements with data-i18n attribute
 * 
 * HTML Rendering Logic:
 * - If element has data-i18n-html attribute (explicit opt-in) → use innerHTML
 * - If translation contains HTML tags (auto-detected via regex) → use innerHTML  
 * - Otherwise → use textContent (safe default)
 * 
 * This allows JSON translations to include inline HTML like:
 * "description": "WIKA focuses on <em>sustainable</em> and <b>inclusive</b> development."
 */
function applyTranslations() {
  // Translate elements with data-i18n attribute (text content)
  document.querySelectorAll("[data-i18n]").forEach((element) => {
    const key = element.getAttribute("data-i18n");
    const options = {};

    // Optional interpolation support
    const year = element.getAttribute("data-i18n-year");
    if (year) {
      options.year = year;
    }

    const optionsJson = element.getAttribute("data-i18n-options");
    if (optionsJson) {
      try {
        Object.assign(options, JSON.parse(optionsJson));
      } catch (e) {
        console.warn("Invalid data-i18n-options JSON:", optionsJson, e);
      }
    }

    const translation = t(key, options);

    if (translation && translation !== key) {
      // Check if element has explicit data-i18n-html attribute OR translation contains HTML tags
      const hasHtmlAttribute = element.hasAttribute("data-i18n-html");
      const hasHtmlContent = containsHtmlTags(translation);

      if (hasHtmlAttribute || hasHtmlContent) {
        element.innerHTML = translation;
      } else {
        element.textContent = translation;
      }
    }
  });

  // Translate elements with data-i18n-placeholder (for inputs)
  document.querySelectorAll("[data-i18n-placeholder]").forEach((element) => {
    const key = element.getAttribute("data-i18n-placeholder");
    const translation = t(key);
    if (translation && translation !== key) {
      element.placeholder = translation;
    }
  });

  // Translate elements with data-i18n-title (for tooltips)
  document.querySelectorAll("[data-i18n-title]").forEach((element) => {
    const key = element.getAttribute("data-i18n-title");
    const translation = t(key);
    if (translation && translation !== key) {
      element.title = translation;
    }
  });

  // Translate elements with data-i18n-alt (for images)
  document.querySelectorAll("[data-i18n-alt]").forEach((element) => {
    const key = element.getAttribute("data-i18n-alt");
    const translation = t(key);
    if (translation && translation !== key) {
      element.alt = translation;
    }
  });

  // Translate elements with data-i18n-aria-label (for accessibility)
  document.querySelectorAll("[data-i18n-aria-label]").forEach((element) => {
    const key = element.getAttribute("data-i18n-aria-label");
    const translation = t(key);
    if (translation && translation !== key) {
      element.setAttribute("aria-label", translation);
    }
  });

  // Update page title if data-i18n-title-page exists on body
  const pageTitleKey = document.body.getAttribute("data-i18n-title-page");
  if (pageTitleKey) {
    const pageTitle = t(pageTitleKey);
    if (pageTitle && pageTitle !== pageTitleKey) {
      document.title = `WIKA ESG - ${pageTitle}`;
    }
  }
}

/**
 * Update language selector UI
 */
function updateLanguageSelector() {
  const currentLangSpan = document.getElementById("current-lang");
  const currentFlagSpan = document.getElementById("current-flag");
  const optEn = document.getElementById("opt-en");
  const optId = document.getElementById("opt-id");

  if (currentLangSpan) {
    currentLangSpan.textContent = currentLanguage.toUpperCase();
  }

  if (currentFlagSpan) {
    if (currentLanguage === "en") {
      // UK flag SVG
      currentFlagSpan.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30" class="h-4 w-6 rounded-sm shadow-sm">
                    <clipPath id="s"><path d="M0,0v30h60v-30z"/></clipPath>
                    <clipPath id="t"><path d="M30,15h30v15zv15h-30zh-30v-15zv-15h30z"/></clipPath>
                    <g clip-path="url(#s)">
                        <path d="M0,0v30h60v-30z" fill="#012169"/>
                        <path d="M0,0l60,30m0-30l-60,30" stroke="#fff" stroke-width="6"/>
                        <path d="M0,0l60,30m0-30l-60,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/>
                        <path d="M30,0v30m-30-15h60" stroke="#fff" stroke-width="10"/>
                        <path d="M30,0v30m-30-15h60" stroke="#C8102E" stroke-width="6"/>
                    </g>
                </svg>
            `;
    } else {
      // Indonesia flag SVG
      currentFlagSpan.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-6 rounded-sm shadow-sm" viewBox="0 0 640 480">
                    <g fill-rule="evenodd" stroke-width="1pt">
                        <path fill="#e11d2d" d="M0 0h640v240H0z"/>
                        <path fill="#fff" d="M0 240h640v240H0z"/>
                    </g>
                </svg>
            `;
    }
  }

  // Toggle language options visibility
  if (optEn && optId) {
    if (currentLanguage === "en") {
      optEn.classList.add("hidden");
      optId.classList.remove("hidden");
    } else {
      optEn.classList.remove("hidden");
      optId.classList.add("hidden");
    }
  }
}

/**
 * Set language (alias for changeLanguage, used by existing onclick handlers)
 * @param {string} lang - Language code
 */
function setLanguage(lang) {
  changeLanguage(lang);
}

/**
 * Get current language
 * @returns {string} Current language code
 */
function getCurrentLanguage() {
  return currentLanguage;
}

/**
 * Check if i18next is loaded and ready
 * @returns {boolean}
 */
function isI18nReady() {
  return typeof i18next !== "undefined" && i18next.isInitialized;
}

// Initialize i18n when DOM is ready
document.addEventListener("DOMContentLoaded", () => {
  // Check if i18next is loaded
  if (typeof i18next === "undefined") {
    console.error(
      "i18next library is not loaded. Please include the i18next script before i18n.js",
    );
    return;
  }

  initI18n();
});

// Export functions for global use
window.i18n = {
  t,
  changeLanguage,
  setLanguage,
  getCurrentLanguage,
  isI18nReady,
  applyTranslations,
  getLanguageFromURL,
  updateURLWithLanguage,
};

/**
 * Helper function to preserve language when navigating
 * Use this to add ?lang= to links programmatically
 * @param {string} url - The URL to navigate to
 * @returns {string} URL with language parameter
 */
function addLanguageToURL(url) {
  try {
    // Use full current URL as base to support file:// and relative paths reliably
    const urlObj = new URL(url, window.location.href);
    urlObj.searchParams.set("lang", currentLanguage);
    return urlObj.toString();
  } catch (e) {
    // If URL parsing fails, just append the parameter
    const [base, hash = ""] = String(url).split("#");
    const separator = base.includes("?") ? "&" : "?";
    const withLang = `${base}${separator}lang=${currentLanguage}`;
    return hash ? `${withLang}#${hash}` : withLang;
  }
}

window.i18n.addLanguageToURL = addLanguageToURL;

/**
 * Rewrite internal HTML links to preserve current language.
 * - Only touches relative links to .html documents.
 * - Skips external links, anchors, mailto/tel, and javascript: URLs.
 */
function updateLinksWithLanguage() {
  const linkElements = document.querySelectorAll("a[href]");

  linkElements.forEach((link) => {
    const href = link.getAttribute("href");
    if (!href) return;

    const trimmed = href.trim();
    if (!trimmed) return;

    if (trimmed.startsWith("#")) return;
    if (trimmed.startsWith("mailto:")) return;
    if (trimmed.startsWith("tel:")) return;
    if (trimmed.toLowerCase().startsWith("javascript:")) return;
    if (/^(https?:)?\/\//i.test(trimmed)) return;

    // Only rewrite links that look like HTML page navigations
    if (!/\.html(\?|#|$)/i.test(trimmed)) return;

    const updated = addLanguageToURL(trimmed);
    link.setAttribute("href", updated);
  });
}

window.i18n.updateLinksWithLanguage = updateLinksWithLanguage;
