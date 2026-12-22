@php($project = $portfolio['projects'][$projectIndex])
<x-book-section class="filled-page project-full-page" :title="$project['name']" :eyebrow="'CHAPTER FOUR · '.$project['category']" :description="$project['subtitle']">
    <figure class="project-image project-hero-image"><img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }} project screenshot" width="900" height="650"><figcaption>{{ str_ends_with($project['image'], 'project-placeholder.svg') ? 'Screenshot not added yet' : 'Project screenshot' }}</figcaption></figure>
    <div class="project-page-meta"><span>{{ $project['role'] }}</span>@if($project['period'])<span>{{ $project['period'] }}</span>@endif</div>
    <div class="badges">@foreach($project['stack'] as $tech)<span>{{ $tech }}</span>@endforeach</div>
    <button type="button" class="button primary" data-project-index="{{ $projectIndex }}" :disabled="busy" @click="openProject({{ $projectIndex }}, $event.currentTarget)">View Project <x-icon name="book" size="17"/></button>
</x-book-section>
