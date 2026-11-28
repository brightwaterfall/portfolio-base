# Aurelia: hotel-theme landing page (WordPress + Elementor)

A landing page modelled on the Almaris theme landing page (themewant.com), built as a local WordPress site with Elementor.
It follows that page section by section, with sizes, colours, fonts, spacing and effects measured on it in the browser
(offer bar, transparent-then-fixed header, hero with screenshot collages and gold fade, 3 features, 20 demo previews,
8 reviews, booking-features carousel, 10 inner pages, full-screen call to action; no pricing section and no footer, as on
the reference). Brand name, wording and images are our own.

- Site: http://localhost/portfolio-base/
- Admin: http://localhost/portfolio-base/wp-admin/ (login saved in `E:\xampp\portfolio-base-admin-login.txt`)
- Database `portfolio_base` on XAMPP's MariaDB (root, no password).
- `E:\xampp\htdocs\portfolio-base` is a folder link (junction) to this repo, so Apache serves it without any config change.

## What is where

- **The page** is the "Home" page, built with Elementor (Pages > Home > Edit with Elementor). Every section is a container, and every card is a standard widget (Image Box, Heading, Icon List, Button, Star Rating), so text, images, links, columns and spacing can all be edited there.
- **Theme** `wp-content/themes/aurelia`, a child of Hello Elementor:
  - `style.css`: the look. Gold `#ab8965`, charcoal `#181818` / `#232323`, Marcellus for titles, Jost for text, plus the hover effects. Elementor elements get it through CSS classes (`au-dark`, `au-demo`, `au-plan`, …), set in Advanced > CSS Classes.
  - `template-parts/header.php`: the promo bar (countdown, coupon copy) and the sticky header. Its texts, coupon and end date are in Appearance > Customize > Promo bar. With no end date, the countdown runs to next Monday.
  - `assets/site.js`: countdown, coupon copy, sticky header, mobile menu, active menu link, hero parallax, review carousel, back-to-top.
- **Plugins:** Elementor 4.3.6 (free) and Hello Elementor 3.5.1, copied from the local pontedi site. The menu is in Appearance > Menus ("Main").

## Build scripts (this folder; Apache does not serve it)

```
C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\install.php"      # wp-config + WordPress install (once)
C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\setup.php"        # theme, plugin, settings
C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\make-images.php"  # photos + demo mock-ups -> _build/images
C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\build.php"        # Elementor kit, Home page, menu
```

`build.php` overwrites the Home page with the content in the script. After editing in Elementor, either update the script too or stop rebuilding.
It re-imports an image only when its file has changed.

## Images

- Photos: hotel and resort photos from Unsplash (free licence), cached in `images/src/`.
- Everything else is **drawn by `make-images.php`** from those photos, as stand-ins for real screenshots: the hero collages
  (`hero-shot-left/right.png`), the 20 demo previews and 10 inner-page previews (4:3), the 3 feature images (booking form,
  page builder, templates) and the 6 booking-feature cards. Replace them in Elementor (or in `images/` before rebuilding) once you have real ones.
- The booking carousel captions are the image titles (Media Library > title).

## Before using it for real

- Links: the demo cards point at `#`, and the buttons at `#demos`. Set the real URLs in Elementor and in Appearance > Customize > Promo bar.
- Reviews are sample content.
- Settings > Reading: the site is hidden from search engines.

## Portfolio (the "Portfolio" section, formerly the demo grid)

The projects are listed in `projects.json` (`title`, `url`, `group` = filter tab, optional `"new": true` for the NEW badge,
optional `"shot"` = another address to screenshot, e.g. a local copy). To add or change projects:

```
node "E:\xampp\portfolio base\_build\capture.mjs"                 # screenshots new projects (desktop + phone) into shots/
node "E:\xampp\portfolio base\_build\capture.mjs" --force --wait=12000 <slug>   # retake slow ones
C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\make-portfolio.php"        # cards: images/portfolio-<slug>.jpg
C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\build.php"                 # rebuild the page
```

- Cookie banners and pop-ups are hidden with CSS; nothing is clicked. Sites that show a bot check, an age gate or a blank page
  get no usable shot: put your own screenshots in `shots/<slug>-desktop.png` (1440 wide, ~1700 tall) and `shots/<slug>-mobile.png`
  (390 x 1200) and run `make-portfolio.php` again. A project with no card image is left out of the page.
- When the phone shot is empty (some Shopify stores show a verification page), the card uses the desktop view only.
