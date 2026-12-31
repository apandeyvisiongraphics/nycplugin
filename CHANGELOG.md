# Changelog

## 1.11.0 — 31 December 2026 (6 landing pages)

- **New page:** `/nyc/construction-signs/`.
- **Replaced pages (landing design):** `/nyc/vehicle-wraps/`, `/nyc/post-and-panel-signs/`, `/nyc/cabinet-signs/`, `/nyc/acrylic-signs/`, `/nyc/metal-signs/`. Copy, testimonials and facts verbatim from `VGNYCLandingPages222312.html`. Old content moved to `legacy/superseded-1.11.0/`.
- **Post and panel signs:** the Projects section is left out (no project photos), via `drop_sections`. The tenant panels and directional images show the same picture.
- **Images:** 50 slots, 106 WebP files (8.0 MB).
- **Tooling:** a comparison table followed by short H3 notes is a full-width table with the notes beside the image; writer instructions ("Real photos only…", "Designer note:") never reach the page; a link inside a bold phrase covers the whole phrase, never a writer label; the QA writer-label check read empty text and always passed, fixed.
- Other routes: 0 px visual difference. HTML differs from the baseline only by WordPress core `<head>` changes, as in 1.10.0.

## 1.10.0 — 21 December 2026 (6 landing pages + image refresh)

- **Replaced pages (landing design):** `/nyc/retail/`, `/nyc/real-estate-signs/`, `/nyc/building-signs/`, `/nyc/pylon-signs/`, `/nyc/monument-signs/`, `/nyc/floor-graphics/`. Copy, testimonials and facts verbatim from `VGNYCLandingPages151612.html`. One approved meta edit: Monument Signs description typo "aluminu,m" → "aluminum," (`meta_overrides`). Old content moved to `legacy/superseded-1.10.0/`.
- **Images (new pages):** 48 slots, 102 WebP files (9.8 MB).
- **Images (1.9.0 pages):** the designer's improved exports for door-signs, vinyl-signs, wall-graphics, dimensional-letter-signs, mission-statement-signs and retractable-banners (102 files). The Vinyl Signs hero is now 1600×900 (was a 960×640 stand-in); new Wall Graphics hero.
- Other routes: 0 px visual difference. HTML differs from the baseline only by WordPress core `<head>` changes, as in 1.9.0.

## 1.9.0 — 14 December 2026 (6 landing pages)

- **Replaced pages (landing design):** `/nyc/door-signs/`, `/nyc/vinyl-signs/`, `/nyc/wall-graphics/`, `/nyc/dimensional-letter-signs/`, `/nyc/mission-statement-signs/`, `/nyc/retractable-banners/`. Copy, testimonials and facts verbatim from `NYCLandingPages812.html`; titles and descriptions as written in the doc. Old content moved to `legacy/superseded-1.9.0/`.
- **features-grid:** three images beside the intro show as one wide image over a pair (`.vg-media--trio`, Dimensional Letter Signs "Mounting and Depth"). Before, the middle image was dropped.
- **Images:** 48 new slots, 101 WebP files (5.1 MB). The Vinyl Signs hero is a 960×640 stand-in until a 16:9 file arrives (flagged on the Image Brief).
- **Pipeline:** `parse_doc.py` joins an "Image" paragraph with the "AI Image: …" paragraph after it; `build_pages.py` reads H3 FAQ questions and "CTA buttons:" labels bolded into the link; `qa.mjs` fails a page that still shows writer labels ("CTA buttons:", "Eyebrow:"…).
- Other routes are unchanged (0 px visual difference). Their HTML differs from the baseline only where local WordPress went from 7.1.5 to 7.2 (core head CSS, emoji script, generator tag, image attribute order).

## 1.8.0 — 9 December 2026 (SEO queue fixes)

- **Redirect:** `/nyc/directional-signs/` 301 to `/nyc/wayfinding-signs/`; out of the manifest and sitemap; 9 internal links repointed. Old content in `legacy/superseded-queue-2026-12-09/`.
- **Meta titles:** Manhattan and Brooklyn end in "Vision Graphics NYC"; Channel Letter Signs uses the queue card wording (71 characters, by request).
- **Internal links:** home (new Schools card, large format line), interior-signs, lobby-signs, office-signs, channel-letter-signs, sign-installation, contact, project-brief, lobby-sign-cost-nyc, restaurants (Café Rio), banners. Copy exactly as on the queue cards.
- **Header:** "Environmental graphics" in Products → Interior signs.
- **Alt text:** 40 project images on 10 pages.
- **card-grid:** optional `after_html` below the cards.
- **Tooling:** `scripts/apply_fixes.py` applies approved fixes as `{file}.draft.json` drafts (preview with `?vgnyc_preview=1`), `--publish` moves them live.
- Includes v1.7.0, which was merged but never published as a GitHub Release.

## 1.7.0 — 4 December 2026 (6 landing pages)

- **Replaced pages (landing design):** `/nyc/brooklyn/`, `/nyc/restaurants/`, `/nyc/large-format-printing-services/`, `/nyc/banners/`, `/nyc/blade-signs/`, `/nyc/ada-signs/`. Copy, testimonials and facts verbatim from `VGNYCLandingPages2312.html`; titles and descriptions as written in the doc. Bold product names link to their existing NYC pages. Old content moved to `legacy/superseded-1.7.0/`.
- **Blade signs:** the Projects section is left out (no real project photos), via `drop_sections`.
- **sections.css:** below 980px, a split or media head that holds a table uses `minmax(0,1fr)`, so the table scrolls in its column instead of widening the page. This also removes a 10px phone overflow on `/nyc/school-signs/`.
- **Images:** 50 new slots, 106 WebP files (7.7 MB). 12 re-encoded with `cwebp` to meet the weight budget.
- **Pipeline:** `build_pages.py` puts unnumbered H3s after the last numbered step below the steps (ADA §7); `build_pages.py` and `qa.mjs` accept testimonial quotes wrapped in quote marks.
- Other routes render byte-identical to 1.6.0, apart from School Signs at phone width.

