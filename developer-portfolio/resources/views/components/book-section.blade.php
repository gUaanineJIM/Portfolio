@props(['title', 'eyebrow', 'description' => null])
<section {{ $attributes->class(['chapter', 'book-section']) }} aria-label="{{ $title }}">
    <header class="chapter-header"><p class="eyebrow">{{ $eyebrow }}</p><h2 tabindex="-1" data-page-heading>{{ $title }}</h2>@if($description)<p class="chapter-intro">{{ $description }}</p>@endif</header>
    {{ $slot }}
</section>
