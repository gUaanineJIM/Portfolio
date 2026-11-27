<x-chapter :index="7" title="Let’s write what’s next." eyebrow="CHAPTER EIGHT · CONTACT" description="Have a project in mind, a question, or an opportunity? I’d love to connect.">
                        <div class="contact-links">
                        @if(filter_var($portfolio['email'], FILTER_VALIDATE_EMAIL))<a class="contact-row" href="mailto:{{ $portfolio['email'] }}"><x-icon name="mail"/><span><strong>Email</strong>{{ $portfolio['email'] }}</span></a>@else<div class="contact-row"><x-icon name="mail"/><span><strong>Email</strong><span class="editable-placeholder">[Your email address] · Not added yet</span></span></div>@endif
                        <div class="contact-row"><x-icon name="github"/><span><strong>GitHub</strong><x-external-link :url="$portfolio['github']" label="GitHub profile"/></span></div>
                        <div class="contact-row"><x-icon name="linkedin"/><span><strong>LinkedIn</strong><x-external-link :url="$portfolio['linkedin']" label="LinkedIn profile"/></span></div>
                        </div>
                        <div class="thank-you"><x-icon name="leaf" size="32"/><h3>Thank you for turning the pages.</h3><p>Every connection is the start of a new chapter.</p></div>
                        <button class="button primary" type="button" @click="go(0)"><x-icon name="book" size="18"/> Back to Cover</button>
                    </x-chapter>
