# Vision Graphics NYC Website v1.8.0: SEO queue fixes

**Date:** 9 December 2026, 19:19 IST
**Branch:** content/queue-fixes-2026-12-09
**Built by:** apandeyvisiongraphics
**Requires:** WordPress 6.4+, PHP 7.4+ (tested on WordPress 7.1)

Fixes from the SEO queue ("Abhishek Queue", NYC cards of Nov 25, Nov 30, Dec 3 and Dec 8): 19 cards fully done, 2 partly done. All copy is exactly as written on the cards (`inbox/reports/fixes-2026-12-09.json`).

> v1.7.0 (the six landing pages of 4 December) was merged but never published as a GitHub Release. This release contains it too, so sites still on v1.6.0 get both.

## Redirects and sitemap
- `/nyc/directional-signs/` → 301 to `/nyc/wayfinding-signs/` (one hop, query string kept). The route is out of the manifest and `/nyc/sitemap.xml`. Its old content is kept in `legacy/superseded-queue-2026-12-09/`.
- Links to `/nyc/directional-signs/` now go straight to `/nyc/wayfinding-signs/`: interior-signs, office-signs, interior-directory-signs, custom-signs, floor-graphics, hanging-signs, parking-signs, post-and-panel-signs, restroom-signs.

## Meta titles
| Page | New title |
|---|---|
| /nyc/manhattan/ | Signs Manhattan: Offices & Storefronts \| Vision Graphics NYC (59) |
| /nyc/brooklyn/ | Brooklyn Signs: Custom Business Signs \| Vision Graphics NYC (59) |
| /nyc/channel-letter-signs/ | Channel Letter Signs NYC \| Front-Lit and Halo-Lit \| Vision Graphics NYC (71, card wording kept by request) |

## Internal links and sentences
| Page | Change |
|---|---|
| /nyc/ | New "Schools" card in "Signs in New York City for Every Industry" (link to school signs); "Need banners, wall prints or event graphics?" line under the interior signs cards |
| /nyc/interior-signs/ | "lobby sign cost guide" linked (2 places); "wayfinding signs" linked; window film sentence; school signage line |
| /nyc/lobby-signs/ | "wayfinding signs" linked; window film sentence in "Tenant Entrances" |
| /nyc/office-signs/ | "directories and wayfinding" linked; privacy film line under the materials table |
| /nyc/channel-letter-signs/ | "They are one of several exterior signs in NYC we design and make." |
| /nyc/sign-installation/ | "lobby sign cost guide" linked |
| /nyc/contact/ | "Send photos of your wall or storefront" links to the project brief |
| /nyc/resources/project-brief/ | "Prefer to talk it through first? Go to our NYC quote page." |
| /nyc/resources/lobby-sign-cost-nyc/ | "Our NYC sign project brief lists what to gather." |
| /nyc/restaurants/ | Café Rio project link in Projects |
| /nyc/banners/ | Links to large format printing and trade show displays |

## Header
- "Environmental graphics" added to Products → Interior signs, above "View all" (desktop menu; the mobile menu has no per-product links).

## Images
- Alt text for 40 project images on 10 pages: storefront-signs, window-film, window-graphics, school-signs, manhattan, brooklyn, restaurants, large-format-printing-services, banners, ada-signs. No new image files; the home Schools card reuses `nyc-school-signs-areas-01`.

## Section template updates
- `card-grid`: optional `after_html` below the cards (CSS `.vg-cards__after`). Renders only when set.

## Tooling (not shipped)
- `scripts/apply_fixes.py`: applies approved fixes to draft copies (`{file}.draft.json`, previewed with `?vgnyc_preview=1`), then `--publish` moves them live. The plugin accepts the `.draft.json` name for previews only.

## Not in this release
- Non-www → www redirect for `/nyc/` (server or host rule) and the 31 main-site links in the footer block `vision_marketing_changes_root` (theme). Both need hosting/theme access.
- Sign-installation "Send photos…" link, home "strategic partner" link, ADA school sentence: the card's target text isn't on the page; questions left on the cards.
- Alt text for project images on about, home, interior-signs, channel-letter-signs, exterior-signs, trade-show-displays, lobby-signs, office-signs (waiting on project details).

## QA
- All 20 changed pages render 200 with no PHP warnings; every new link and sentence present; drafts were reviewed in preview before publishing.
- Screenshots of every changed spot at 1440px, home Schools card also at 390px: no layout issues.
- `scripts/compare` (HTML): apart from the header link, cache-busting `?ver=`/`?v=` and the known form-setting difference, the only changes are the ones listed above; image tags differ in `alt` only. The other 49 routes are identical.
- `php -l`: PASS.

## Files changed
- Plugin code: `vg-nyc-website.php` (redirect, draft file name), `templates/partials/header.php`, `templates/sections/card-grid.php`, `assets/sections.css`.
- Content: `content/pages/*.json` (11), `content/blog/*.json` (2), `content/services/*.json` (6), `content/images.json`, `data/manifest.php`; `content/services/directional-signs.json` moved to `legacy/`.
- Not shipped in the zip: `scripts/`, `tests/`, `inbox/`, `legacy/`.

## How to update the live site
WP Admin → Plugins → "Vision Graphics NYC Website" → **Update now** (or Dashboard → Updates → Check again).
Then check: /nyc/, /nyc/interior-signs/, /nyc/channel-letter-signs/ (title), and that https://www.visiondoesit.com/nyc/directional-signs/ lands on /nyc/wayfinding-signs/. Clear the site and CDN cache.

## Rollback
Re-install the previous release zip from GitHub Releases (Plugins → Add New → Upload → Replace current).
