# Kevin Peterson Portfolio — WordPress Theme

A custom one-page portfolio theme for a fashion designer, built for the
Gutenberg block editor. No page builders, no third-party themes — everything
is native WordPress.

## Features

- **One-page layout**: video hero, About, Works gallery, Services, Contact.
- **100% Gutenberg-editable** — the whole page is core blocks (Cover, Heading,
  Paragraph, Columns, Image, Shortcode). Change any text, image or the
  background video from the page editor.
- **Auto setup** — on activation the theme creates the "Home" page from the
  bundled block pattern and sets it as the static front page.
- **Montserrat** (Google Fonts variable font) across the whole design.
- **GSAP ScrollTrigger** reveal animations + image parallax.
- **Lenis** smooth scrolling.
- **Custom cursor** (auto-disabled on touch devices).
- **AJAX contact form** (`[kp_contact_form]`) with nonce + honeypot spam
  protection, sends to the site admin email.
- Respects `prefers-reduced-motion`; content is fully readable with JS off.

## Installation

1. `Appearance → Themes → Add New Theme → Upload Theme`
2. Choose `kevinpeterson.zip`, install, **Activate**.
3. Done — visit the site. The front page is created automatically.
4. Set the brand name: `Settings → General → Site Title` → `KEVIN PETERSON`
   (the header and footer use the Site Title).

If the zip is larger than your host's upload limit, unzip and copy the
`kevinpeterson` folder to `wp-content/themes/` via FTP or your host's file
manager, then activate it from `Appearance → Themes`.

## Editing content (Gutenberg)

Open `Pages → Home → Edit`. Every section is a block:

- **Headings / text** — click and type, like any document.
- **Hero background video** — select the Cover block (click the hero, then
  choose "Cover" in the breadcrumb bar at the bottom), then toolbar →
  **Replace** → upload a new video. Overlay darkness = "Overlay opacity"
  in the block sidebar.
- **Images** — click an image → toolbar → **Replace**.
- **Works gallery** — it's a row of Image blocks inside a group. Duplicate
  one (⋮ → Duplicate) to add more works.
- **Services** — each service is a small group (heading + paragraph).
  Duplicate a group to add service 05.
- **Contact info** — plain paragraphs; edit directly.
- **Contact form** — the `[kp_contact_form]` shortcode. Submissions go to
  `Settings → General → Administration Email Address`.

Add parallax to any image: select it → block sidebar → Advanced →
**Additional CSS class(es)** → add `kp-parallax`.

Rebuild the page from scratch anytime: `+` inserter → **Patterns** →
"Kevin Peterson — One Page Portfolio".

## Menus

The header/footer nav falls back to the one-page anchors automatically
(#about, #works, #services, #contact). To customise:
`Appearance → Menus` → create a menu with Custom Links → assign to
"Primary Menu (header)" and/or "Footer Menu".

## File structure

```
kevinpeterson/
├── style.css              Theme header + all front-end styles
├── theme.json             Editor settings (palette, Montserrat, sizes)
├── functions.php          Setup, enqueues, menus
├── header.php / footer.php
├── front-page.php / page.php / index.php
├── inc/
│   ├── contact-form.php   [kp_contact_form] shortcode + AJAX handler
│   └── starter-content.php Auto-creates the front page on activation
├── patterns/
│   └── portfolio-page.php The full one-page layout as a block pattern
└── assets/
    ├── css/editor.css     Gutenberg canvas tweaks
    ├── js/                gsap, ScrollTrigger, lenis (bundled) + main.js
    ├── img/               Default images
    └── video/hero-bg.mp4  Default hero video (web-compressed)
```

## Notes for developers

- Scripts are enqueued in the footer with `filemtime()` cache-busting.
- Animation initial states are set from JS (progressive enhancement).
- The pattern uses only core blocks — no block validation risk on export.
- Emails use `wp_mail()`; for reliable delivery install an SMTP plugin
  (e.g. WP Mail SMTP).
