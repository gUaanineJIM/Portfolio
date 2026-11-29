<x-book-section class="filled-page contact-page" title="Let’s write what’s next." eyebrow="CHAPTER EIGHT · CONTACT" description="Have a project, a question, or an opportunity? I’d love to connect.">
    <div class="contact-links">
        @if(filter_var($portfolio['email'], FILTER_VALIDATE_EMAIL))<a class="contact-row" href="mailto:{{ $portfolio['email'] }}"><x-icon name="mail"/><span><strong>Email</strong>{{ $portfolio['email'] }}</span></a>@else<div class="contact-row"><x-icon name="mail"/><span><strong>Email</strong>Not added yet</span></div>@endif
        @if($portfolio['phone'])<a class="contact-row" href="tel:{{ preg_replace('/[^+0-9]/', '', $portfolio['phone']) }}"><x-icon name="phone"/><span><strong>Phone</strong>{{ $portfolio['phone'] }}</span></a>@endif
        <div class="contact-row"><x-icon name="github"/><span><x-external-link :url="$portfolio['github']" label="GitHub profile"/></span></div>
        <div class="contact-row"><x-icon name="linkedin"/><span><x-external-link :url="$portfolio['linkedin']" label="LinkedIn profile"/></span></div>
    </div>
    <p class="contact-thanks">Thank you for turning the pages.</p>
    <button class="button primary" type="button" @click="go(0)"><x-icon name="book" size="18"/> Back to Cover</button>
</x-book-section>
