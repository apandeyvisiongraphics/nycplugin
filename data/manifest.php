<?php
if (!defined('ABSPATH')) { http_response_code(404); exit; }
return json_decode(<<<'VGNYC_MANIFEST'
{
  "/nyc/about/": {
    "title": "About Vision Graphics New York | NYC Sign Company",
    "description": "Learn who Vision Graphics is, where we make your NYC signs, and who installs them. A 60-year-old visual communications company. Send a photo for a quote.",
    "file": "about.php",
    "template": "landing",
    "content": "content/pages/about.json",
    "service": false,
    "image": "nyc-about-hero-01"
  },
  "/nyc/acrylic-signs/": {
    "title": "Acrylic signs with a clear design purpose | Vision Graphics New York",
    "description": "Acrylic offers several ways to present a business identity, from a simple wall panel to layered dimensional elements.",
    "file": "acrylic-signs.php",
    "template": "service",
    "content": "content/services/acrylic-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-acrylic-signs-960.webp",
    "draft_template": "landing",
    "draft_content": "content/pages/acrylic-signs.json",
    "draft_title": "Acrylic Signs NYC: Custom Logo & Standoff | Vision Graphics",
    "draft_description": "Custom acrylic signs for NYC offices and lobbies: clear, frosted, painted, and edge-lit panels, standoff mounts, acrylic letters, and a mounting guide.",
    "draft_image": "nyc-acrylic-signs-hero-01"
  },
  "/nyc/acrylic-sneeze-guards/": {
    "title": "Acrylic barrier concepts for counters | Vision Graphics New York",
    "description": "An acrylic counter barrier is a physical screen that must fit the way staff and customers use the space.",
    "file": "acrylic-sneeze-guards.php",
    "template": "service",
    "content": "content/services/acrylic-sneeze-guards.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-hero-image-960.webp"
  },
  "/nyc/ada-signs/": {
    "title": "ADA Signs NYC | Braille Room & Exit Signs | Vision Graphics",
    "description": "Braille and tactile ADA signs for NYC offices, schools, and buildings: room, restroom, and exit signs, with a requirements guide and installation options.",
    "file": "ada-signs.php",
    "template": "landing",
    "content": "content/pages/ada-signs.json",
    "service": true,
    "image": "nyc-ada-signs-hero-01"
  },
  "/nyc/apparel/": {
    "title": "Branded apparel project planning | Vision Graphics New York",
    "description": "Branded apparel can connect the appearance of a team with the graphics on its vehicles, events and workplace.",
    "file": "apparel.php",
    "template": "service",
    "content": "content/services/apparel.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/banners/": {
    "file": "banners.php",
    "template": "landing",
    "content": "content/pages/banners.json",
    "service": true,
    "image": "nyc-banners-hero-01",
    "title": "Custom Banners NYC | Vinyl, Mesh & Fabric | Vision Graphics",
    "description": "Custom vinyl, mesh and fabric banners for NYC storefronts, events and job sites, with grommets, pole pockets and hems, plus delivery or installation options."
  },
  "/nyc/blade-signs/": {
    "title": "Blade Signs NYC | Projecting Signs | Vision Graphics",
    "description": "Custom blade and projecting signs for NYC storefronts. Flat, lit, and dimensional designs, with bracket details, permit guidance, and partner installation.",
    "file": "blade-signs.php",
    "template": "landing",
    "content": "content/pages/blade-signs.json",
    "service": true,
    "image": "nyc-blade-signs-hero-01"
  },
  "/nyc/brooklyn/": {
    "file": "brooklyn.php",
    "template": "landing",
    "content": "content/pages/brooklyn.json",
    "service": true,
    "image": "nyc-brooklyn-hero-01",
    "title": "Brooklyn Signs: Custom Business Signs | Vision Graphics NYC",
    "description": "Custom signs for Brooklyn storefronts, offices, and buildings, from Williamsburg to Bay Ridge. Design, fabrication, permit guidance, and partner installation."
  },
  "/nyc/building-signs/": {
    "title": "Building Signs NYC: ID and Address Numbers | Vision Graphics",
    "description": "Building identification and address signs for NYC offices, campuses, and mixed-use buildings: letters, plaques, and address numbers, made in Salt Lake City.",
    "file": "building-signs.php",
    "template": "landing",
    "content": "content/pages/building-signs.json",
    "service": true,
    "image": "nyc-building-signs-hero-01"
  },
  "/nyc/business-signs/": {
    "title": "Business signs for the complete customer journey | Vision Graphics New York",
    "description": "Business signage works best when each piece answers a real question: Is this the right place?",
    "file": "business-signs.php",
    "template": "service",
    "content": "content/services/business-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/cabinet-signs/": {
    "title": "Cabinet sign planning for business identity | Vision Graphics New York",
    "description": "A cabinet sign places the message within a single enclosure, making the sign face a defined canvas for a name, logo or coordinated tenant identity.",
    "file": "cabinet-signs.php",
    "template": "service",
    "content": "content/services/cabinet-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-exterior-signs-960.webp",
    "draft_template": "landing",
    "draft_content": "content/pages/cabinet-signs.json",
    "draft_title": "Lightbox & Cabinet Signs NYC: Illuminated | Vision Graphics",
    "draft_description": "Lightbox and cabinet signs for NYC storefronts: lit boxes, push-through and printed faces, refacing of existing cabinets, and a guide to lit sign permits.",
    "draft_image": "nyc-cabinet-signs-hero-01"
  },
  "/nyc/channel-letter-signs/": {
    "file": "channel-letter-signs.php",
    "template": "landing",
    "content": "content/pages/channel-letter-signs.json",
    "service": true,
    "image": "nyc-channel-letter-signs-hero-01",
    "title": "Channel Letter Signs NYC | Front-Lit and Halo-Lit | Vision Graphics NYC",
    "description": "Custom channel letter signs for New York City storefronts. Front-lit, halo-lit, and combination LED letters, with permit guidance, fabrication, and installation."
  },
  "/nyc/construction-signs/": {
    "title": "Construction Signs NYC: Site & DOB Panels | Vision Graphics",
    "description": "Construction signs for NYC sites: DOB project information panels, sidewalk shed panels and safety signs, plus a guide to which city rule covers which sign.",
    "template": "landing",
    "content": "content/pages/construction-signs.json",
    "service": true,
    "image": "nyc-construction-signs-hero-01",
    "status": "draft"
  },
  "/nyc/contact/": {
    "file": "contact.php",
    "template": "landing",
    "content": "content/pages/contact.json",
    "service": false,
    "image": "/nyc/assets/vg-logo-dark.webp",
    "title": "Request a Sign Quote in NYC | Vision Graphics NYC",
    "description": "Send photos and a few details about your NYC sign project. A Vision Graphics project lead replies within one business day with next steps and a quote."
  },
  "/nyc/corrugated-signage/": {
    "title": "Corrugated signs for planned short-term use | Vision Graphics New York",
    "description": "Corrugated plastic signs can be a practical format for temporary messages, events and property marketing when the application suits a lightweight panel.",
    "file": "corrugated-signage.php",
    "template": "service",
    "content": "content/services/corrugated-signage.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/custom-decals/": {
    "title": "Custom decals for consistent brand details | Vision Graphics New York",
    "description": "A decal is a small graphic with a specific job, whether it identifies equipment, carries a business logo or marks a promotional item.",
    "file": "custom-decals.php",
    "template": "service",
    "content": "content/services/custom-decals.json",
    "service": true,
    "image": "/nyc/assets/mcs-custom-decals-960.webp"
  },
  "/nyc/custom-signs/": {
    "file": "custom-signs.php",
    "template": "service",
    "content": "content/services/custom-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp",
    "title": "Custom signs shaped around the job | Vision Graphics New York",
    "description": "A custom sign starts with a communication problem, not a predetermined material."
  },
  "/nyc/digital-signs/": {
    "title": "Digital sign project planning | Vision Graphics New York",
    "description": "Digital signage introduces a changing content system rather than a single printed message.",
    "file": "digital-signs.php",
    "template": "service",
    "content": "content/services/digital-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/dimensional-letter-signs/": {
    "title": "Dimensional Letters & 3D Signs NYC | Vision Graphics",
    "description": "Custom 3D dimensional letters for NYC lobbies, offices, and storefronts in metal, acrylic, or PVC. Compare materials and mounting, with partner installation.",
    "file": "dimensional-letter-signs.php",
    "template": "landing",
    "content": "content/pages/dimensional-letter-signs.json",
    "service": true,
    "image": "nyc-dimensional-letter-signs-hero-01"
  },
  "/nyc/door-signs/": {
    "title": "Custom Door Signs & Nameplates NYC | Vision Graphics",
    "description": "Custom door signs and nameplates for NYC offices and buildings: suite numbers, room IDs, changeable inserts and door numbers, with installation options.",
    "file": "door-signs.php",
    "template": "landing",
    "content": "content/pages/door-signs.json",
    "service": true,
    "image": "nyc-door-signs-hero-01"
  },
  "/nyc/environmental-graphics/": {
    "title": "Environmental graphics for a connected place | Vision Graphics New York",
    "description": "Environmental graphics bring branding, storytelling and useful information into the physical space.",
    "file": "environmental-graphics.php",
    "template": "service",
    "content": "content/services/environmental-graphics.json",
    "service": true,
    "image": "/nyc/assets/mcs-interior-signs-960.webp"
  },
  "/nyc/exterior-signs/": {
    "title": "Exterior Signs NYC: Outdoor Business Signs | Vision Graphics",
    "description": "Outdoor business signs for NYC storefronts and buildings. Channel letters, storefront, blade, and building signs, designed, made, and installed. Get a quote.",
    "file": "exterior-signs.php",
    "template": "landing",
    "content": "content/pages/exterior-signs.json",
    "service": true,
    "image": "nyc-exterior-signs-hero-01"
  },
  "/nyc/flags/": {
    "title": "Branded flags for event and display planning | Vision Graphics New York",
    "description": "A branded flag introduces movement and a tall visual element into an event or promotional setting.",
    "file": "flags.php",
    "template": "service",
    "content": "content/services/flags.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-building-sign-type-banners-flags-960.webp"
  },
  "/nyc/fleet-wraps/": {
    "title": "Fleet graphics with consistent decisions | Vision Graphics New York",
    "description": "A fleet should look connected even when the vehicles are not identical.",
    "file": "fleet-wraps.php",
    "template": "service",
    "content": "content/services/fleet-wraps.json",
    "service": true,
    "image": "/nyc/assets/mcs-fleet-wraps-960.webp"
  },
  "/nyc/floor-graphics/": {
    "file": "floor-graphics.php",
    "template": "landing",
    "content": "content/pages/floor-graphics.json",
    "service": true,
    "image": "nyc-floor-graphics-hero-01",
    "title": "Floor Graphics NYC: Logo Floors and Decals | Vision Graphics",
    "description": "Custom floor graphics and decals for NYC lobbies, stores and events: logo floors, wayfinding arrows and promos, with slip resistance and floor types explained."
  },
  "/nyc/gallery/custom-signs/": {
    "title": "Custom sign design inspiration | Vision Graphics New York",
    "description": "Custom sign examples show how a particular message can be expressed through shape, material and placement.",
    "file": "gallery--custom-signs.php",
    "template": "raw",
    "content": "pages/gallery--custom-signs.php",
    "service": false,
    "image": "/nyc/assets/mcs-window-graphics-960.webp"
  },
  "/nyc/gallery/exterior-signs/": {
    "title": "Exterior sign inspiration | Vision Graphics New York",
    "description": "Exterior sign photographs show how a business identity sits within a larger streetscape.",
    "file": "gallery--exterior-signs.php",
    "template": "raw",
    "content": "pages/gallery--exterior-signs.php",
    "service": false,
    "image": "/nyc/assets/mcs-window-graphics-960.webp"
  },
  "/nyc/gallery/": {
    "title": "Sign and graphics project inspiration | Vision Graphics New York",
    "description": "Explore visual approaches to business signs, interiors, vehicles and event displays, then use the examples to sharpen your own project brief.",
    "file": "gallery.php",
    "template": "raw",
    "content": "pages/gallery.php",
    "service": false,
    "image": "/nyc/assets/mcs-window-graphics-960.webp"
  },
  "/nyc/gallery/interior-signs/": {
    "title": "Interior sign inspiration | Vision Graphics New York",
    "description": "Interior sign examples are most useful when you look at how the graphics relate to the room.",
    "file": "gallery--interior-signs.php",
    "template": "raw",
    "content": "pages/gallery--interior-signs.php",
    "service": false,
    "image": "/nyc/assets/mcs-new-hero-image-960.webp"
  },
  "/nyc/gallery/trade-show-graphics/": {
    "title": "Trade show and display inspiration | Vision Graphics New York",
    "description": "Event graphics are easiest to assess as a group: the backdrop introduces the brand, portable displays support a message and close-range materials help a conversation continue.",
    "file": "gallery--trade-show-graphics.php",
    "template": "raw",
    "content": "pages/gallery--trade-show-graphics.php",
    "service": false,
    "image": "/nyc/assets/mcs-new-service-trade-show-displays-960.webp"
  },
  "/nyc/gallery/vehicle-wraps/": {
    "title": "Vehicle graphics inspiration | Vision Graphics New York",
    "description": "Vehicle examples can help you compare full coverage, partial wraps and focused lettering before choosing a direction.",
    "file": "gallery--vehicle-wraps.php",
    "template": "raw",
    "content": "pages/gallery--vehicle-wraps.php",
    "service": false,
    "image": "/nyc/assets/mcs-new-service-vehicle-wraps-960.webp"
  },
  "/nyc/hanging-signs/": {
    "file": "hanging-signs.php",
    "template": "service",
    "content": "content/services/hanging-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-exterior-signs-960.webp",
    "title": "Hanging signs that use the overhead space | Vision Graphics New York",
    "description": "Hanging signs can make a destination visible when wall space is limited or when a message needs to be seen above surrounding activity."
  },
  "/nyc/": {
    "file": "home.php",
    "template": "landing",
    "content": "content/pages/home.json",
    "service": false,
    "image": "nyc-home-hero-01",
    "title": "Custom Signs NYC: Design, Build & Install | Vision Graphics",
    "description": "Custom signs for New York City businesses and property managers. Storefront, lobby, and office signs from design to installation. Send a photo for a quote."
  },
  "/nyc/interior-directory-signs/": {
    "file": "interior-directory-signs.php",
    "template": "landing",
    "content": "content/pages/interior-directory-signs.json",
    "service": true,
    "image": "nyc-interior-directory-signs-hero-01",
    "title": "Office Directory Signs NYC | Building & Lobby Directories",
    "description": "Office and building directory signs for NYC lobbies and multi-tenant buildings. Changeable tenant inserts, clear layouts, and installation. Get a quote."
  },
  "/nyc/interior-signs/": {
    "file": "interior-signs.php",
    "template": "landing",
    "content": "content/pages/interior-signs.json",
    "service": true,
    "image": "nyc-interior-signs-hero-01",
    "title": "Interior Signs NYC: Lobby, Office & ADA | Vision Graphics",
    "description": "Interior signs for New York City offices and buildings. Lobby, office, ADA, and wayfinding signs, designed, made, and installed through one project lead."
  },
  "/nyc/large-format-printing-services/": {
    "title": "Large Format Printing NYC | Posters, Banners & Wall Graphics",
    "description": "Large format printing for NYC posters, foam board, banners, wall and window graphics, and event displays, with finishing, delivery, and installation options.",
    "file": "large-format-printing-services.php",
    "template": "landing",
    "content": "content/pages/large-format-printing-services.json",
    "service": true,
    "image": "nyc-large-format-printing-services-hero-01"
  },
  "/nyc/lobby-signs/": {
    "file": "lobby-signs.php",
    "template": "landing",
    "content": "content/pages/lobby-signs.json",
    "service": true,
    "image": "nyc-lobby-signs-hero-01",
    "title": "Lobby Signs NYC: Custom Reception Signage | Vision Graphics",
    "description": "Lobby and reception signs for NYC offices. Acrylic, brushed metal, and dimensional logo signs, with old sign removal and after-hours installs. Get a quote."
  },
  "/nyc/magnetic-signs/": {
    "title": "Magnetic signs for suitable removable applications | Vision Graphics New York",
    "description": "A magnetic sign can provide a removable message when the surface and use are appropriate.",
    "file": "magnetic-signs.php",
    "template": "service",
    "content": "content/services/magnetic-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/manhattan/": {
    "file": "manhattan.php",
    "template": "landing",
    "content": "content/pages/manhattan.json",
    "service": true,
    "image": "nyc-manhattan-hero-01",
    "title": "Signs Manhattan: Offices & Storefronts | Vision Graphics NYC",
    "description": "Sign company for Manhattan offices, lobbies, and storefronts: building approvals, insurance certificates, after-hours installs, and landmark district planning."
  },
  "/nyc/metal-signs/": {
    "title": "Metal signs with a considered finish | Vision Graphics New York",
    "description": "Metal can give a sign a crisp edge, a reflective surface or a restrained industrial character.",
    "file": "metal-signs.php",
    "template": "service",
    "content": "content/services/metal-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-metal-signs-960.webp",
    "draft_template": "landing",
    "draft_content": "content/pages/metal-signs.json",
    "draft_title": "Custom Metal Signs NYC: Letters & Plaques | Vision Graphics",
    "draft_description": "Custom metal signs for NYC businesses: aluminum panels, plaques, metal letters, and a guide to choosing the metal, with finishes for indoor and outdoor use.",
    "draft_image": "nyc-metal-signs-hero-01"
  },
  "/nyc/mission-statement-signs/": {
    "title": "Mission Statement Signs & Values Walls | Vision Graphics",
    "description": "Mission statement signs and core values walls for NYC offices, schools, and clinics in dimensional letters, acrylic panels, wall graphics, or vinyl lettering.",
    "file": "mission-statement-signs.php",
    "template": "landing",
    "content": "content/pages/mission-statement-signs.json",
    "service": true,
    "image": "nyc-mission-statement-signs-hero-01"
  },
  "/nyc/monument-signs/": {
    "title": "Monument Signs NYC: Campus Entrance Signs | Vision Graphics",
    "description": "Custom monument signs for NYC campuses, schools, hospitals, houses of worship, and co-ops: stone, aluminum, and lit designs, with zoning limits explained.",
    "file": "monument-signs.php",
    "template": "landing",
    "content": "content/pages/monument-signs.json",
    "service": true,
    "image": "nyc-monument-signs-hero-01"
  },
  "/nyc/office-signs/": {
    "file": "office-signs.php",
    "template": "landing",
    "content": "content/pages/office-signs.json",
    "service": true,
    "image": "nyc-office-signs-hero-01",
    "title": "Office Signs NYC | Custom Office Signage | Vision Graphics",
    "description": "Custom office signs for NYC workplaces. Room ID, wall, suite, and wayfinding signs, designed as one system and installed around your business hours. Get a quote."
  },
  "/nyc/offices-properties/": {
    "title": "Signs for offices and managed properties | Vision Graphics New York",
    "description": "Office and property signage needs to serve both the brand and the building.",
    "file": "offices-properties.php",
    "template": "service",
    "content": "content/services/offices-properties.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-corporate-lobby-signs-business-lobby-signage-960.webp"
  },
  "/nyc/parking-signs/": {
    "file": "parking-signs.php",
    "template": "service",
    "content": "content/services/parking-signs.json",
    "service": true,
    "image": "/nyc/assets/vg-wayfinding-ada-960.webp",
    "title": "Parking and property-use signs | Vision Graphics New York",
    "description": "Parking signs help a property explain where vehicles should go and which spaces have a particular purpose."
  },
  "/nyc/political-signs/": {
    "title": "Campaign signs with clear approved artwork | Vision Graphics New York",
    "description": "Campaign signs need a concise message, consistent identity and accurate approved content.",
    "file": "political-signs.php",
    "template": "service",
    "content": "content/services/political-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/post-and-panel-signs/": {
    "file": "post-and-panel-signs.php",
    "template": "service",
    "content": "content/services/post-and-panel-signs.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp",
    "title": "Post and panel sign concepts for property information | Vision Graphics New York",
    "description": "A post and panel sign places a defined message between or alongside supports, often near a property entrance or an approved temporary display area.",
    "draft_template": "landing",
    "draft_content": "content/pages/post-and-panel-signs.json",
    "draft_title": "Post and Panel Signs NYC: Tenant Panels | Vision Graphics",
    "draft_description": "Post and panel signs for NYC plazas, campuses and properties: tenant panels, directional posts and entrance signs, plus a guide to permits and installing posts.",
    "draft_image": "nyc-post-and-panel-signs-hero-01"
  },
  "/nyc/products/": {
    "title": "Explore signs and graphics by purpose | Vision Graphics New York",
    "description": "The most useful place to begin is the job the sign needs to do.",
    "file": "products.php",
    "template": "service",
    "content": "content/services/products.json",
    "service": false,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/projects/big-d-construction/": {
    "title": "Big-D Construction Project | Vision Graphics New York",
    "description": "Vision Graphics supports Big-D Construction, Big-D Signature and Big-D Heavy Industrial with fleet graphics, construction site signage, safety.",
    "file": "projects--big-d-construction.php",
    "template": "raw",
    "content": "pages/projects--big-d-construction.php",
    "service": false,
    "image": "/nyc/assets/vg-project-big-d-construction.webp"
  },
  "/nyc/projects/cafe-rio/": {
    "title": "Café Rio Project | Vision Graphics New York",
    "description": "Vision Graphics worked with Café Rio on repeatable interior graphics, digital displays and branded delivery van graphics. A dedicated ordering portal.",
    "file": "projects--cafe-rio.php",
    "template": "raw",
    "content": "pages/projects--cafe-rio.php",
    "service": false,
    "image": "/nyc/assets/vg-project-cafe-rio.webp"
  },
  "/nyc/projects/eos-fitness/": {
    "title": "EōS Fitness Project | Vision Graphics New York",
    "description": "Vision Graphics supports EōS Fitness with environmental and facility graphics, digital displays, marketing materials and multi-location campaign.",
    "file": "projects--eos-fitness.php",
    "template": "raw",
    "content": "pages/projects--eos-fitness.php",
    "service": false,
    "image": "/nyc/assets/vg-project-eos-fitness.jpg"
  },
  "/nyc/projects/": {
    "title": "VG Project Stories | Vision Graphics New York",
    "description": "Explore genuine Vision Graphics projects for Big-D Construction, Café Rio and EōS Fitness, with ideas for your New York signs and graphics.",
    "file": "projects.php",
    "template": "raw",
    "content": "pages/projects.php",
    "service": false,
    "image": "/nyc/assets/vg-project-big-d-construction.webp"
  },
  "/nyc/pylon-signs/": {
    "title": "Pylon Signs NYC: Multi-Tenant and Lit | Vision Graphics",
    "description": "Custom pylon signs for NYC shopping centers, gas stations, dealerships and plazas: multi-tenant panels, lit cabinets, zoning limits and install planning.",
    "file": "pylon-signs.php",
    "template": "landing",
    "content": "content/pages/pylon-signs.json",
    "service": true,
    "image": "nyc-pylon-signs-hero-01"
  },
  "/nyc/real-estate-signs/": {
    "title": "Real Estate Signs NYC: Leasing and Broker | Vision Graphics",
    "description": "Real estate signs for NYC brokers, landlords and developers: leasing banners, window graphics, broker panels and open house signs, made in Salt Lake City.",
    "file": "real-estate-signs.php",
    "template": "landing",
    "content": "content/pages/real-estate-signs.json",
    "service": true,
    "image": "nyc-real-estate-signs-hero-01"
  },
  "/nyc/resources/": {
    "title": "Resources for a better sign project brief | Vision Graphics New York",
    "description": "A little preparation can make a sign project easier to discuss and review.",
    "file": "resources.php",
    "template": "raw",
    "content": "pages/resources.php",
    "service": false,
    "image": "/nyc/assets/vg-logo-dark.webp"
  },
  "/nyc/resources/lobby-sign-cost-nyc/": {
    "file": "resources--lobby-sign-cost-nyc.php",
    "template": "blog",
    "content": "content/blog/resources--lobby-sign-cost-nyc.json",
    "service": false,
    "image": "nyc-lobby-sign-cost-nyc-hero-01",
    "title": "Lobby Sign Cost in NYC: 2026 Price Guide | Vision Graphics",
    "description": "Lobby sign prices in NYC by material, plus the costs most guides miss: removal, wall patching, after-hours installs and building insurance requirements."
  },
  "/nyc/resources/material-lifecycle/": {
    "title": "Questions to ask about a sign’s useful life | Vision Graphics New York",
    "description": "A thoughtful sign specification considers what happens before and after the first installation.",
    "file": "resources--material-lifecycle.php",
    "template": "service",
    "content": "content/services/resources--material-lifecycle.json",
    "service": false,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/resources/project-brief/": {
    "file": "resources--project-brief.php",
    "template": "blog",
    "content": "content/blog/resources--project-brief.json",
    "service": false,
    "image": "nyc-project-brief-hero-01",
    "title": "Sign Quote Checklist for NYC: What to Send | Vision Graphics",
    "description": "Get an accurate sign quote in NYC the first time. Photos, measurements, artwork, materials, and building requirements to send, in one checklist. Start here."
  },
  "/nyc/resources/seasonal-signage/": {
    "title": "Plan seasonal graphics as a repeatable program | Vision Graphics New York",
    "description": "Seasonal signage works best when the campaign has a clear message, a defined display period and an agreed plan for removal or reuse.",
    "file": "resources--seasonal-signage.php",
    "template": "service",
    "content": "content/services/resources--seasonal-signage.json",
    "service": false,
    "image": "/nyc/assets/mcs-new-service-custom-signs-960.webp"
  },
  "/nyc/restaurants/": {
    "file": "restaurants.php",
    "template": "landing",
    "content": "content/pages/restaurants.json",
    "service": true,
    "image": "nyc-restaurants-hero-01",
    "title": "Restaurant Signs & Menu Boards NYC | Vision Graphics",
    "description": "Restaurant signs and menu boards for NYC, from the storefront to the dining room, plus permit guidance and installs scheduled around your service hours."
  },
  "/nyc/restroom-signs/": {
    "file": "restroom-signs.php",
    "template": "service",
    "content": "content/services/restroom-signs.json",
    "service": true,
    "image": "/nyc/assets/vg-wayfinding-ada-960.webp",
    "title": "Restroom signs within a clear interior system | Vision Graphics New York",
    "description": "Restroom identification is a small part of a building’s sign program with an important practical role."
  },
  "/nyc/retail/": {
    "title": "Retail Signage NYC: In-Store and POP | Vision Graphics",
    "description": "Retail signage for NYC stores: in-store graphics, POP displays, window promos, and seasonal changeovers, made in Salt Lake City and installed by partners.",
    "file": "retail.php",
    "template": "landing",
    "content": "content/pages/retail.json",
    "service": true,
    "image": "nyc-retail-hero-01"
  },
  "/nyc/retractable-banners/": {
    "title": "Retractable Banners & Pull-Up Stands NYC | Vision Graphics",
    "description": "Retractable banner stands for NYC trade shows, lobbies, and events. Compare stand types and sizes, ask about replacement graphics, and plan your event date.",
    "file": "retractable-banners.php",
    "template": "landing",
    "content": "content/pages/retractable-banners.json",
    "service": true,
    "image": "nyc-retractable-banners-hero-01"
  },
  "/nyc/school-signs/": {
    "title": "School Signs NYC | Signage for Schools | Vision Graphics",
    "description": "School signs for NYC schools and campuses: classroom and room signs, hallway wayfinding, school pride graphics, and event banners, with installation by partners.",
    "file": "school-signs.php",
    "template": "landing",
    "content": "content/pages/school-signs.json",
    "service": true,
    "image": "nyc-school-signs-hero-01"
  },
  "/nyc/sign-installation/": {
    "template": "landing",
    "content": "content/pages/sign-installation.json",
    "service": true,
    "image": "nyc-sign-installation-hero-01",
    "status": "published",
    "title": "Sign Installation in NYC: Removal & Repair | Vision Graphics",
    "description": "Sign installation in NYC for offices and storefronts. Old sign removal, wall patching, after-hours installs, and a certificate of insurance for your building."
  },
  "/nyc/signs-for-golf-tournaments/": {
    "title": "Golf tournament signs for an organized event | Vision Graphics New York",
    "description": "Tournament graphics need to welcome participants, recognize sponsors and help people find the right activity without overwhelming the course or venue.",
    "file": "signs-for-golf-tournaments.php",
    "template": "service",
    "content": "content/services/signs-for-golf-tournaments.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-retractable-banners-960.webp"
  },
  "/nyc/storefront-signs/": {
    "title": "Storefront Signs NYC | Shops & Restaurants | Vision Graphics",
    "description": "Storefront signs for NYC shops and restaurants: compare channel letter, blade, cabinet, and dimensional signs, plus permit rules and partner installation.",
    "file": "storefront-signs.php",
    "template": "landing",
    "content": "content/pages/storefront-signs.json",
    "service": true,
    "image": "nyc-storefront-signs-hero-01"
  },
  "/nyc/trade-show-displays/": {
    "title": "Trade Show Displays NYC | 10x10 Booths | Vision Graphics",
    "description": "Custom trade show displays and graphics for New York City events and the Javits Center. Portable displays, backdrops, banner stands, and large-format graphics.",
    "file": "trade-show-displays.php",
    "template": "landing",
    "content": "content/pages/trade-show-displays.json",
    "service": true,
    "image": "nyc-trade-show-displays-hero-01"
  },
  "/nyc/trailer-wraps/": {
    "title": "Trailer graphics for a large brand canvas | Vision Graphics New York",
    "description": "A trailer can provide generous room for a business identity, but scale alone does not make a message effective.",
    "file": "trailer-wraps.php",
    "template": "service",
    "content": "content/services/trailer-wraps.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-vehicle-wraps-960.webp"
  },
  "/nyc/truck-wraps/": {
    "title": "Truck graphics that respect the body lines | Vision Graphics New York",
    "description": "A truck offers prominent graphic space, but its cab, bed, box and rear doors may each need a different design treatment.",
    "file": "truck-wraps.php",
    "template": "service",
    "content": "content/services/truck-wraps.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-vehicle-wraps-960.webp"
  },
  "/nyc/van-wraps/": {
    "title": "Van wraps and graphics for working teams | Vision Graphics New York",
    "description": "A business van often serves as both transportation and a visible introduction to the team inside.",
    "file": "van-wraps.php",
    "template": "service",
    "content": "content/services/van-wraps.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-vehicle-wraps-960.webp"
  },
  "/nyc/vehicle-graphics/": {
    "title": "Vehicle lettering and focused graphics | Vision Graphics New York",
    "description": "Vehicle graphics do not have to cover every panel to communicate a business identity.",
    "file": "vehicle-graphics.php",
    "template": "service",
    "content": "content/services/vehicle-graphics.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-vehicle-wraps-960.webp"
  },
  "/nyc/vehicle-wraps/": {
    "title": "Vehicle wraps built around the vehicle | Vision Graphics New York",
    "description": "A vehicle wrap turns the body of a car, van or truck into a moving brand surface.",
    "file": "vehicle-wraps.php",
    "template": "service",
    "content": "content/services/vehicle-wraps.json",
    "service": true,
    "image": "/nyc/assets/mcs-new-service-vehicle-wraps-960.webp",
    "draft_template": "landing",
    "draft_content": "content/pages/vehicle-wraps.json",
    "draft_title": "Vehicle Wraps NYC: Commercial Wraps | Vision Graphics",
    "draft_description": "Commercial vehicle wraps for NYC fleets, vans, trucks and trailers. Compare lettering, partial and full wraps, see NYC marking rules, and request a quote.",
    "draft_image": "nyc-vehicle-wraps-hero-01"
  },
  "/nyc/vinyl-signs/": {
    "title": "Vinyl Signs & Vinyl Lettering NYC | Vision Graphics",
    "description": "Custom vinyl signs and lettering for NYC doors, glass, walls, and suites. Compare cut and printed vinyl, then plan installation through licensed partners.",
    "file": "vinyl-signs.php",
    "template": "landing",
    "content": "content/pages/vinyl-signs.json",
    "service": true,
    "image": "nyc-vinyl-signs-hero-01"
  },
  "/nyc/wall-decals/": {
    "title": "Wall decals for focused messages | Vision Graphics New York",
    "description": "Sometimes the room needs a few deliberate elements rather than an entire wall treatment.",
    "file": "wall-decals.php",
    "template": "service",
    "content": "content/services/wall-decals.json",
    "service": true,
    "image": "/nyc/assets/mcs-interior-signs-960.webp"
  },
  "/nyc/wall-graphics/": {
    "title": "Custom Wall Graphics & Murals NYC | Vision Graphics",
    "description": "Custom wall graphics and murals for NYC offices, schools, retail and gyms: wall wraps, cut decals and logo walls, with installation through licensed partners.",
    "file": "wall-graphics.php",
    "template": "landing",
    "content": "content/pages/wall-graphics.json",
    "service": true,
    "image": "nyc-wall-graphics-hero-01"
  },
  "/nyc/wall-murals/": {
    "title": "Custom wall murals for immersive interiors | Vision Graphics New York",
    "description": "A wall mural gives imagery the scale of the room.",
    "file": "wall-murals.php",
    "template": "service",
    "content": "content/services/wall-murals.json",
    "service": true,
    "image": "/nyc/assets/mcs-wall-murals-960.webp"
  },
  "/nyc/wayfinding-signs/": {
    "title": "Wayfinding and Directional Signs NYC | Vision Graphics",
    "description": "Wayfinding and directional signs for NYC offices, schools, and multi-tenant buildings: route planning, wall and overhead signs, plus installation by partners.",
    "file": "wayfinding-signs.php",
    "template": "landing",
    "content": "content/pages/wayfinding-signs.json",
    "service": true,
    "image": "nyc-wayfinding-signs-hero-01"
  },
  "/nyc/window-film/": {
    "title": "Window Film NYC: Frosted & Privacy Film | Vision Graphics",
    "description": "Frosted and privacy window film for NYC offices and conference rooms: bands, panels, and cut logos, plus glass door marking rules and partner installation.",
    "file": "window-film.php",
    "template": "landing",
    "content": "content/pages/window-film.json",
    "service": true,
    "image": "nyc-window-film-hero-01"
  },
  "/nyc/window-graphics/": {
    "title": "Window Graphics NYC: Decals & Lettering | Vision Graphics",
    "description": "Window graphics for NYC storefronts: cut vinyl lettering, printed decals, perforated one-way film, and seasonal swaps, with installation by licensed partners.",
    "file": "window-graphics.php",
    "template": "landing",
    "content": "content/pages/window-graphics.json",
    "service": true,
    "image": "nyc-window-graphics-hero-01"
  }
}
VGNYC_MANIFEST
, true);
