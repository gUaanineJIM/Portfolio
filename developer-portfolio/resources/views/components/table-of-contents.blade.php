@props(['chapters'])
<aside class="contents-page" aria-label="Table of contents">
                <div class="contents-top"><span class="eyebrow">A FEW WORDS. A LITTLE CODE.</span><button type="button" class="contents-close icon-button" x-show="contentsOpen" @click="closeContents()" aria-label="Close contents"><x-icon name="close"/></button></div>
                <div class="contents-title"><span class="small-serif">Every project begins with</span><h2 tabindex="-1" data-page-heading>a little<br><em>curiosity.</em></h2><span class="short-rule"></span><p>A collection of things I’ve built,<br>lessons I’ve learned, and what’s next.</p></div>
                <nav class="contents-nav"><p class="eyebrow">CONTENTS</p><ol>
                    @foreach($chapters as $i => $label)
                    @php($chapterPage = collect(config('book.pages'))->search(fn($entry) => $entry['chapter'] === $i))
                    <li><button type="button" @click="go({{ $i }})" :disabled="busy" :class="{ active: chapter === {{ $i }} }" :aria-current="chapter === {{ $i }} ? 'page' : null"><span class="toc-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $label }}</span><span class="toc-dots"></span><span class="toc-marker" aria-hidden="true">{{ str_pad($chapterPage + 1, 2, '0', STR_PAD_LEFT) }}</span></button></li>
                    @endforeach
                </ol></nav>
                <div class="contents-bottom"><x-icon name="leaf" size="29"/><p>Built with intention.<br><span>Made to keep growing.</span></p></div>
            </aside>
