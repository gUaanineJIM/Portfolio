@php($entry = $portfolio['journey'][$part])
<x-book-section title="A journey in progress." eyebrow="CHAPTER FIVE · EXPERIENCE" description="Every step has something to teach.">
    <ol class="timeline"><li><span class="timeline-node"></span><p class="timeline-date">{{ $entry['date'] }}</p><h3>{{ $entry['title'] }}</h3><p>{{ $entry['description'] }}</p></li></ol>
</x-book-section>
