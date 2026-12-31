# Batch 2026-12-30: summary

Source: `inbox/docs/VGNYCLandingPages222312.html` (6 pages). Five are **replacements** of old service-template pages (the current pages stay live; drafts preview for logged-in admins at `?vgnyc_preview=1`). **Construction Signs is a new page** (admin-only draft).

| Page | Route | Status | Meta title | Description | Image slots | QA |
|---|---|---|---|---|---|---|
| Vehicle Wraps | `/nyc/vehicle-wraps/` | Replacement | 53 | 154 | 9 (5 AI + 4 projects) | 17/17 |
| Construction Signs | `/nyc/construction-signs/` | New | 59 | 155 | 9 (5 + 4) | 17/17 |
| Post and Panel Signs | `/nyc/post-and-panel-signs/` | Replacement | 57 | 160 | 5 (Projects left out) | 17/17 |
| Lightbox and Cabinet Signs | `/nyc/cabinet-signs/` | Replacement | 59 | 154 | 9 (5 + 4) | 17/17 |
| Acrylic Signs | `/nyc/acrylic-signs/` | Replacement | 59 | 151 | 9 (5 + 4) | 17/17 |
| Metal Signs | `/nyc/metal-signs/` | Replacement | 59 | 156 | 9 (5 + 4) | 17/17 |

**50 image slots** in total (30 AI prompts, 20 real-photo project slots). All filled on 2026-12-31. `nyc-post-and-panel-signs-tenants-01` shows the same picture as `directional-01` (user's decision).

## Tooling changes

- `build_pages.py` / `qa.mjs`: the writer's "Real photos only…" and "Designer note:" lines are instructions, never page copy.
- `build_pages.py`: a comparison table followed by one or two short H3 notes is a full-width table with the notes beside the image (existing `rich-text` + `image-text` sections), instead of a lone card or a squeezed table.
- `build_pages.py`: a link that starts partway through a bold phrase covers the whole phrase; company names ending in "Co." keep their full stop.
- `build_pages.py`: the link-in-bold rule no longer pulls the "CTA buttons:" label into the hero button; `qa.mjs`: the writer-label check read empty text and always passed, fixed.
- `assets/sections.css`: one spacing rule for H3s under a table / in those notes.

## Open questions

1. **Projects:** photos added on five pages. Left out on Post and Panel Signs (no photos supplied) via `drop_sections`.
2. **"storefront sign cost guide"** and **"sign rules guide"** (Cabinet Signs): no such page in the plugin or on the live site, so both stay bold without a link.
3. **"construction signs"** on the published Real Estate Signs page is bold without a link; it can link to the new page once that is published.
