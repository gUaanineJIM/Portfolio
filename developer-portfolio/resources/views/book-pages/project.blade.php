@php($project = $portfolio['projects'][$projectIndex])
<x-book-section class="project-page-{{ $part }}" :title="$project['name']" :eyebrow="'CHAPTER FOUR · PROJECTS · '.strtoupper($part)" :description="$project['subtitle']">
    @if($part === 'overview')
        <div class="project-image book-project-image"><img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }} illustrative screenshot placeholder" width="640" height="300"><span>Screenshot placeholder</span></div>
        <div class="badges book-project-stack">@foreach($project['stack'] as $tech)<span>{{ $tech }}</span>@endforeach</div>
        <button type="button" class="button primary" data-project-index="{{ $projectIndex }}" @click="openProject({{ $projectIndex }}, $event.currentTarget)">View Project <x-icon name="book" size="17"/></button>
    @elseif($part === 'purpose')
        <h3 class="page-subheading">From idea to application.</h3><p>{{ $project['description'] }}</p>
    @elseif($part === 'features')
        <h3 class="page-subheading">Key features</h3><ul class="book-feature-list">@foreach($project['features'] as $feature)<li><x-icon name="check" size="17"/><span>{{ $feature }}</span></li>@endforeach</ul>
    @else
        <h3 class="page-subheading">Explore this project</h3><div class="dialog-links"><x-external-link :url="$project['github']" label="GitHub repository" icon="github"/><x-external-link :url="$project['demo']" label="Live demo" icon="code"/></div><button type="button" class="button primary project-resource-button" data-project-index="{{ $projectIndex }}" @click="openProject({{ $projectIndex }}, $event.currentTarget)">View Project <x-icon name="book" size="17"/></button>
    @endif
</x-book-section>
