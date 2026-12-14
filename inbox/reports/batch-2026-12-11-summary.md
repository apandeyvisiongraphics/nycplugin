# Batch 2026-12-11: summary

Source: `inbox/docs/NYCLandingPages812.html` (6 pages). All six are **replacements**: the current pages stay live, and the drafts preview for logged-in admins at `?vgnyc_preview=1`.

| Page | Route | Meta title | Description | Sections | Image slots | QA |
|---|---|---|---|---|---|---|
| Door Signs | `/nyc/door-signs/` | 52 | 152 | 14 | 9 (5 AI + 4 projects) | 16/16 |
| Vinyl Signs | `/nyc/vinyl-signs/` | 51 | 154 | 13 | 8 (4 + 4) | 16/16 |
| Wall Graphics | `/nyc/wall-graphics/` | 51 | 158 | 14 | 9 (5 + 4) | 16/16 |
| Dimensional Letter Signs | `/nyc/dimensional-letter-signs/` | 52 | 157 | 13 | 8 (4 + 4) | 16/16 |
| Mission Statement Signs | `/nyc/mission-statement-signs/` | 56 | 158 | 13 | 7 (3 + 4) | 16/16 |
| Retractable Banners | `/nyc/retractable-banners/` | 58 | 156 | 14 | 7 (3 + 4) | 16/16 |

**48 image slots** in total (24 AI prompts, 24 real-photo project slots). All 84 doc links point to existing routes and return 200 on live.

## Section templates

Existing library only: hero, trust-bar, rich-text, image-text, features-grid, process-steps, cta-band, gallery, testimonials, faq, inquiry. One small addition: a features-grid with **3** images beside the intro now shows one wide image over a pair (`.vg-media--trio`, Dimensional Letter Signs §6). Previously the middle image was dropped.

## Tooling fixes for this doc

- This doc puts the image label ("Image") and the prompt ("AI Image: …") in separate paragraphs. `parse_doc.py` now joins them. Prompts are unchanged.
- Door Signs' FAQ questions are real H3 headings (other pages use bold paragraphs). `build_pages.py` now accepts both; before the fix the FAQ was empty.

## Open questions

1. **"sign materials"** (Vinyl Signs §6) is bold with no link, and there's no NYC page for it, so it stays bold. Give a URL if you want it linked.
2. **Wall Graphics Projects:** the designer note asks for EōS Fitness wall graphics from pics.io. The 4 slots stay as placeholders until those photos arrive.
3. **Projects (real photos)** on all six pages: kept as placeholders. Tell me which to drop if there are no photos.

## Existing pages

`compare.mjs`: visual (0 px at 1440 and 390), SEO, headers and assets pass on all 82 routes. The HTML check fails on 79 because local WordPress was updated from 7.1.5 to 7.2 after the baseline (core `<head>` CSS, emoji script, generator tag, and `alt` attribute order on two old service pages). Page bodies are otherwise identical. Refresh the baseline in its own commit once you're happy with that.
