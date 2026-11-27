<x-chapter :index="1" title="Behind the code." eyebrow="CHAPTER TWO · ABOUT" description="A curious mind. A practical approach.">
                        <div class="about-lead"><img src="{{ asset($portfolio['portrait']) }}" alt="Portrait placeholder" width="96" height="96"><p>{{ $portfolio['bio'] }}</p></div>
                        <div class="editorial-block"><span class="section-icon"><x-icon name="book"/></span><div><h3>Where I’m coming from</h3><p>{{ $portfolio['education']['degree'] }}<br>{{ $portfolio['education']['university'] }} · {{ $portfolio['education']['year'] }}</p></div></div>
                        <div class="editorial-block"><span class="section-icon"><x-icon name="code"/></span><div><h3>What I’m working toward</h3><p>{{ $portfolio['objective'] }}</p></div></div>
                        <div class="editorial-block"><span class="section-icon"><x-icon name="database"/></span><div><h3>What keeps me curious</h3><p>{{ $portfolio['interests'] }}</p></div></div>
                        <blockquote>“There’s always something new to learn,<br>and something useful to build.”<span>A NOTE TO MYSELF</span></blockquote>
                    </x-chapter>
