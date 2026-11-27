# Fixed-page journal verification

Project: `D:\Portfolio\developer-portfolio`

Local address: http://127.0.0.1:8000

## Current behavior

The eight chapters span 34 fixed faces on 17 double-sided leaves. The document and book faces do not scroll. Longer chapters are divided into authored pages, preserving their configured content. Desktop shows physical spreads; mobile shows one face at a time. The floating controls provide Previous/Next, contents, and a compact page-number strip.

Project dialogs are also paginated: each configured photo has its own page, followed by Overview and Features. Their controls and arrow keys navigate the dialog independently of the book. The résumé PDF opens separately rather than inside a scrolling embed.

## Build and automated checks

- Laravel 12.74.0, PHP 8.2.12, Node.js 24.12.0, Vite 7.3.8.
- Production asset build passed.
- JavaScript: 12 tests passed. Checks cover every spread/mobile face in both directions, dynamic page totals, chapter ownership, same-spread selection, rapid input locking, stale callback rejection, bounds, compact number navigation, and swipe discrimination.
- Laravel: 6 tests passed. Rendering works without a database connection; missing/configured links and résumé document/download states are covered.
- All templates compile. File-based sessions/cache remain configured, with no migrations or database required.

## Browser checks

- Measured **all 34 page bodies** at 1280×720, 1440×1050, 390×844, 320×740, 320×568, and 844×480. No book page had content overflow; the document had no horizontal or vertical overflow at those sizes.
- The contents dialog fit the landscape viewport without overflow. All eight contents entries opened their correct physical chapter starts: pages 1, 3, 9, 13, 21, 26, 30, and 32.
- The first Previous and last Next controls were disabled. Back to Cover returned to page 1. Number controls, chapter bookmarks, and forward/reverse physical turns remained functional.
- Project dialog Photo, Overview, and Features pages were checked at desktop, portrait mobile, small portrait, and landscape sizes. No dialog scrolling was needed.
- A temporary second-photo fixture verified the sequence Photo 1 → Photo 2 → Overview → Features at 320×568 and 844×480, with no content overflow. The fixture was removed afterward; each project retains its original single placeholder.
- Modal arrow keys changed only the modal page; the underlying book position stayed unchanged. Modal first/last bounds, Escape dismissal, focus trapping, and return of focus to View Project were checked.
- Main book/body overflow is hidden as part of the fixed viewport layout; content was measured independently to ensure it fits rather than merely hiding text below an edge.
- Existing light/dark theme behavior and CSS 3D leaf rendering are preserved. No browser console errors or warnings were found during the pagination checks.
- Temporary responsive viewport overrides were reset after verification.

## Limits and future edits

- Physical touchscreen feel and an OS-level reduced-motion setting were not tested. Gesture discrimination is unit-tested; CSS and JavaScript reduced-motion paths remain implemented.
- Real personal images, links, institutions, credentials, and a résumé were not supplied. They remain clearly marked placeholders; the résumé links were exercised with a temporary file fixture.
- Significantly longer replacement content needs additional authored faces in `config/book.php` and `resources/views/book-pages/`. These are deliberate book layouts, not an automatic text-flow system. Recheck the documented viewport sizes after expanding content, and keep the face count even.
- No production deployment or Safari/Firefox-specific verification was performed.

The README contains exact setup/startup commands, customization guidance, and the updated page-layout source map.
