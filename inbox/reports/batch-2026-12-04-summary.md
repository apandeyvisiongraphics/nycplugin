# Batch 2026-12-04: summary

Branch `content/batch-2026-12-04`, made from `6landingpagebuild26-11-2026` (v1.6.0, merged into `main` as PR #3). Doc: `inbox/docs/VGNYCLandingPages2312.html` (6 pages).

## Pages (all drafts, nothing public yet)

All six routes already exist in the old `service` design, so each one is a **replacement**. The current page stays live, and admins preview the new one with `?vgnyc_preview=1`.

| Route | Title (chars) | Description (chars) | Sections | Image slots |
|---|---|---|---|---|
| `/nyc/brooklyn/` | 55 | 158 | 11 | 9 (4 real-photo) |
| `/nyc/restaurants/` | 52 | 152 | 13 | 9 (4 real-photo) |
| `/nyc/large-format-printing-services/` | 60 | 157 | 14 | 9 (4 real-photo) |
| `/nyc/banners/` | 59 | 157 | 12 | 9 (4 real-photo) |
| `/nyc/blade-signs/` | 52 | 155 | 11 | 5 (Projects left out) |
| `/nyc/ada-signs/` | 59 | 154 | 12 | 9 (4 real-photo) |

**Sections used:** the existing library (hero, trust-bar marquee, features-grid, rich-text, image-text, process-steps, gallery, testimonials, faq, inquiry, mid-page cta-band). There are no new section types. The form, buttons and design are the same as the earlier batches.

**Links:** every internal route exists and returns 200 on the live site. Contact links become `#inquiry`, which opens the popup form.

## Builder changes (automatic for future docs; earlier pages rebuild byte-identical)

- **Quoted testimonials:** this doc wraps each quote in `"…"`. The builder now drops the quote marks, because the template adds its own, and splits off the name, role and company. Without this, the page showed doubled quote marks and the name ran into the quote. `qa.mjs` uses the same rule.
- **Numbered steps followed by notes** (ADA §7): "1. Survey" … "5. Installation" use the numbered steps layout. "Building Requirements" and "Timing" sit below the steps with their H3 titles, and the wording is unchanged.
- **Tables on phones** (`assets/sections.css`): a table beside an image (Restaurants menu boards, Banners materials) widened the page at 390px. Now it scrolls inside its column. The rule applies only to image layouts that contain a table.

## Links added (rule from 2026-11-19: bold product names link to existing pages)

- **Large Format §3:** "Banners", "Retractable banners", "Floor graphics".
- **Banners §3:** "Retractable banners".
- **Blade Signs:** "channel letter signs" (§3) and "sign installation in NYC" (§6).
- **Stay bold, because there's no NYC page:** "menu boards" (Restaurants §3) and "storefront sign cost in NYC" (Restaurants §6, Blade Signs §7).

## Closing lines below the cards

Brooklyn §4; Large Format §7 and §9; Banners §3 and §7; Blade Signs §3 and §6. Wording unchanged.

## Images

**50 slots used (54 in the doc):**
- 30 AI-prompt images: 6 heroes at 16:9 (1600px) and 24 content images at 3:2 (960px).
- 20 real-photo-only project slots: 4 on each page except Blade Signs.
- Blade Signs §8 Projects left out with `drop_sections` (2026-12-04: no project photos to show). Its 4 slots are not used.

Alt text is in `batch-2026-12-04-config.json`. The designer brief is in **WP Admin → Vision Graphics NYC → Image Brief → Download CSV**.

## Kept as written (earlier decisions)

- **Large Format §9:** the typo "banners,s".
- **Testimonials, prices, rules and lead times:** exactly as in the doc.
- **Form-field lists:** ignored; every page uses the one Contact Form 7 form.
- **ADA Projects note:** it says "Choose any Blade Sign projects". This is a writer note shown only to admins on the placeholder.

## QA

96/96 checks pass, the popup works on all six pages, and screenshots are in `inbox/reports/screens/`.

## Open question

**School Signs (published):** the table fix also corrects a 10px overflow at 390px on `/nyc/school-signs/` (the "School Signs by Area" table pushed text into the right gutter). The page is 7px shorter on phones, and nothing changes at the other widths. Keep the fix for School Signs too, or limit it to the new pages?
