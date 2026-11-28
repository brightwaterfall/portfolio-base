# Aurelia: hotel-theme landing page (WordPress + Elementor)

A landing page modelled on the Almaris theme landing page (themewant.com), built as a local WordPress site with Elementor.
It copies the structure, palette, fonts and effects. Brand, text and images are our own.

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
- "Demo Preview", "Inner Pages Preview" and the two hero screenshots are **mock-ups drawn by `make-images.php`** from those photos, as stand-ins for real screenshots of your demos. Replace them in Elementor (or in `images/` before rebuilding) once you have real ones.

## Before using it for real

- Links: the demo cards and the "Purchase Now" buttons point at `#` or `#pricing`. Set the real URLs in Elementor.
- Reviews and prices are sample content.
- Settings > Reading: the site is hidden from search engines.
