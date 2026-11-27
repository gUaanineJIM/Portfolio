# The Developer’s Journal

A complete, local Laravel portfolio presented as an interactive hardcover journal. Built with Laravel 12, Blade components, Vite, Tailwind CSS 4, Alpine.js, inline SVG icons, and locally bundled DM Sans / Cormorant Garamond fonts. No external runtime APIs, database, authentication, admin dashboard, or page-flip library.

## Requirements

- PHP 8.2 or newer supported by Laravel 12, with Laravel’s standard extensions (including mbstring, openssl, fileinfo, PDO, DOM, and XML).
- Composer 2; PHP zip or an archive extraction tool for dependency installation.
- Node.js 20.19+ or 22.12+ and npm (this build used Node 24).

## Start this installed copy on Windows

Dependencies and production assets have already been installed and built. In PowerShell:

```powershell
Set-Location 'D:\Portfolio\developer-portfolio'
& 'C:\xampp\php\php.exe' artisan serve --host=127.0.0.1 --port=8000
```

Open http://127.0.0.1:8000. Keep the terminal running; Ctrl+C stops the server. No Vite server is required when using the built assets.

## Exact scaffold and installation commands

The scaffold was created with scripts disabled to avoid Laravel’s default database migrations:

```powershell
Set-Location 'D:\Portfolio'
$env:Path = 'C:\xampp\php;' + $env:Path
$env:COMPOSER_HOME = 'D:\Portfolio\.tools\composer-home'
$env:COMPOSER_CACHE_DIR = 'D:\Portfolio\.tools\composer-cache'
& 'C:\xampp\php\php.exe' -d extension=zip 'D:\Portfolio\.tools\composer.phar' create-project laravel/laravel developer-portfolio '^12.0' --no-interaction --no-scripts --prefer-dist
Set-Location 'D:\Portfolio\developer-portfolio'
npm.cmd install alpinejs @fontsource/dm-sans @fontsource/cormorant-garamond --save --cache 'D:\Portfolio\.tools\npm-cache'
```

Application source was then added and the environment configured for file sessions, file caching, and synchronous queues. The final initialization/build commands are:

```powershell
& 'C:\xampp\php\php.exe' artisan package:discover
& 'C:\xampp\php\php.exe' artisan key:generate
npm.cmd run build
& 'C:\xampp\php\php.exe' artisan test
& 'C:\xampp\php\php.exe' artisan serve --host=127.0.0.1 --port=8000
```

For a fresh checkout of this finished project with PHP and Composer on PATH:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm.cmd ci
npm.cmd run build
npm.cmd test
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

Do not overwrite an existing `.env` or regenerate its key during routine restarts. `composer run setup` also performs installation, key creation, and the asset build without migrations. Development with hot reload: `composer run dev` (PHP and Composer must be on PATH), or run `npm.cmd run dev` in a second terminal alongside `php artisan serve`.

## Personalize everything in one place

Edit **`config/portfolio.php`**. It contains your name, initials, professional title, tagline, biography, objective, interests, education, skills, project details, timeline, links, and résumé path. Bracketed values are deliberately editable placeholders; dates, institutions, and credentials have not been invented.

| Item | How to replace it |
| --- | --- |
| Name and text | Change `name`, `initials`, `title`, `tagline`, and the bio fields. |
| Portrait | Put your photo in `public/images/portrait.jpg`, then set `portrait` to `images/portrait.jpg`. A square photo works best. |
| Project screenshots | Replace the SVG placeholders with local PNG/WebP/JPEG images. Set each project’s `image` for its book overview, and add one or two entries to `gallery` for the details modal. Each gallery entry has `src`, `alt`, and `caption`; image paths are relative to `public/`. Each photo gets its own modal page. Current previews are labeled illustrations, not actual screenshots. |
| Email | Set `email` to your real email address. The contact chapter then creates the `mailto:` link. |
| Social links | Set `github` and `linkedin` to complete HTTPS URLs. |
| Project links | Set each project’s `github` and `demo` to complete HTTPS URLs. Null or invalid values show “Not added yet” instead of a dead link. |
| Résumé | Add your real PDF at `public/files/resume.pdf`, or change `resume` to another public-relative PDF path. The document page then offers Open PDF and Download Résumé links. The PDF opens separately so it does not create a scrollable panel inside the book. |
| Education | Replace university, year, certifications, training, and achievements with your actual details. |
| Journey | Update dates and descriptions in `journey`, keeping entries chronological. |

After config edits, run `php artisan config:clear` if you previously cached configuration. Image/config changes do not require an asset rebuild; CSS/JS changes require `npm.cmd run build`. Public files are downloadable, so use only a résumé intended for sharing. Keep `.env` private.

