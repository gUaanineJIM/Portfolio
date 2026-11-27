<x-chapter :index="6" title="The story at a glance." eyebrow="CHAPTER SEVEN · RÉSUMÉ" description="A little more about what I can bring to your team.">
                        <p>{{ $portfolio['summary'] }}</p>
                        @if($resumeAvailable)
                            <div class="resume-preview"><object data="{{ asset($portfolio['resume']) }}" type="application/pdf" width="100%" height="420" aria-label="Résumé PDF preview"><p>Your browser cannot preview this PDF. Use the download link below.</p></object></div>
                            <a class="button primary" href="{{ asset($portfolio['resume']) }}" download><x-icon name="download" size="18"/> Download Résumé</a>
                        @else
                            <div class="resume-placeholder"><span class="resume-file"><x-icon name="file" size="42"/></span><h3>A closer look, coming soon.</h3><p>My résumé PDF hasn’t been added yet.<br>Please check back, or visit the contact chapter.</p><span class="badge">Résumé not available yet</span></div>
                        @endif
                    </x-chapter>
