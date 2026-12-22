# Résumé-populated journal verification

Project: `D:\Portfolio\developer-portfolio`
Local address: http://127.0.0.1:8000

## Content and layout

The supplied three-page résumé was extracted and all three rendered pages were reviewed. The portfolio now includes the graduation portrait extracted from the PDF; Bicol University BS Information Technology, 2022–2026, Cum Laude; Quanby Solutions Inc. internship, February–May 2026; documented skills, certificates, and June 2022 TESDA/eTESDA training; email, phone, GitHub, and spoken languages. A city-level location is used. The original PDF is available unchanged at `public/files/resume.pdf`, with a first-page preview image.

The book was consolidated from 34 faces to 22 faces on 11 leaves. About, technical skills, professional tools, experience, and education combine related material. Each of ten projects has exactly one main book face. iKwenta is retained from the original brief; HRIS is enriched from the résumé; the other eight résumé projects are added. Large flexible image areas and top-aligned panels use the paper instead of centering short sections in empty space.

View Project opens one scrollable set of notes containing photos, role and dates, contribution, features, tech stack, and links. The header and close button remain visible above the scrolling body. An optional second photo appears in the same notes. The main book retains one fixed face per project. No database or external runtime API is required.

## Automated checks

- Production Vite build passed.
- JavaScript: 12 navigation and gesture tests passed.
- PHP: 7 tests, 41 assertions passed, including unique project faces, even leaf count, unique slugs, résumé data, missing/configured links, and résumé download states.
- The restricted agent environment uses the installed PHPUnit runner directly to avoid a PHP `is_readable()` bootstrap check affecting `php artisan test`. Command: `php vendor/phpunit/phpunit/phpunit --no-configuration --colors=never tests`, with `APP_ENV=testing`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, and `MAIL_MAILER=array`. No vendor files were changed.

## Browser verification

- Portrait centering fix: automatic fitting preserves horizontal CSS auto margins instead of converting them into fixed pixel margins, and the portrait has explicit grid centering. Checked six desktop/mobile/landscape sizes, including 1280×960 with a fitted, stacked cover. The portrait's center stayed within 0.06px of its grid area's center; no cover content was clipped. All book faces also fit in the tall desktop check.

- Automatic fitting update: tested the author's longer About bio/objective/interests without changing `config/portfolio.php`. All 22 faces fit at 1440×1050, 1280×720, 390×844, 320×740, 320×568, and 844×480 (within one pixel of layout rounding). About body text ranged from 11.115px on the smallest layout to 15.792px on the large desktop. Resizing back restored the original larger result instead of cumulatively shrinking it.
- At 320×568, Read larger showed the complete final Interests sentence at 16px, supported keyboard scrolling, kept the book on About, and restored focus after Escape.
- A disposable local test page changed the bio through a test textarea/button to 1,258 characters, including a long unbroken word. The mutation observer refitted the page at 320×568; the larger reading view retained all three repeated paragraphs and the full long word. Replacing it with a short biography restored scale 1 and 13px body text. The test fixture was removed afterward; personal config was not edited.

- Mobile animation fix: sampled forward and reverse turns at 390×844. The base page stayed untransformed at a constant frame position; the moving leaf used the left spine as its origin, with zero translation and no `.mobile-back` face. Forward kept the destination underneath the outgoing leaf; reverse unfolded the previous leaf over the current page. This replaces the old sliding 180-degree card flip.
- Checked turns at 320×568 and 844×480, plus a resize to desktop during a mobile turn. The correct destination settled, the temporary overlay was removed, and desktop used its native physical leaf animation. No console warnings/errors were recorded. Reduced-motion bypass remains in place; physical-device testing remains a limit.

- Scrollable notes update: verified native keyboard scrolling at desktop, 390×844, 320×568, and 844×480. The notes body scrolled to its details and links with no horizontal overflow, while the title and close button stayed visible. No modal pagination controls remain. The underlying book URL stayed unchanged after scrolling and arrow input. Escape returned focus to View Project, and reopening reset notes to the top. No console warnings/errors were recorded.

- Measured every one of the 22 book faces at 1440×1050, 1280×720, 390×844, 320×740, 320×568, and 844×480 against the final built assets. No face or document had horizontal or vertical overflow. Pages stay fixed without a scrolling reading panel.
- Before the scrolling update, checked all 40 project dialog sheets at 320×568. This older pagination behavior has now been replaced by one scrollable notes body; current checks are recorded below.
- Inspected the fuller two-project spread in both light and dark themes. Dark theme persisted after reload. A keyboard right arrow moved from the iKwenta/HRIS spread to the BU-Ugnayan/Floralingo spread. Last Next and Next chapter were disabled; Back to Cover worked.
- Download Résumé downloaded the actual PDF through the browser. SHA-256 hashes matched between the supplied PDF, the project copy, and the downloaded file. The download copy is `C:\Users\Janine Ishe\Downloads\resume.pdf`.
- BU-Ugnayan now uses 9 imported local JPG screenshots. The main project face loads the landing screenshot, and the View Project dialog loaded all 9 gallery images with non-zero natural dimensions.
- No browser console warnings/errors were recorded. The visible preview was refreshed with the real photo and temporary viewport overrides were reset.
- Blade templates compiled successfully. Shell HTTP checks were unavailable under the socket restrictions; local rendering and download were verified through the browser instead.

## Editing and limits

Personal content remains in `config/portfolio.php`. `config/book.php` generates one face per project and calculates chapter starts and a closing face automatically. Keep project names unique so their URL slugs remain unique. If substantially longer content is added, recheck viewport fit; these are authored fixed pages, not automatic text flow.

Project screenshots are still clearly labeled local placeholders. No project repository/demo URLs or LinkedIn address were supplied, so none were invented. Certificate dates not present in the résumé are not invented. Physical touchscreen behavior, Safari/Firefox, and OS-level reduced motion were not tested; gesture discrimination has automated coverage and reduced-motion support remains implemented. No hosting deployment was performed.
