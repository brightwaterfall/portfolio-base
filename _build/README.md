# Silverlake Management Consulting: portfolio site (WordPress + Elementor)

A concise one-page site built from `Silverlake.docx`: hero, About, the four practices (each with its three offerings),
contact call to action and footer.

- Site: http://localhost/silverlake/
- Admin: http://localhost/silverlake/wp-admin/ (login saved in `E:\xampp\silverlake-admin-login.txt`)
- Database `silverlake` on XAMPP's MariaDB (root, no password).
- `E:\xampp\htdocs\silverlake` is a junction to this folder, so Apache serves it with no config change.
- WordPress core, Elementor and Hello Elementor were copied from the local portfolio-base site.

## What is where

- **The page**: Pages > Home > Edit with Elementor. Every section is a container; cards use standard widgets
  (Image, Heading, Text Editor, Icon List, Icon Box, Button), so text, images and links are editable there.
- **Theme** `wp-content/themes/silverlake` (child of Hello Elementor):
  - `style.css`: navy `#0D2236`, lake blue `#2B6E99` / `#8FB8D6`, silver `#C9D2DC`; DM Serif Display + Inter.
    Elementor elements get the look through CSS classes (`sl-card`, `sl-notebook`, `sl-letter`, ...) in Advanced > CSS Classes.
  - `template-parts/header.php`, `footer.php`: logo, menu (Appearance > Menus > "Main"), footer columns.
  - Contact email, phone, location and header button: Appearance > Customize > Silverlake contact.
  - `assets/site.js`: sticky header, mobile menu, active menu link.

## Object design

Every element is drawn as the real object it stands for (CSS in `style.css`, small SVGs in the theme`s `assets/`):
business cards and luggage tags (About), spiral notebook / certificate with seal /
clipboard / manila dossier with paper clip and stamp (the four practices),
and a letter in an envelope with stamp, postmark and wax seal (Contact).
The object is chosen by the container CSS class (`sl-notebook`, `sl-diploma`, `sl-clipboard`, `sl-dossier`,,
 `sl-envelope`, `sl-letter`); all text stays in normal Elementor widgets.

## Build scripts (this folder; Apache does not serve it)

```
C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\install.php"       # wp-config + install (once)
C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\setup.php"         # theme, plugin, settings
C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\fetch-images.php"  # photos -> images/
C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\build.php"         # Elementor kit, Home page, menu
```

`build.php` overwrites the Home page. After editing in Elementor, either update the script too or stop rebuilding.

## Images

Unsplash photos (free licence), ids listed in `fetch-images.php`: Kuala Lumpur skyline (hero, contact),
team meeting (About), analytics, students, workshop and document signing (service cards).

## Before going live

- No email/phone is in the brief: set them in the Customizer, then run `build.php` again so
  "Talk to Us" / "Start a Conversation" become mailto links (they point to #contact until then).
- Settings > Reading: the site is hidden from search engines.
