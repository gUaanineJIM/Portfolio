@props(['index', 'title', 'eyebrow', 'description' => null])
<section id="chapter-{{ $index }}" class="chapter" aria-labelledby="heading-{{ $index }}">
    <header class="chapter-header">
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h2 id="heading-{{ $index }}" tabindex="-1" data-chapter-heading>{{ $title }}</h2>
        @if($description)<p class="chapter-intro">{{ $description }}</p>@endif
    </header>
    {{ $slot }}
</section>
