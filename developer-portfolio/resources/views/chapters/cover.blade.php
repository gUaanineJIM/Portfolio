<section id="chapter-0" class="chapter cover" aria-labelledby="heading-0">
                        <div class="cover-kicker"><span></span> HELLO, WORLD. <span></span></div>
                        <div class="portrait-wrap"><img src="{{ asset($portfolio['portrait']) }}" alt="Portrait placeholder — replace with your photo" width="144" height="144"><span class="portrait-stamp"><x-icon name="code" size="20"/></span></div>
                        <p class="cover-introduction">A developer’s story, by</p><h1 id="heading-0" tabindex="-1" data-chapter-heading>{{ $portfolio['name'] }}</h1>
                        <p class="professional-title">{{ $portfolio['title'] }}</p>
                        <div class="cover-divider"><span></span><x-icon name="leaf" size="20"/><span></span></div>
                        <h2 class="tagline">{{ $portfolio['tagline'] }}</h2><p class="cover-copy">{{ $portfolio['intro'] }}</p>
                        <button type="button" class="button primary" @click="go(1)" :disabled="busy"><x-icon name="book" size="19"/> Open My Portfolio</button>
                        <div class="cover-socials"><x-external-link :url="$portfolio['github']" label="GitHub" icon="github" compact/><x-external-link :url="$portfolio['linkedin']" label="LinkedIn" icon="linkedin" compact/></div>
                        <p class="cover-footnote">A small journal of code, craft, and curiosity.</p>
                    </section>
