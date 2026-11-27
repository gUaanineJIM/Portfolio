<x-book-section title="Room to keep growing." eyebrow="CHAPTER SIX · EDUCATION">
@if($part === 'degree')
    <div class="degree-card"><x-icon name="book" size="32"/><p class="eyebrow">EDUCATION</p><h3>{{ $portfolio['education']['degree'] }}</h3><p>{{ $portfolio['education']['university'] }}</p><span class="badge">{{ $portfolio['education']['year'] }}</span></div>
@else
    @php($label = ['certifications' => 'Certifications', 'training' => 'Training & workshops', 'achievements' => 'Academic achievements'][$part])
    <section class="education-row"><h3>{{ $label }}</h3>@foreach($portfolio['education'][$part] as $entry)<p class="editable-placeholder">{{ $entry }}</p>@endforeach</section>
    <p class="margin-note">The next milestone is still being written.</p>
@endif
</x-book-section>
