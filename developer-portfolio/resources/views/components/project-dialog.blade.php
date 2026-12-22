@props(['portfolio'])
<dialog x-ref="projectDialog" class="project-dialog scrollable-project-dialog" :class="{ 'is-closing': projectClosing }" aria-labelledby="project-dialog-title"
    @cancel.prevent="closeProject()" @close="restoreProjectFocus()" @keydown.tab="trapDialogFocus($event)"
    @animationend.self="if (projectClosing) finishProjectClose()" @click="if ($event.target === $refs.projectDialog) closeProject()">
    <div class="dialog-content">
        <header class="project-notes-header">
            <button class="dialog-close icon-button" aria-label="Close project details" type="button" @click="closeProject()" autofocus><x-icon name="close"/></button>
            <p class="eyebrow">PROJECT NOTES</p>
            <h2 id="project-dialog-title" x-text="projects[selectedProject]?.name"></h2>
            <p class="dialog-subtitle" x-text="projects[selectedProject]?.subtitle"></p>
        </header>
        <div class="project-notes-body" x-ref="projectNotes" tabindex="0" role="region" aria-label="Project notes details">
            <p class="modal-project-credit"><span x-text="projects[selectedProject]?.role"></span><span x-show="projects[selectedProject]?.period" x-text="projects[selectedProject]?.period"></span></p>
            <div class="project-gallery" :class="{ 'has-two': projectPhotos.length > 1 }">
                <template x-for="(photo, index) in projectPhotos" :key="index">
                    <figure class="project-photo"><a class="project-photo-button" :href="'/' + photo.src.replace(/^\/+/, '')" target="_blank" rel="noopener noreferrer" :aria-label="'Open full-size image: ' + (photo.alt || projects[selectedProject]?.name + ' screenshot')"><img :src="'/' + photo.src.replace(/^\/+/, '')" :alt="photo.alt || projects[selectedProject]?.name + ' screenshot'"><span class="project-photo-hint">Open full size</span></a><figcaption x-show="photo.caption" x-text="photo.caption"></figcaption></figure>
                </template>
            </div>
            <div class="project-detail-grid">
                <section><h3>About the project</h3><p x-text="projects[selectedProject]?.description"></p><h3>Built with</h3><div class="badges"><template x-for="tech in projects[selectedProject]?.stack || []" :key="tech"><span x-text="tech"></span></template></div></section>
                <section><h3>Key features</h3><ul class="feature-list"><template x-for="feature in projects[selectedProject]?.features || []" :key="feature"><li><x-icon name="check" size="16"/><span x-text="feature"></span></li></template></ul></section>
            </div>
            @foreach($portfolio['projects'] as $i => $project)
            <div class="dialog-links" x-show="selectedProject === {{ $i }}"><x-external-link :url="$project['github']" label="GitHub repository" icon="github"/><x-external-link :url="$project['demo']" label="Live demo" icon="code"/></div>
            @endforeach
        </div>
    </div>
</dialog>
