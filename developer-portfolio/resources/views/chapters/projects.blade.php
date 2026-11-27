<x-chapter :index="3" title="From idea to application." eyebrow="CHAPTER FOUR · PROJECTS" description="Practical systems, built around everyday problems.">
                        <div class="project-list">@foreach($portfolio['projects'] as $i => $project)<x-project-card :project="$project" :index="$i"/>@endforeach</div>
                    </x-chapter>
