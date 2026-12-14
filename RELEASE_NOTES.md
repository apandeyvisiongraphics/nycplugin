# Vision Graphics NYC Website v1.9.0: 6 landing pages

**Date:** 14 December 2026
**Branch:** content/batch-2026-12-11
**Built by:** apandeyvisiongraphics
**Requires:** WordPress 6.4+, PHP 7.4+ (tested on WordPress 7.2)

Six existing pages rebuilt in the landing design from `NYCLandingPages812.html`. Copy, testimonials and facts are exactly as written in the doc.

## Pages
| Page | Meta title |
|---|---|
| /nyc/door-signs/ | Custom Door Signs & Nameplates NYC \| Vision Graphics (52) |
| /nyc/vinyl-signs/ | Vinyl Signs & Vinyl Lettering NYC \| Vision Graphics (51) |
| /nyc/wall-graphics/ | Custom Wall Graphics & Murals NYC \| Vision Graphics (51) |
| /nyc/dimensional-letter-signs/ | Dimensional Letters & 3D Signs NYC \| Vision Graphics (52) |
| /nyc/mission-statement-signs/ | Mission Statement Signs & Values Walls \| Vision Graphics (56) |
| /nyc/retractable-banners/ | Retractable Banners & Pull-Up Stands NYC \| Vision Graphics (58) |

Each page has one "Get a Quote" hero button, a mid-page quote band, an FAQ with `FAQPage` JSON-LD, and the MicroSiteForm_nyc form on the page and in the quote popup. The old content files are kept in `legacy/superseded-1.9.0/`.

## Images
- 48 new slots (24 AI images, 24 real project photos), 101 WebP files (5.1 MB).
- The Vinyl Signs hero is a 960×640 stand-in until a 16:9 file (1600px or wider) arrives.

## Design
- A features grid with three images beside the intro shows one wide image over a pair (Dimensional Letter Signs, "Mounting and Depth").

## QA
- 17/17 checks on all six pages (copy verbatim, links, form, meta, headings, JSON-LD, no overflow at 1440/1024/768/390, no broken images).
- Other routes: 0 px visual difference from the baseline.

## Deploy
1. Merge the PR into `main`.
2. Publish a GitHub Release tagged `v1.9.0` with the plugin zip.
3. On visiondoesit.com: WP Admin → Plugins → "Update now" for Vision Graphics NYC Website.

`images-inbox/`, `inbox/`, `scripts/`, `tests/` and `legacy/` are not deployed. The live site uses its own MicroSiteForm_nyc form.
