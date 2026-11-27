<x-chapter :index="2" title="Tools of the trade." eyebrow="CHAPTER THREE · SKILLS" description="The languages, frameworks, and practices I bring to a project.">
                        <div class="skill-groups">@foreach($portfolio['skills'] as $group => $skills)<section class="skill-group"><h3>{{ $group }}</h3><div class="badges">@foreach($skills as $skill)<span>{{ $skill }}</span>@endforeach</div></section>@endforeach</div>
                        <p class="margin-note"><x-icon name="leaf" size="18"/> Always adding another tool to the toolkit.</p>
                    </x-chapter>
