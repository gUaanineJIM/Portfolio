@php($group = array_keys($portfolio['skills'])[$part])
<x-book-section :title="$part === 0 ? 'Tools of the trade.' : $group" eyebrow="CHAPTER THREE · SKILLS" :description="$part === 0 ? $group : null">
    <div class="badges">@foreach($portfolio['skills'][$group] as $skill)<span>{{ $skill }}</span>@endforeach</div>
    @if($part === 3)<p class="margin-note"><x-icon name="leaf" size="18"/> Always adding another tool to the toolkit.</p>@endif
</x-book-section>
