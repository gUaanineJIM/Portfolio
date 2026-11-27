<x-book-section title="The story at a glance." eyebrow="CHAPTER SEVEN · RÉSUMÉ">
@if($part === 'summary')
    <p>{{ $portfolio['summary'] }}</p>
@elseif($resumeAvailable)
    <div class="resume-placeholder"><span class="resume-file"><x-icon name="file" size="42"/></span><h3>My résumé</h3><a href="{{ asset($portfolio['resume']) }}" type="application/pdf" target="_blank" rel="noopener noreferrer" class="external-link">Open résumé PDF <span class="sr-only">(opens in a new tab)</span></a></div>
    <a class="button primary book-resume-download" href="{{ asset($portfolio['resume']) }}" download><x-icon name="download" size="18"/> Download Résumé</a>
@else
    <div class="resume-placeholder"><span class="resume-file"><x-icon name="file" size="42"/></span><h3>A closer look, coming soon.</h3><p>My résumé PDF hasn’t been added yet.<br>Please check back, or visit the contact chapter.</p><span class="badge">Résumé not available yet</span></div>
@endif
</x-book-section>
