<x-book-section class="filled-page resume-page" title="My résumé." eyebrow="CHAPTER SEVEN · RÉSUMÉ">
    <p class="resume-summary">{{ $portfolio['summary'] }}</p>
    @if($resumeAvailable)
    <a class="resume-preview" href="{{ asset($portfolio['resume']) }}" type="application/pdf" target="_blank" rel="noopener noreferrer" aria-label="Open résumé PDF in a new tab"><img src="{{ asset($portfolio['resume_preview']) }}" alt="Preview of Janine Ishe Matamorosa’s résumé, including education, internship, and skills" width="990" height="1400"><span>Open résumé PDF <x-icon name="file" size="18"/></span></a>
    <a class="button primary" href="{{ asset($portfolio['resume']) }}" download><x-icon name="download" size="18"/> Download Résumé</a>
    @else
    <div class="resume-placeholder"><x-icon name="file" size="32"/><h3>Résumé not available yet</h3><p>The PDF hasn’t been added yet. Please visit the contact chapter.</p></div>
    @endif
</x-book-section>
