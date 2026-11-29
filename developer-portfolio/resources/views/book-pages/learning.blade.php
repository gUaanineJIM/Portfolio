<x-book-section class="filled-page learning-page" :title="$part === 'education' ? 'Education & honors.' : ($part === 'certifications' ? 'Certifications.' : 'Practical foundations.')" eyebrow="CHAPTER SIX · EDUCATION">
    @if($part === 'education')
    <section class="journal-panel main-degree"><p class="eyebrow">{{ $portfolio['education']['year'] }}</p><h3>{{ $portfolio['education']['degree'] }}</h3><p>{{ $portfolio['education']['university'] }}</p><div class="badges">@foreach($portfolio['education']['achievements'] as $honor)<span>{{ $honor }}</span>@endforeach</div></section>
    <div class="school-history">@foreach($portfolio['education']['history'] as $school)<section><div><h3>{{ $school['level'] }}</h3><span>{{ $school['years'] }}</span></div><p>{{ $school['school'] }}</p></section>@endforeach</div>
    @else
    @if($part === 'training')<p class="training-provider">{{ $portfolio['education']['training_provider'] }}</p>@endif
    <ul class="credential-list">@foreach($portfolio['education'][$part] as $entry)<li><x-icon name="check" size="18"/><span>{{ $entry }}</span></li>@endforeach</ul>
    @endif
</x-book-section>
