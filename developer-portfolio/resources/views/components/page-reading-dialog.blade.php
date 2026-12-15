<dialog x-ref="pageReadingDialog" class="project-dialog page-reading-dialog" aria-labelledby="page-reading-title"
    @cancel.prevent="closePageReading()" @close="restorePageReadingFocus()"
    @keydown.tab="trapDialogFocus($event, $refs.pageReadingDialog)"
    @click="if ($event.target === $refs.pageReadingDialog) closePageReading()">
    <div class="dialog-content">
        <header class="project-notes-header"><button class="dialog-close icon-button" type="button" aria-label="Close larger reading view" @click="closePageReading()" autofocus><x-icon name="close"/></button><p class="eyebrow">LARGER READING VIEW</p><h2 id="page-reading-title" x-text="pageReadingTitle"></h2></header>
        <div class="project-notes-body" x-ref="pageReadingBody" tabindex="0" role="region" aria-label="Full page text"><p class="page-reading-text" x-text="pageReadingText"></p></div>
    </div>
</dialog>
