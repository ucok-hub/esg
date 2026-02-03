# WIKA ESG Website - Copilot Instructions

## Project Overview
Static multi-page ESG (Environmental, Social, Governance) website for PT Wijaya Karya (WIKA). Built with **HTML + Tailwind CSS (CDN) + Vanilla JavaScript**. No build system - files are served directly.

## Architecture

### Page Structure
- **Main pages**: `index.html`, `lingkungan.html`, `sosial.html`, `tata-kelola.html`, `komunikasi-publikasi.html`, `inovasi-keberlanjutan.html`
- **Sub-pages**: Follow pattern `{topic-name}.html` (e.g., `fasilitas-kesehatan.html`)
- **Detail pages**: `detail-berita.html` (news detail loaded dynamically from `news-data.js`)

### Core Assets (`assets/`)
| File | Purpose |
|------|---------|
| `script.js` | Tailwind config + Swiper sliders + global UI logic |
| `i18n.js` | Internationalization system (ID/EN) using i18next |
| `style.css` | Custom styles beyond Tailwind |
| `fouc.css` | Prevents Flash of Untranslated Content |
| `news-data.js` | News articles as `window.newsData` object |
| `locales/{id,en}.json` | Translation strings |

## Internationalization (i18n) Pattern

### Adding Translatable Text
```html
<!-- Text content -->
<span data-i18n="nav.environment">Lingkungan</span>

<!-- With HTML inside (auto-detected or explicit) -->
<p data-i18n="hero.mainDesc" data-i18n-html>Content with <strong>HTML</strong></p>

<!-- Special attributes -->
<input data-i18n-placeholder="common.search" />
<img data-i18n-alt="hero.slide1Caption" />
<button data-i18n-title="common.download" data-i18n-aria-label="common.download" />

<!-- Page title (on body) -->
<body data-i18n-title-page="governance.pageTitle">
```

### Translation Keys
Translations are nested in `assets/locales/{id,en}.json`:
```json
{
  "nav": { "environment": "Lingkungan" },
  "hero": { "mainTitle": "..." },
  "governance": { "pageTitle": "Tata Kelola" }
}
```
**Both language files must stay in sync** - always add keys to both `id.json` and `en.json`.

### Language Switching
- URL param: `?lang=en` or `?lang=id`
- Persisted in `localStorage` key `wika-language`
- Call `changeLanguage('en')` or `setLanguage('en')` from JS

### Translation Mapping Checklist (current focus)
- Annotate every visible string in HTML with the proper `data-i18n*` attribute; use `data-i18n-html` when translations include inline HTML.
- Map non-text attributes: `data-i18n-placeholder`, `data-i18n-title`, `data-i18n-alt`, `data-i18n-aria-label`; page titles go on `<body>` via `data-i18n-title-page`.
- Keep key naming consistent with existing namespaces (`nav`, `hero`, `environment`, `governance`, `communication`, etc.) and mirror structure in both locale files.
- When adding keys, edit both `assets/locales/id.json` and `assets/locales/en.json` in the same spot; do not leave one side blank.
- Avoid hardcoding language in JS; surface UI text via keys and let `applyTranslations()` render content.
- Respect FOUC: ensure `assets/fouc.css` is the first stylesheet and let `i18n.js` add `i18n-ready`; do not force visibility manually.

## Tailwind Configuration
Tailwind is configured inline in `script.js` via `tailwind.config`. Custom colors are defined there:
```javascript
colors: {
  'wikaBlue': '#00A9E0',
  'wika-blue': '#005eb8',
  'page-bg': '#eef9fe',
  // ... see script.js for full list
}
```
Some pages (e.g., `lingkungan.html`) have page-specific Tailwind config in `<script>` tags.

## Component Patterns

### Header/Navigation
Header HTML is duplicated across pages. When modifying navigation:
1. Update all HTML files consistently
2. Active page uses: `bg-blue-50 text-blue-500 px-4 py-2 rounded-lg`
3. Inactive links use: `hover:text-wikaBlue transition-colors`

### Swiper Sliders
Multiple Swiper instances configured in `script.js`:
- `.mySwiper` - Hero slider with fade effect
- `.awardsSwiper2024`, `.awardsSwiper2025` - Award carousels with coverflow
- `.certSwiper` - Certificate carousel
- `.heroCardsSwiper` - Social page cards (mobile only)

### Charts
Chart.js is used for data visualization. Charts are typically initialized in page-specific JS files (e.g., `tata-kelola.js`).

## File Naming Conventions
- Pages: `kebab-case.html`
- Assets: `kebab-case.{js,css}`
- Images: `images/` folder (not in assets)

## FOUC Prevention
Always include as **first stylesheet** in `<head>`:
```html
<link rel="stylesheet" href="assets/fouc.css" />
```
Elements with `data-i18n*` attributes are hidden until translations load and `i18n-ready` class is added.

## CDN Dependencies
- Tailwind CSS: `https://cdn.tailwindcss.com`
- i18next: `https://unpkg.com/i18next/dist/umd/i18next.min.js`
- Swiper: `https://cdn.jsdelivr.net/npm/swiper@11/`
- Chart.js: `https://cdn.jsdelivr.net/npm/chart.js`
- Font Awesome: `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/`
- Leaflet (maps): `https://unpkg.com/leaflet@1.9.4/`

## Development Notes
- No build step required - open HTML files directly or use any static server
- Mobile menu toggle: `#mobile-menu-btn` controls `#mobile-menu`
- News articles defined in `window.newsData` object with numeric keys
