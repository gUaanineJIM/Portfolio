<section class="chapter cover paged-cover art-cover" aria-label="Book cover" data-no-flip>
    <div class="cover-edition"><x-icon name="leaf" size="15"/><span>A JOURNAL OF CODE & CURIOSITY</span><span class="edition-line"></span></div>
    <div class="cover-hero">
        <button type="button" class="portrait-art" @click="portraitFlipped = !portraitFlipped" :aria-pressed="portraitFlipped" :aria-label="portraitFlipped ? 'Show portrait' : 'Flip portrait to read a note'" :class="{ 'is-flipped': portraitFlipped }">
            <span class="portrait-orbit orbit-coral" aria-hidden="true"></span><span class="portrait-orbit orbit-gold" aria-hidden="true"></span><span class="portrait-doodle" aria-hidden="true">✦</span>
            <span class="portrait-card">
                <span class="portrait-front" :aria-hidden="portraitFlipped"><img src="{{ asset($portfolio['portrait']) }}" alt="Portrait placeholder — replace with your photo" width="420" height="480"><span class="portrait-code-stamp" aria-hidden="true"><x-icon name="code" size="22"/></span></span>
                <span class="portrait-back" :aria-hidden="!portraitFlipped"><x-icon name="leaf" size="25"/><strong>{{ $portfolio['tagline'] }}</strong><small>Always learning. Always building.</small></span>
            </span>
            <span class="portrait-tap-hint">tap to turn me</span>
        </button>
        <div class="cover-identity"><p class="cover-introduction">Hello, I’m</p><h1 tabindex="-1" data-page-heading>{{ $portfolio['name'] }}</h1><p class="professional-title">{{ $portfolio['title'] }}</p></div>
    </div>
    <h2 class="tagline">{{ $portfolio['tagline'] }}</h2>
    <div class="cover-actions"><button type="button" class="button primary" @click="go(1)" :disabled="busy"><x-icon name="book" size="18"/> Open My Portfolio</button><button type="button" class="cover-project-link" @click="go(3)" :disabled="busy">Browse projects</button></div>
</section>