## 1.6.0 — 27 November 2026 (6 landing pages)

- **Replaced pages (landing design):** `/nyc/storefront-signs/`, `/nyc/window-film/`, `/nyc/window-graphics/`, `/nyc/wayfinding-signs/`, `/nyc/school-signs/`, `/nyc/manhattan/`. Copy, testimonials and facts verbatim from `VGNYCLandingPages242511.html`; titles and descriptions as written in the doc. Bold product names link to their existing NYC pages. Old content moved to `legacy/superseded-1.6.0/`.
- **Wayfinding signs:** the Projects section is left out (no real project photos), via `drop_sections` in the batch config.
- **process-steps:** numbered H3 steps in the doc render as steps with an H3 title (`.vg-steps__list li>h3`).
- **Images:** 44 new slots, 94 WebP files (5.9 MB).
- **Pipeline:** `parse_doc.py` keeps numbered H3 steps inside their section; `build_pages.py` supports `drop_sections`; `qa.mjs` skips dropped sections; the Image Brief CSV exports the filtered rows.
- Other routes render byte-identical to 1.5.0, apart from image `?v=` cache-busting.

## 1.5.0 — 20 November 2026 (6 landing pages)

- **Replaced pages (landing design):** `/nyc/interior-directory-signs/`, `/nyc/lobby-signs/`, `/nyc/office-signs/`, `/nyc/exterior-signs/`, `/nyc/channel-letter-signs/`, `/nyc/trade-show-displays/`. Copy, testimonials and facts verbatim from `VGNYCLandingPages171811.html`; titles and descriptions as written in the doc. Bold product names link to their existing NYC pages. Old content moved to `legacy/superseded-1.5.0/`.
- **features-grid:** grouped cards (`groups` with a label, intro and image per group), image pairs (`images`), a list heading (`items_heading`), notes or tables below the cards (`after_html`), 4 columns for 4, 8 or 7 cards, card titles as H4 under a group H3.
- **Checklists:** doc lists written as `[ ]` items render as green-check lists (`ul.vg-checklist`).
- **Images:** 50 new slots, 106 WebP files (7.3 MB).
- **Pipeline:** `build_pages.py` splits run-on labels, detects checklists, moves tables and section-wide closing lines below the cards (`after_cards` in the batch config) and links bold names only (`"bold": true`).
- Other routes render byte-identical to 1.4.2.

## 1.4.2 — 13 November 2026 (blog)

- **New post:** `/nyc/resources/lobby-sign-cost-nyc/` "How Much Does a Lobby Sign Cost in NYC?" — copy verbatim from the doc, 9 images (19 WebP files), two price tables. Card added to `/nyc/resources/`; fixes the "lobby sign cost guide" links from the checklist post.
- **Blog template:** styled price tables (scroll sideways on phones) and images placed under H3s (`[[image:slot]]`). `build_blog.py` uses a doc H1 as the title.
- No other page changes (existing routes render byte-identical to 1.4.1).

## 1.4.1 — 13 November 2026 (blog)

- **Blog posts:** new `"template": "blog"` (`templates/blog-post.php`, `assets/blog.css`, `content/blog/`). Same light design as the landing pages, laid out as an article: breadcrumb, title, intro, author/date/reading time, featured image, sticky "On this page" contents with a quote button, reading progress bar, checklist cards, quote box, FAQ and the closing form section with the popup. `BlogPosting` + `FAQPage` JSON-LD, `og:type=article`.
- **Doc pipeline:** `scripts/build_blog.py` turns a Google Docs export into a post (copy verbatim, images registered and converted to WebP).
- **Page:** `/nyc/resources/project-brief/` replaced by "What to Send for an Accurate Sign Quote in NYC: A Checklist" (9 images, 19 WebP files). Resources hub card updated. Old content in `legacy/superseded-1.4.1/`.

## 1.4.0 — 06 November 2026 (5 landing page build)

- **Pages:** new landing design for `/nyc/`, `/nyc/about/`, `/nyc/contact/`, `/nyc/interior-signs/` (replacements) and the new `/nyc/sign-installation/`. Copy, testimonials and facts come verbatim from the content docs (VGNYCLandingPages0411 / 0511).
- **Section library** (`templates/sections/`): hero, trust-bar (marquee), rich-text, image-text, features-grid, card-grid, process-steps, testimonials, gallery, faq, inquiry, cta-band.
- **Form:** every page button opens Contact Form 7 `MicroSiteForm_nyc` (id 328910e) in a popup; the same single form is also on the page. Header/footer buttons link to `/nyc/contact/`.
- **Images:** 62 designer images, 129 WebP files (480/960/1600), 8.1 MB. Image registry in `content/images.json`, Image Brief in WP Admin.
- **Header:** sticky bar, animated nav underline, hover dropdowns, current-page highlight, icon mobile menu. Copy and links unchanged.
- **SEO:** new titles/descriptions, FAQ schema, `/nyc/sign-installation/` added to `/nyc/sitemap.xml`.
- **Updates:** Plugin Update Checker 5.7 — the live site sees new GitHub Releases as "Update now".
- Replaced page content kept in `legacy/superseded-1.4.0/`.

## 1.3.0

- Content separated from templates (`content/`, `templates/`, `data/manifest.php`), zero visual change.

## 1.2.0

- Initial release.
