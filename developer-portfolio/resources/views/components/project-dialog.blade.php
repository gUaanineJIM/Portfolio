@props(['portfolio'])
<dialog x-ref="projectDialog" class="project-dialog paged-project-dialog" :class="{ 'is-closing': projectClosing }" aria-labelledby="project-dialog-title"
    @cancel.prevent="closeProject()" @close="restoreProjectFocus()" @keydown.tab="trapProjectFocus($event)"
    @keydown.left.prevent.stop="moveProjectPage(-1)" @keydown.right.prevent.stop="moveProjectPage(1)"
    @animationend.self="if (projectClosing) finishProjectClose()" @click="if ($event.target === $refs.projectDialog) closeProject()">
    <div class="dialog-content">
        <header class="project-book-header"><button class="dialog-close icon-button" aria-label="Close project details" type="button" @click="closeProject()" autofocus><x-icon name="close"/></button><p class="eyebrow">PROJECT NOTES</p><h2 id="project-dialog-title" x-text="projects[selectedProject]?.name"></h2><p class="dialog-subtitle" x-text="projects[selectedProject]?.subtitle"></p></header>
        <div class="project-book-sheets">
            <template x-for="(sheet, sheetIndex) in projectModalPages" :key="sheetIndex">
                <section class="project-modal-sheet" x-show="projectModalPage === sheetIndex" :inert="projectModalPage !== sheetIndex" :aria-hidden="projectModalPage !== sheetIndex" :aria-label="sheet.label">
                    <template x-if="sheet.kind === 'photo'"><figure class="project-photo modal-photo-page"><img :src="'/' + sheet.photo.src.replace(/^\/+/, '')" :alt="sheet.photo.alt || projects[selectedProject]?.name + ' screenshot'"><figcaption x-show="sheet.photo.caption" x-text="sheet.photo.caption"></figcaption></figure></template>
                    <template x-if="sheet.kind === 'summary'"><div class="modal-text-page"><h3>About the project</h3><p x-text="projects[selectedProject]?.description"></p><h3>Built with</h3><div class="badges"><template x-for="tech in projects[selectedProject]?.stack || []" :key="tech"><span x-text="tech"></span></template></div></div></template>
                    <template x-if="sheet.kind === 'features'"><div class="modal-text-page"><h3>Key features</h3><ul class="feature-list"><template x-for="feature in projects[selectedProject]?.features || []" :key="feature"><li><x-icon name="check" size="16"/><span x-text="feature"></span></li></template></ul>@foreach($portfolio['projects'] as $i => $project)<div class="dialog-links" x-show="selectedProject === {{ $i }}"><x-external-link :url="$project['github']" label="GitHub repository" icon="github"/><x-external-link :url="$project['demo']" label="Live demo" icon="code"/></div>@endforeach</div></template>
                </section>
            </template>
        </div>
        <nav class="project-book-controls" aria-label="Project page navigation"><button class="nav-button" type="button" @click="moveProjectPage(-1)" :disabled="projectModalPage === 0">Previous</button><span role="status" aria-live="polite"><span x-text="currentProjectModalPage?.label"></span><span class="modal-page-number" x-text="(projectModalPage + 1) + ' / ' + projectModalPages.length"></span></span><button class="nav-button" type="button" @click="moveProjectPage(1)" :disabled="projectModalPage === projectModalPages.length - 1">Next</button></nav>
    </div>
</dialog>
