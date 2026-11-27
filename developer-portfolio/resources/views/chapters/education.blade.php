<x-chapter :index="5" title="Room to keep growing." eyebrow="CHAPTER SIX · EDUCATION" description="A foundation in technology. A commitment to learning.">
                        <div class="degree-card"><x-icon name="book" size="32"/><p class="eyebrow">EDUCATION</p><h3>{{ $portfolio['education']['degree'] }}</h3><p>{{ $portfolio['education']['university'] }}</p><span class="badge">{{ $portfolio['education']['year'] }}</span></div>
                        @foreach(['certifications' => 'Certifications', 'training' => 'Training & workshops', 'achievements' => 'Academic achievements'] as $key => $label)<section class="education-row"><h3>{{ $label }}</h3>@foreach($portfolio['education'][$key] as $entry)<p class="editable-placeholder">{{ $entry }}</p>@endforeach</section>@endforeach
                        <p class="margin-note">The next milestone is still being written.</p>
                    </x-chapter>
