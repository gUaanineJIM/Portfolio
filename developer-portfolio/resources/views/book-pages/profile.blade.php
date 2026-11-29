<x-book-section class="filled-page profile-page" title="Behind the code." eyebrow="CHAPTER TWO · ABOUT">
    <div class="profile-intro"><img src="{{ asset($portfolio['portrait']) }}" alt="{{ $portfolio['portrait_alt'] }}" width="120" height="140"><p>{{ $portfolio['bio'] }}</p></div>
    <section class="journal-panel"><h3>Career objective</h3><p>{{ $portfolio['objective'] }}</p></section>
    <section class="journal-panel"><h3>Interests</h3><p>{{ $portfolio['interests'] }}</p></section>
    <div class="page-colophon"><span>{{ $portfolio['location'] }}</span><span>{{ implode(' · ', $portfolio['spoken_languages']) }}</span></div>
</x-book-section>
