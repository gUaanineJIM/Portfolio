@switch($part)
@case('bio')
<x-book-section title="Behind the code." eyebrow="CHAPTER TWO · ABOUT" description="A curious mind. A practical approach."><div class="about-lead"><img src="{{ asset($portfolio['portrait']) }}" alt="Portrait placeholder" width="96" height="96"><p>{{ $portfolio['bio'] }}</p></div></x-book-section>
@break
@case('background')
<x-book-section title="Where I’m coming from." eyebrow="CHAPTER TWO · BACKGROUND"><div class="degree-card"><x-icon name="book" size="32"/><h3>{{ $portfolio['education']['degree'] }}</h3><p>{{ $portfolio['education']['university'] }}</p><span class="badge">{{ $portfolio['education']['year'] }}</span></div></x-book-section>
@break
@case('objective')
<x-book-section title="What I’m working toward." eyebrow="CHAPTER TWO · MY OBJECTIVE"><div class="editorial-block"><span class="section-icon"><x-icon name="code"/></span><p>{{ $portfolio['objective'] }}</p></div></x-book-section>
@break
@case('interests')
<x-book-section title="What keeps me curious." eyebrow="CHAPTER TWO · INTERESTS"><p>{{ $portfolio['interests'] }}</p><blockquote>“There’s always something new to learn,<br>and something useful to build.”<span>A NOTE TO MYSELF</span></blockquote></x-book-section>
@break
@endswitch