## Navigation and accessibility

- The eight chapters now occupy **34 fixed faces on 17 physical leaves**, including the contents and covers. Longer chapters continue onto dedicated pages; the website and book panels do not scroll. Covers appear centered and closed, with two-page spreads on desktop.
- Under 900px: one face at a time, with a double-sided 3D turn. The book fits the viewport, and its floating controls stay visible. Compact layouts handle smaller screens and landscape reading.
- Previous/Next and left/right keys turn one desktop spread or one mobile page. Click the right/left page or use a folded corner for the same navigation. Buttons, links, form controls, and selected text do not turn pages.
- Contents and bookmarks open the first page of each chapter. The contents lists actual physical page numbers. The compact number strip shows nearby pages and both ends, with ellipses between distant pages. First/last controls are disabled at the boundaries.
- Each turn runs for 800ms with cubic-bezier easing, rotating around the spine with correctly oriented front and back faces, moving shadows, page edges, and stacking. Chapter jumps turn the intervening leaves as a coordinated group. Navigation is locked until the current turn finishes; extra clicks and keys are ignored rather than queued.
- Reduced motion bypasses both animation and its waiting time. Resize during a turn settles the pending destination and preserves its position when switching layouts. The contents dialog closes with its close button, Escape, or chapter selection.
- Navigation moves focus to the selected chapter heading and announces the visible page/spread. Keyboard navigation pauses while dialogs or form controls have focus; hidden faces are inert and unavailable to screen readers.
- Horizontal swipes of at least 65px turn a page; vertical and diagonal gestures do not change pages.
- Project details use the native accessible `<dialog>`, with a modal focus trap, Escape dismissal, and focus restored to the triggering button.
- The project dialog opens and closes smoothly and uses its own fixed pages: one per uncropped photo, then Overview and Features. Previous/Next and left/right keys navigate within it without turning the book behind it. It has no long scrolling panel.
- Theme follows the system until explicitly toggled. The visitor’s choice is stored under `portfolio-theme` in localStorage; blocked storage falls back safely.
- All fonts, images, styles, and scripts are local. The animation uses native CSS 3D transforms and Alpine.js without an additional animation library.
- JavaScript is required for the book interactions; a no-script message explains this.

## Adding more content without scrolling

Personal values remain in `config/portfolio.php`. Physical page order, chapter ownership, labels, and URL slugs are defined in `config/book.php`; the corresponding layouts live in `resources/views/book-pages/`. When adding substantially longer text or extra entries, split them across additional page layouts rather than increasing content inside an existing fixed face. Keep the total face count even, because every leaf needs a front and a back. Page totals, chapter targets, bookmarks, and navigation bounds follow the manifest automatically.

The current placeholder content was checked for overflow at 1280×720, 1440×1050, 390×844, 320×740, 320×568, and 844×480. Recheck these sizes after expanding the content.

## Source map

```text
config/portfolio.php                         Editable portfolio data
config/book.php                              Physical page order and chapter targets
routes/web.php                               One public page; no database queries
resources/views/portfolio.blade.php           Physical book, reader controls, and dialogs
resources/views/book-pages/                   Fixed, non-scrolling page layouts
resources/views/components/                  Face, contents, chapter, icon, project, link components
resources/js/app.js                          Alpine initialization and local font imports
resources/js/journal.js                      DOM animation, theme, focus, touch, dialogs
resources/js/book-navigation.js              Central turn state and spread/page mapping
resources/css/app.css                        Tailwind and original journal appearance
resources/css/book.css                       3D leaves, covers, shadows, mobile turns
resources/css/pagination.css                 Viewport sizing and fixed book/modal pages
public/images/                               Local SVG placeholders / your images
public/files/resume.pdf                      Add your PDF here (intentionally absent)
tests/Feature/PortfolioTest.php               Rendering, links, résumé state tests
tests/js/                                    Navigation transactions and gesture tests
```

Sessions and cache use `storage/framework/`; logs use `storage/logs/`. The project does not query a database. The unused Laravel database configuration is retained for framework compatibility; no migrations or database server are needed.

## Checks

```powershell
npm.cmd run build
npm.cmd test
php artisan test
php artisan view:cache
php artisan route:list
```

Browser checks should cover all eight chapters, first/last boundaries, theme persistence after reload, keyboard arrows, project dialog Escape/focus restoration, narrow-screen contents, and touch gestures. `npm.cmd test` checks swipe direction and scrolling discrimination without browser dependencies. See `VERIFICATION.md` for this installation’s actual results and limitations.
