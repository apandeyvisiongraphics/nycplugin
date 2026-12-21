# Batch 2026-12-17: summary

Source: `inbox/docs/VGNYCLandingPages151612.html` (6 pages). All six are **replacements** of the old service-template pages: the current pages stay live, and the drafts preview for logged-in admins at `?vgnyc_preview=1`.

| Page | Route | Meta title | Description | Sections | Image slots | QA |
|---|---|---|---|---|---|---|
| Retail | `/nyc/retail/` | 54 | 154 | 12 | 8 (4 AI + 4 projects) | 17/17 |
| Real Estate Signs | `/nyc/real-estate-signs/` | 59 | 154 | 13 | 8 (4 + 4) | 17/17 |
| Building Signs | `/nyc/building-signs/` | 60 | 156 | 12 | 8 (4 + 4) | 16/17 (external link, see below) |
| Pylon Signs | `/nyc/pylon-signs/` | 55 | 153 | 13 | 8 (4 + 4) | 17/17 (zoning PDF was slow on the first run; 200 on re-check) |
| Monument Signs | `/nyc/monument-signs/` | 59 | 154 | 13 | 8 (4 + 4) | 17/17 |
| Floor Graphics | `/nyc/floor-graphics/` | 60 | 159 | 13 | 8 (4 + 4) | 17/17 |

**48 image slots** in total (24 AI prompts, 24 real-photo project slots). All internal doc links point to existing routes. Every meta title and description is within the limits.

## Section templates

Existing library only (hero, trust-bar, rich-text, image-text, features-grid, cta-band, gallery, testimonials, faq, inquiry). No new section types and no tooling changes were needed for this doc.

## Open questions

1. **Monument Signs meta description typo**: fixed on 2026-12-21 (user approved) through `meta_overrides`: "stone, aluminum, and lit designs" (154 characters).
2. **"sign rules guide"** (Retail, Real Estate, Building, Pylon, Monument) and **"construction signs"** (Real Estate §8): checked on 2026-12-21. Neither page exists in the plugin or on www.visiondoesit.com (live sitemaps and likely URLs return 404), so both stay bold without a link. Link them once such pages are published.
3. **External links that automated checks can't reach:** codelibrary.amlegal.com (Building Signs, 2 links) answers 403 to bots, and rules.cityofnewyork.us/?p=38046 (Building Signs) times out from here. Please open them in a browser once.
4. **Projects (real photos):** 4 placeholder slots on each page, kept as in earlier batches. Tell me which to drop if there are no photos.

## Existing pages

`compare.mjs` (form setting cleared, then restored): SEO, headers and assets pass on all 82 routes, and visual passes on every route except the six batch 2026-12-11 pages. Their baseline predates the v1.9.0 build, which was already true before this batch. The HTML check fails because of WordPress core `<head>` changes since the baseline, as noted in batch 2026-12-11. The six routes in this batch render their current live versions to the public unchanged.
