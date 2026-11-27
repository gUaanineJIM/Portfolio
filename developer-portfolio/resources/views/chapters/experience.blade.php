<x-chapter :index="4" title="A journey in progress." eyebrow="CHAPTER FIVE · EXPERIENCE" description="Every step has something to teach.">
                        <ol class="timeline">@foreach($portfolio['journey'] as $step)<li><span class="timeline-node"></span><p class="timeline-date">{{ $step['date'] }}</p><h3>{{ $step['title'] }}</h3><p>{{ $step['description'] }}</p></li>@endforeach</ol>
                    </x-chapter>
