@php
    $chapters = ['Cover', 'About', 'Skills', 'Projects', 'Experience', 'Education', 'Résumé', 'Contact'];
    $bookPages = config('book.pages');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $portfolio['name'] }} — Developer Journal</title>
    <meta name="description"
        content="{{ $portfolio['title'] }}. Explore my projects, skills, and journey in an interactive developer journal.">
    <meta name="theme-color" content="#eeede6">
    <meta property="og:title" content="{{ $portfolio['name'] }} — Developer Journal">
    <meta property="og:description" content="{{ $portfolio['tagline'] }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <script>try { const t = localStorage.getItem('portfolio-theme'); document.documentElement.dataset.theme = (t === 'dark' || t === 'light') ? t : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') } catch { document.documentElement.dataset.theme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light' }</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="journal" @keydown.window="handleKey($event)">
    <a class="skip-link" href="#reading-page">Skip to current chapter</a>
    <header class="site-header">
        <a href="#cover" class="brand" @click.prevent="go(0)"><span class="brand-icon"><x-icon name="book"
                    size="22" /></span><span>The Developer’s Journal<span class="brand-caption">A PERSONAL
                    PORTFOLIO</span></span></a>
        <div class="header-actions"><span class="header-note">A work in progress. Always learning.</span><button
                class="theme-toggle" type="button" @click="toggleTheme()"
                :aria-label="dark ? 'Switch to light theme' : 'Switch to dark theme'" :aria-pressed="dark"><span
                    x-show="!dark"><x-icon name="moon" /></span><span x-show="dark" x-cloak><x-icon
                        name="sun" /></span></button></div>
    </header>

    <main class="journal-stage">
        <div class="stage-caption"><div class="stage-meta"><span>THE STORY SO FAR</span><span>CODE · CREATE · KEEP LEARNING</span></div>            <nav class="chapter-rail" aria-label="Chapter bookmarks">@foreach($chapters as $i => $label)<button
                type="button" @click="go({{ $i }})" :disabled="busy" :class="{ active: chapter === {{ $i }} }"
                :aria-current="chapter === {{ $i }} ? 'page' : null"
            aria-label="{{ $label }} chapter"><span>{{ $label }}</span></button>@endforeach</nav></div>
        <div class="book-viewport" id="reading-page" x-ref="bookViewport" tabindex="-1"
            :class="{ 'is-closed': isClosed, 'is-turning': busy, 'mobile-book': isMobile }" :aria-busy="busy">
            <div class="book-shell" x-ref="bookShell"
                :class="{ 'closed-front': !isMobile && displayPage === 0, 'closed-back': !isMobile && displayPage === lastPage, 'book-ready': ready }">
                <div class="cover-board board-left" aria-hidden="true"></div>
                <div class="cover-board board-right" aria-hidden="true"></div>
                <div class="book-spine" aria-hidden="true"></div>
                @foreach(array_chunk($bookPages, 2, true) as $leafIndex => $faces)
                    <div class="book-leaf" data-leaf="{{ $leafIndex }}"
                        :class="{ 'leaf-moving': leafMoving({{ $leafIndex }}) }" :style="leafStyle({{ $leafIndex }})">
                        @foreach($faces as $pageIndex => $sheet)
                            <x-book-face :page="$pageIndex" :side="$pageIndex % 2 === 0 ? 'front' : 'back'" :kind="$sheet['kind'] ?? 'paper'">
                                @include('book-pages.' . $sheet['view'], ['part' => $sheet['part'] ?? null, 'projectIndex' => $sheet['project'] ?? null])
                            </x-book-face>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <div class="mobile-turn-layer" x-ref="mobileTurnLayer" aria-hidden="true" inert></div>
            <button class="page-corner corner-previous" type="button" aria-label="Turn previous page" @click="step(-1)"
                :disabled="busy || atStart" @mouseenter="peek = -1" @mouseleave="peek = 0"><x-icon name="chevron-left"
                    size="16" /></button>
            <button class="page-corner corner-next" type="button" aria-label="Turn next page" @click="step(1)"
                :disabled="busy || atEnd" @mouseenter="peek = 1" @mouseleave="peek = 0"><x-icon name="chevron-right"
                    size="16" /></button>

        </div>
        <div class="reader-dock"><div class="reader-progress" aria-hidden="true"><span :style="{ width: ((page + 1) / bookPages.length * 100) + '%' }"></span></div>
            <nav class="reader-controls" aria-label="Page navigation">
                <button class="nav-button" type="button" @click="step(-1)" :disabled="busy || atStart"
                    @mouseenter="peek = -1" @mouseleave="peek = 0"><x-icon name="chevron-left" size="18" />
                    Previous</button>
                <div class="reader-position"><button class="contents-trigger" type="button" x-ref="contentsTrigger"
                        @click="toggleContents()" :disabled="busy" :aria-expanded="contentsOpen"
                        aria-label="Show table of contents"><x-icon name="menu" size="18" /><span class="contents-trigger-label">Chapters</span></button><span
                        x-text="positionLabel">Cover</span><span class="position-divider">/</span><span
                        x-text="pageLabel">1 of {{ count($bookPages) }}</span></div>
                <button class="nav-button" type="button" @click="step(1)" :disabled="busy || atEnd"
                    @mouseenter="peek = 1" @mouseleave="peek = 0">Next <x-icon name="chevron-right"
                        size="18" /></button>
            </nav>
<div class="reader-shortcuts">            <nav class="page-jumps" aria-label="Page numbers"><template x-for="item in pageLinks"
                    :key="item.key"><span><template x-if="item.page !== null"><button type="button"
                                @click="goPage(item.page)" :disabled="busy"
                                :aria-label="'Page ' + (item.page+1) + ': ' + bookPages[item.page].label"
                                :aria-current="page === item.page ? 'page' : null"
                                :class="{ active: visiblePages.includes(item.page) }"
                                x-text="item.page+1"></button></template><template x-if="item.page === null"><span
                                class="page-ellipsis" aria-hidden="true">…</span></template></span></template></nav><button type="button" class="next-chapter" @click="nextChapter()" :disabled="busy || !hasNextChapter" aria-label="Skip to next chapter">Next chapter</button></div>
        </div>
        <p class="keyboard-hint"><span class="keycap">←</span><span class="keycap">→</span> to turn the page <span
                class="hint-separator">·</span> <span class="swipe-hint">Swipe to explore</span><span
                class="desktop-hint">Click a page or use the corners to turn.</span></p>
    </main>
    <footer class="site-footer"><span>Designed like a journal. Built for the web.</span><span>Made with Laravel & a
            little curiosity <x-icon name="leaf" size="15" /></span></footer>
    <div class="sr-only" role="status" aria-live="polite"
        x-text="busy ? 'Turning the page' : positionLabel + ', ' + pageLabel"></div>

    <dialog x-ref="contentsDialog" class="contents-dialog" aria-label="Table of contents" @close="contentsClosed()"
        @click="if ($event.target === $refs.contentsDialog) closeContents()"><x-table-of-contents
            :chapters="$chapters" /></dialog>
    <x-project-dialog :portfolio="$portfolio" />
    <x-page-reading-dialog />
    <script id="portfolio-data"
        type="application/json">{!! json_encode(['projects' => $portfolio['projects'], 'chapters' => $chapters, 'bookPages' => $bookPages], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <noscript>
        <div class="noscript-note">Enable JavaScript to turn the pages and explore all eight chapters. The cover is
            available above.</div>
    </noscript>
</body>

</html>
