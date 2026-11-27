@props(['project', 'index'])
<article class="project-card">
    <div class="project-image"><img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }} screenshot placeholder — illustrative preview, not a real screenshot" width="640" height="300" loading="lazy"><span>Screenshot placeholder</span></div>
    <div class="project-body">
        <p class="eyebrow">{{ $project['category'] }}</p>
        <h3>{{ $project['name'] }}</h3><p class="project-subtitle">{{ $project['subtitle'] }}</p>
        <p>{{ $project['description'] }}</p>
        <div class="badges">@foreach($project['stack'] as $tech)<span>{{ $tech }}</span>@endforeach</div>
        <p class="project-features">{{ implode(' · ', array_slice($project['features'], 0, 3)) }}</p>
        <div class="project-actions"><button type="button" class="text-button" @click="openProject({{ $index }}, $event.currentTarget)">View Project <x-icon name="book" size="16"/></button><x-external-link :url="$project['github']" label="GitHub" icon="github" compact/></div>
    </div>
</article>
