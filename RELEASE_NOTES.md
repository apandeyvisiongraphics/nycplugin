# Vision Graphics NYC Website v1.11.0: 6 landing pages

**Date:** 31 December 2026
**Branch:** content/batch-2026-12-30
**Built by:** apandeyvisiongraphics
**Requires:** WordPress 6.4+, PHP 7.4+ (tested on WordPress 7.2)

One new page and five existing pages rebuilt in the landing design from `VGNYCLandingPages222312.html`. Copy, testimonials and facts are exactly as written in the doc.

## Pages
| Page | Status | Meta title |
|---|---|---|
| /nyc/vehicle-wraps/ | Replaced | Vehicle Wraps NYC: Commercial Wraps \| Vision Graphics (53) |
| /nyc/construction-signs/ | New | Construction Signs NYC: Site & DOB Panels \| Vision Graphics (59) |
| /nyc/post-and-panel-signs/ | Replaced | Post and Panel Signs NYC: Tenant Panels \| Vision Graphics (57) |
| /nyc/cabinet-signs/ | Replaced | Lightbox & Cabinet Signs NYC: Illuminated \| Vision Graphics (59) |
| /nyc/acrylic-signs/ | Replaced | Acrylic Signs NYC: Custom Logo & Standoff \| Vision Graphics (59) |
| /nyc/metal-signs/ | Replaced | Custom Metal Signs NYC: Letters & Plaques \| Vision Graphics (59) |

Each page has one "Get a Quote" hero button, a mid-page quote band, an FAQ with `FAQPage` JSON-LD, and the MicroSiteForm_nyc form on the page and in the quote popup. The old content files are kept in `legacy/superseded-1.11.0/`.

- Post and Panel Signs has no Projects section (no project photos), as the doc allows. Its tenant panels and directional sections show the same picture.
- "storefront sign cost guide" and "sign rules guide" (Cabinet Signs) stay bold without a link (no such pages exist yet).

## Images
50 slots (30 designer images, 20 project photos), 106 WebP files (8.0 MB).

## QA
- 17/17 checks on all six pages.
- Content matched directly against the original doc: all 670 text items on the six pages.
- All other routes: no change to page content and 0 px visual difference. SEO, headers and assets checks pass on all 83 routes against the updated baseline. 62 routes still differ from the baseline in HTML, only by WordPress core `<head>` changes, as in 1.10.0.

## Deploy
1. Merge the PR into `main`.
2. Push tag `v1.11.0`; the Release workflow builds `vg-nyc-website.zip` and attaches it to the GitHub Release.
3. On visiondoesit.com: WP Admin → Plugins → "Update now" for Vision Graphics NYC Website.

`images-inbox/`, `inbox/`, `scripts/`, `tests/` and `legacy/` are not deployed. The live site uses its own MicroSiteForm_nyc form.
