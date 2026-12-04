# Vision Graphics NYC Website v1.7.0: 6 landing page build

**Date:** 4 December 2026
**Branch:** content/batch-2026-12-04
**Built by:** apandeyvisiongraphics
**Requires:** WordPress 6.4+, PHP 7.4+ (tested on WordPress 7.1)

## Updated pages
| Page | URL | Type | Sections | Images |
|---|---|---|---|---|
| Brooklyn | /nyc/brooklyn/ | REPLACEMENT | hero, trust-bar, features-grid ×3, cta-band, process-steps, gallery, testimonials, faq, inquiry (11) | 9 |
| Restaurants | /nyc/restaurants/ | REPLACEMENT | hero, trust-bar, features-grid ×5, cta-band, process-steps, gallery, testimonials, faq, inquiry (13) | 9 |
| Large format printing | /nyc/large-format-printing-services/ | REPLACEMENT | hero, trust-bar, features-grid ×5, rich-text, process-steps, cta-band, gallery, testimonials, faq, inquiry (14) | 9 |
| Banners | /nyc/banners/ | REPLACEMENT | hero, trust-bar, features-grid ×4, image-text, cta-band, gallery, testimonials, faq, inquiry (12) | 9 |
| Blade signs | /nyc/blade-signs/ | REPLACEMENT | hero, trust-bar, features-grid ×3, cta-band, image-text, rich-text, testimonials, faq, inquiry (11) | 5 |
| ADA signs | /nyc/ada-signs/ | REPLACEMENT | hero, trust-bar, features-grid ×4, cta-band, process-steps, gallery, testimonials, faq, inquiry (12) | 9 |

Copy, testimonials and facts are verbatim from the content doc `VGNYCLandingPages2312.html`. Titles and descriptions are as written in the doc. Bold product names link to their existing NYC pages. The replaced page content is kept in `legacy/superseded-1.7.0/`.

The Blade signs page has no Projects section, because there are no real project photos for it (approved 4 December 2026).

## Section template updates
- `sections.css`: on screens below 980px, a section head that holds a table keeps its column inside the page, so the table scrolls sideways in place (Restaurants, Banners). This also removes a 10px sideways scroll on `/nyc/school-signs/` at phone width; that page is otherwise unchanged.
- No new section types. No changes to the header, footer or other templates.

## Images
- 50 images processed into 106 WebP files: 480 and 960 for every image, plus 1600 for the 6 heroes. Total size: 7.7 MB.
- Every hero is under 250 KB at 1600px. Every other image is under 150 KB at 960px. Twelve images were re-encoded at a lower quality to meet this.

## Form
- Same as v1.4.0. Every CTA leads to Contact Form 7 `MicroSiteForm_nyc` (id 328910e):
  - page buttons open the form in a popup;
  - the same form is also on the page, and each page has only one form;
  - header and footer buttons link to /nyc/contact/.

## SEO
- New titles (52–60 characters) and descriptions (152–158 characters) on all 6 pages.
- JSON-LD valid on all 6 pages: Organization, WebSite, WebPage, BreadcrumbList, FAQPage.
- Sitemap unchanged, because these routes already existed.

## QA
- Pages checked at 1440 / 1024 / 768 / 390px: 16/16 checks pass on all 6 pages.
- Checks covered: copy matches the doc, no horizontal overflow, internal links resolve, one form per page, and the popup opens and closes.
- `scripts/compare`: 83/83 pass.
  - The other existing pages are byte-identical to before, apart from School signs at 390px (7px shorter, see above).
  - The baseline has been refreshed for the 6 published routes and School signs.
- php -l: PASS

## Files changed
- Plugin code: `assets/sections.css`, `vg-nyc-website.php`.
- Images: `assets/images/` (106 new WebP files).
- Content:
  - `content/pages/*.json` (6 pages);
  - `content/images.json`;
  - `data/manifest.php`;
  - the old `content/services/*.json` files for these 6 pages, moved to `legacy/superseded-1.7.0/`.
- Not shipped in the zip: `tests/` (baseline), `scripts/` (tools), `inbox/` (docs and reports), `legacy/`.

## How to update the live site
WP Admin → Plugins → "Vision Graphics NYC Website" → **Update now**.
Then check each of the 6 pages, and open the quote popup on one of them.

## Rollback
Re-install the v1.6.0 release zip from GitHub Releases: Plugins → Add New → Upload → Replace current.
