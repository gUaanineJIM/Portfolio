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

Edit **`config/portfolio.php`**. It contains your name, initials, professional title, tagline, biography, objective, interests, education, skills, project details, timeline, links, and résumé path. Content has been populated from the supplied résumé, including the graduation photo and GitHub link embedded in the PDF. Unprovided links remain null; certificate dates that were not supplied are omitted.

| Item | How to replace it |
| --- | --- |
| Name and text | Change `name`, `initials`, `title`, `tagline`, and the bio fields. |
| Portrait | The résumé photo is already saved at `public/images/portrait.jpg`. Replace this file or update `portrait` and `portrait_alt`. A centered square or portrait crop works best in the large artistic frame. Visitors can tap the portrait to flip it and read your tagline. |
| Project screenshots | Replace the SVG placeholders with local PNG/WebP/JPEG images. Set each project’s `image` for its book overview, and add one or two entries to `gallery` for the details modal. Each gallery entry has `src`, `alt`, and `caption`; image paths are relative to `public/`. Both photos appear together in the same scrollable notes. Current previews are labeled illustrations, not actual screenshots. |
| BU-Ugnayan screenshots | Nine screenshots from `Downloads/Projects/bu-ugnayan` are already imported under `public/images/bu-ugnayan/` and wired to the BU-Ugnayan `image` and `gallery` entries. |
| Email | Set `email` to your real email address. The contact chapter then creates the `mailto:` link. |
| Social links | Set `github` and `linkedin` to complete HTTPS URLs. |
| Project links | Set each project’s `github` and `demo` to complete HTTPS URLs. Null or invalid values show “Not added yet” instead of a dead link. |
| Résumé | Your supplied PDF is already saved at `public/files/resume.pdf`. Replace it or change `resume`; update `resume_preview` with a first-page preview image when the PDF changes. The document page then offers Open PDF and Download Résumé links. The PDF opens separately so it does not create a scrollable panel inside the book. |
| Education | Replace university, year, certifications, training, and achievements with your actual details. |
| Journey | Update dates and descriptions in `journey`, keeping entries chronological. |

After config edits, run `php artisan config:clear` if you previously cached configuration. Image/config changes do not require an asset rebuild; CSS/JS changes require `npm.cmd run build`. Public files are downloadable, so use only a résumé intended for sharing. Keep `.env` private.

## Navigation and accessibility

- The eight chapters now occupy **22 fixed faces on 11 physical leaves**, including the contents and covers. Related sections are consolidated; each of ten projects has exactly one book page, and its full notes open only in View Project. The website and book panels do not scroll. Covers appear centered and closed, with two-page spreads on desktop.
- Under 900px: one face at a time in a stationary book frame. A forward turn folds the outgoing leaf toward the left spine, revealing the next page flat underneath. A backward turn unfolds the previous page over the current one. The leaf has curl shading and a moving shadow; the destination is never painted on a rotating card back. Compact layouts handle smaller screens and landscape reading.
- Previous/Next and left/right keys turn one desktop spread or one mobile page. Click the right/left page or use a folded corner for the same navigation. Buttons, links, form controls, and selected text do not turn pages.
- Desktop chapter tabs and the floating Chapters button open each chapter directly. Next chapter skips to the next chapter start; Browse projects on the cover opens the project chapter. The contents lists actual physical page numbers. The compact number strip shows nearby pages and both ends, with ellipses between distant pages. First/last controls are disabled at the boundaries. A subtle progress line shows your place in the journal.
- The cover portrait is a keyboard-accessible flip card: click, Enter, or Space reveals a short note. Teal, coral, gold, and lavender accents carry into the chapter pages, with matching dark-theme colors. Pages begin at the top and use flexible image areas and grouped panels to fill the available paper; compact screens use tighter layouts.
- Each turn runs for 800ms with cubic-bezier easing. Desktop spreads use front/back leaf faces; mobile uses a stationary base page and one turning leaf, without a horizontal slide or 180-degree card spin. Chapter jumps use the same directional turn. Navigation is locked until the current turn finishes; extra clicks and keys are ignored rather than queued.
- Reduced motion bypasses both animation and its waiting time. Resize during a turn settles the pending destination and preserves its position when switching layouts. The contents dialog closes with its close button, Escape, or chapter selection.
- Navigation moves focus to the selected chapter heading and announces the visible page/spread. Keyboard navigation pauses while dialogs or form controls have focus; hidden faces are inert and unavailable to screen readers.
- Horizontal swipes of at least 65px turn a page; vertical and diagonal gestures do not change pages.
- Project details use the native accessible `<dialog>`, with a modal focus trap, Escape dismissal, and focus restored to the triggering button.
- Project notes open smoothly as one scrollable modal containing all photos, the overview, features, tech stack, and links. The title and close button stay visible. There are no modal Previous/Next controls; scrolling inside the notes leaves the book on its current page. The notes region supports keyboard scrolling and resets to the top when reopened.
- Each project photo is clickable and opens the original full-size image in a separate browser tab; the project-notes modal remains dedicated to project details.
- Theme follows the system until explicitly toggled. The visitor’s choice is stored under `portfolio-theme` in localStorage; blocked storage falls back safely.
- All fonts, images, styles, and scripts are local. The animation uses native CSS 3D transforms and Alpine.js without an additional animation library.
- JavaScript is required for the book interactions; a no-script message explains this.

## Adding more content without scrolling

Book pages automatically measure their rendered content and choose the largest fitting text size. Spacing and supporting visuals tighten as needed. Fitting runs after local fonts/images load, text updates, and window resizing, and resets to the responsive design before each measurement so sizes do not progressively shrink. Your wording is never truncated or replaced. The page-turn snapshots inherit the fitted layout.

If a very dense page requires body text below 12px, its footer offers **Read larger**: the complete page text opens in a scrollable 16px reading view, with keyboard scrolling, Escape dismissal, and focus returned to the trigger. The main book remains fixed-page. For best presentation, split very large amounts of content into additional authored faces rather than relying on tiny text.

Personal values remain in `config/portfolio.php`. Physical page order and chapter ownership are defined in `config/book.php`; the corresponding layouts live in `resources/views/book-pages/`. Project faces are generated directly from `portfolio.projects`, one per project. Add a project in the content config to add its page automatically. The manifest preserves an even face count by adding a closing note when needed. When adding substantially longer text or extra entries, split them across additional page layouts rather than increasing content inside an existing fixed face. Keep the total face count even, because every leaf needs a front and a back. Page totals, chapter targets, bookmarks, and navigation bounds follow the manifest automatically.

The current résumé content was checked for overflow at 1280×720, 1440×1050, 390×844, 320×740, 320×568, and 844×480. Recheck these sizes after expanding the content.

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
resources/js/page-fit.js                     Automatic page fitting, resize/font/text observation
resources/js/book-navigation.js              Central turn state and spread/page mapping
resources/css/app.css                        Tailwind and original journal appearance
resources/css/book.css                       3D leaves, covers, shadows, mobile turns
resources/css/pagination.css                 Viewport sizing and fixed book faces
resources/css/expressive.css                 Artistic cover, chapter colors, spacing, navigation
resources/css/compact-journal.css            Consolidated content panels and flexible project faces
resources/css/page-fit.css                   Long-word wrapping and optional larger reading view
public/images/                               Résumé portrait, PDF preview, project placeholders
public/files/resume.pdf                      Supplied résumé PDF (downloadable)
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
