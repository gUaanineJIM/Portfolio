@php($groups = $part === 'development' ? ['Languages', 'Frameworks & web', 'Databases'] : ['Tools', 'In practice'])
<x-book-section class="filled-page toolkit-page" :title="$part === 'development' ? 'Tools of the trade.' : 'Tools & practice.'" eyebrow="CHAPTER THREE · SKILLS">
    <div class="toolkit-groups">
        @foreach($groups as $group)
        <section class="journal-panel toolkit-group"><h3>{{ $group }}</h3><div class="badges">@foreach($portfolio['skills'][$group] as $skill)<span>{{ $skill }}</span>@endforeach</div><p class="compact-skill-list">{{ implode(' · ', $portfolio['skills'][$group]) }}</p></section>
        @endforeach
    </div>
</x-book-section>
