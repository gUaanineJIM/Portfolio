<x-book-section class="filled-page career-page" title="My experience." eyebrow="CHAPTER FIVE · EXPERIENCE">
    <ol class="career-timeline">
        @foreach($portfolio['journey'] as $entry)
        <li><p class="timeline-date">{{ $entry['date'] }}</p><h3>{{ $entry['title'] }}</h3><p>{{ $entry['description'] }}</p></li>
        @endforeach
    </ol>
</x-book-section>
