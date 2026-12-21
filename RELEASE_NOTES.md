# Vision Graphics NYC Website v1.10.0: 6 landing pages + image refresh

**Date:** 21 December 2026
**Branch:** content/batch-2026-12-17
**Built by:** apandeyvisiongraphics
**Requires:** WordPress 6.4+, PHP 7.4+ (tested on WordPress 7.2)

Six existing pages rebuilt in the landing design from `VGNYCLandingPages151612.html`, plus improved images on the six pages released in v1.9.0. Copy, testimonials and facts are exactly as written in the doc.

## Pages
| Page | Meta title |
|---|---|
| /nyc/retail/ | Retail Signage NYC: In-Store and POP \| Vision Graphics (54) |
| /nyc/real-estate-signs/ | Real Estate Signs NYC: Leasing and Broker \| Vision Graphics (59) |
| /nyc/building-signs/ | Building Signs NYC: ID and Address Numbers \| Vision Graphics (60) |
| /nyc/pylon-signs/ | Pylon Signs NYC: Multi-Tenant and Lit \| Vision Graphics (55) |
| /nyc/monument-signs/ | Monument Signs NYC: Campus Entrance Signs \| Vision Graphics (59) |
| /nyc/floor-graphics/ | Floor Graphics NYC: Logo Floors and Decals \| Vision Graphics (60) |

Each page has one "Get a Quote" hero button, a mid-page quote band, an FAQ with `FAQPage` JSON-LD, and the MicroSiteForm_nyc form on the page and in the quote popup. The old content files are kept in `legacy/superseded-1.10.0/`.

Approved edit: Monument Signs meta description "aluminu,m" → "aluminum,". "sign rules guide" and "construction signs" stay bold without a link (no such page exists yet).

## Images
- New pages: 48 slots (24 AI images, 24 project photos), 102 WebP files (9.8 MB).
- v1.9.0 pages (Door Signs, Vinyl Signs, Wall Graphics, Dimensional Letter Signs, Mission Statement Signs, Retractable Banners): the designer's improved exports, 102 files. Vinyl Signs hero is now 1600×900; new Wall Graphics hero.

## QA
- 17/17 checks on five pages; Building Signs 16/17 because codelibrary.amlegal.com and rules.cityofnewyork.us block automated link checks (open them once in a browser).
- Vinyl Signs and Wall Graphics: 17/17.
- All 82 routes: SEO, headers, assets and visual checks pass against the updated baseline.

## Deploy
1. Merge the PR into `main`.
2. Push tag `v1.10.0`; the Release workflow builds `vg-nyc-website.zip` and attaches it to the GitHub Release.
3. On visiondoesit.com: WP Admin → Plugins → "Update now" for Vision Graphics NYC Website.

`images-inbox/`, `inbox/`, `scripts/`, `tests/` and `legacy/` are not deployed. The live site uses its own MicroSiteForm_nyc form.
