import Alpine from 'alpinejs';
import { BookNavigation, chapterForPage, spreadForPage, pagesInView, pageNumberLinks } from './book-navigation';
import { swipeDirection } from './gestures';
import { BookPageFitter } from './page-fit';

const INTERACTIVE = 'button,a,input,textarea,select,label,summary,object,dialog,.link-placeholder,[contenteditable="true"],[role="button"],[data-no-flip]';
const DURATION = 800;
const pageFitters = new WeakMap();

export function journal() { return {
    navigation: null, dark: document.documentElement.dataset.theme === 'dark',
    contentsOpen: false, isMobile: window.innerWidth < 900, ready: false,
    renderSpread: 0, halfway: false, motionStarted: false, peek: 0, portraitFlipped: false,
    startTouch: null, suppressClickUntil: 0, turnTimer: null, halfTimer: null, frame: null,
    selectedProject: null, projectTrigger: null, projectClosing: false, projectCloseTimer: null, chapters: [], projects: [], bookPages: [],
    pageReadingTitle: '', pageReadingText: '', pageReadingTrigger: null,
    get projectPhotos() {
        const project = this.projects[this.selectedProject];
        if (!project) return [];
        return (project.gallery?.length ? project.gallery : [{src:project.image,alt:`${project.name} screenshot`,caption:''}]).slice(0,2);
    },
    get lastPage() { return Math.max(0, this.bookPages.length-1); },
    get leafCount() { return this.bookPages.length / 2; },
    get hasNextChapter() { return this.bookPages.some(page => page.chapter > this.chapter); },
    get pageLinks() { return this.bookPages.length ? pageNumberLinks(this.page,this.bookPages,this.isMobile) : []; },
    get page() { return this.navigation?.page ?? 0; },
    get chapter() { return chapterForPage(this.page,this.bookPages); },
    get busy() { return this.navigation?.busy ?? false; },
    get visiblePages() { return this.navigation?.visiblePages ?? [0]; },
    get atStart() { return this.page === 0; },
    get atEnd() { return this.isMobile ? this.page === this.lastPage : spreadForPage(this.page) === spreadForPage(this.lastPage); },
    get displayPage() { return this.busy && this.motionStarted ? this.navigation.turn.to : this.page; },
    get isClosed() { return !this.isMobile && (this.displayPage === 0 || this.displayPage === this.lastPage); },
    get positionLabel() { return this.visiblePages.map(page => this.bookPages[page]?.label ?? 'Cover').join(' & '); },
    get pageLabel() { const pages = this.visiblePages; return pages.length > 1 ? `${pages[0]+1}–${pages[1]+1} of ${this.bookPages.length}` : `${pages[0]+1} of ${this.bookPages.length}`; },
    init() {
        const data = JSON.parse(document.getElementById('portfolio-data').textContent);
        this.chapters = data.chapters; this.projects = data.projects; this.bookPages = data.bookPages;
        this.navigation = new BookNavigation(this.bookPages, this.pageFromHash(), this.isMobile);
        this.renderSpread = spreadForPage(this.page);
        this.motion = matchMedia('(prefers-reduced-motion: reduce)');
        this.media = matchMedia('(prefers-color-scheme: dark)');
        this.onHash = () => {
            if (this.busy) this.syncHash();
            else this.goPage(this.pageFromHash(), false, false);
        };
        this.onResize = () => {
            const mobile = window.innerWidth < 900;
            if (mobile === this.isMobile) return;
            if (this.busy) this.finishTurn(this.navigation.turn.id);
            this.isMobile = mobile; this.navigation.mobile = mobile;
            this.renderSpread = spreadForPage(this.page); this.peek = 0;
        };
        this.onMotion = event => {
            if (event.matches && this.busy) this.finishTurn(this.navigation.turn.id);
            if (event.matches && this.projectClosing) this.finishProjectClose();
        };
        this.onSystemTheme = event => {
            let choice = null; try { choice = localStorage.getItem('portfolio-theme'); } catch {}
            if (choice !== 'dark' && choice !== 'light') this.applyTheme(event.matches);
        };
        window.addEventListener('hashchange', this.onHash);
        window.addEventListener('resize', this.onResize);
        this.media.addEventListener('change', this.onSystemTheme);
        this.motion.addEventListener('change', this.onMotion);
        this.$nextTick(() => {
            const fitter = new BookPageFitter(this.$refs.bookShell);
            pageFitters.set(this.$refs.bookShell, fitter);
            fitter.start();
            this.frame = requestAnimationFrame(() => { this.ready = true; });
        });
    },
    pageFromHash() {
        try { const index = this.bookPages.findIndex(page => page.slug === decodeURIComponent(location.hash.slice(1))); return index < 0 ? 0 : index; } catch { return 0; }
    },
    syncHash() { history.replaceState(null, '', '#' + this.bookPages[this.page].slug); },
    go(chapter) { const page = this.bookPages.findIndex(entry => entry.chapter === chapter); if (page >= 0) this.goPage(page); },
    nextChapter() { if (this.hasNextChapter) this.go(this.chapter + 1); },
    goPage(page, updateHash = true, focus = true) {
        if (this.busy || this.$refs.projectDialog.open || this.$refs.pageReadingDialog.open) return;
        this.runTurn(this.navigation.begin(page), updateHash, focus);
    },
    step(direction) {
        if (this.busy || this.contentsOpen || this.$refs.projectDialog.open || this.$refs.pageReadingDialog.open) return;
        this.runTurn(this.navigation.step(direction), true, true);
    },
    runTurn(turn, updateHash, focus) {
        if (!turn) return;
        this.closeContents(false); this.peek = 0;
        this.turnOptions = { updateHash, focus };
        if (turn.immediate) { this.afterTurn(turn.to); return; }
        if (this.motion.matches) { this.finishTurn(turn.id); return; }
        this.halfway = false; this.motionStarted = false;
        for (const page of pagesInView(turn.to, this.isMobile, this.lastPage)) {
            const scroll = this.$root.querySelector(`[data-page="${page}"] .face-scroll`);
            if (scroll) scroll.scrollTop = 0;
        }
        if (this.isMobile) this.prepareMobileTurn(turn);
        // Separate initial and destination matrices across paints: never swap live content mid-flip.
        this.frame = requestAnimationFrame(() => {
            this.frame = requestAnimationFrame(() => {
                if (this.navigation.turn?.id !== turn.id) return;
                this.motionStarted = true; this.renderSpread = turn.toSpread;
                if (this.isMobile) this.$refs.mobileTurnLayer.classList.add(turn.forward ? 'mobile-forward' : 'mobile-backward');
                this.halfTimer = setTimeout(() => { this.halfway = true; }, DURATION / 2);
                this.turnTimer = setTimeout(() => this.finishTurn(turn.id), DURATION + 40);
            });
        });
    },
    finishTurn(id) {
        const turn = this.navigation.turn;
        if (!turn || turn.id !== id) return;
        cancelAnimationFrame(this.frame); clearTimeout(this.turnTimer); clearTimeout(this.halfTimer);
        this.renderSpread = turn.toSpread; this.navigation.commit(id);
        this.motionStarted = false; this.halfway = false;
        this.afterTurn(turn.to);
        this.$nextTick(() => this.clearMobileTurn());
    },
    afterTurn(page) {
        if (this.turnOptions?.updateHash) this.syncHash();
        const focus = this.turnOptions?.focus;
        this.$nextTick(() => {
            const face = this.$root.querySelector(`[data-page="${page}"]`);
            if (focus) {
                const scroll = face?.querySelector('.face-scroll'); if (scroll) scroll.scrollTop = 0;
                face?.querySelector('[data-chapter-heading],[data-page-heading]')?.focus({preventScroll:true});
            }
        });
    },
    leafMoving(index) { return !!this.navigation?.turn?.leaves.includes(index); },
    leafStyle(index) {
        let angle = index < this.renderSpread ? -180 : 0;
        let z = index < this.renderSpread ? index + 1 : this.leafCount + 1 - index;
        const turn = this.navigation?.turn;
        if (turn?.leaves.includes(index)) {
            const showLater = turn.forward === this.halfway;
            z = 100 + (showLater ? index : this.leafCount - index);
        } else if (!this.busy && !this.isMobile) {
            if (this.peek === 1 && index === this.renderSpread && !this.atEnd) angle = -2;
            if (this.peek === -1 && index === this.renderSpread-1 && !this.atStart) angle = -178;
        }
        return {'--leaf-angle': `${angle}deg`, 'z-index': z};
    },
    cloneFace(page, side) {
        const clone = this.$root.querySelector(`[data-page="${page}"]`).cloneNode(true);
        for (const element of [clone,...clone.querySelectorAll('*')]) {
            for (const attr of [...element.attributes]) if (attr.name.startsWith('x-') || attr.name.startsWith('@') || attr.name.startsWith(':') || ['id','data-page','tabindex','aria-labelledby'].includes(attr.name)) element.removeAttribute(attr.name);
        }
        clone.className = `paper-face mobile-face mobile-${side}`;
        clone.setAttribute('aria-hidden','true'); clone.setAttribute('inert',''); clone.setAttribute('x-ignore','');
        clone.querySelectorAll('.face-scroll').forEach(scroll => { scroll.scrollTop = 0; });
        return clone;
    },
    prepareMobileTurn(turn) {
        pageFitters.get(this.$refs.bookShell)?.flush();
        const sheet = document.createElement('div'); sheet.className = 'mobile-turn-sheet'; sheet.setAttribute('x-ignore','');
        sheet.style.transform = turn.forward ? 'rotateY(0deg)' : 'rotateY(-105deg)';
        // The next page stays flat beneath an outgoing leaf. In reverse, the
        // previous leaf unfolds over the current page; neither page swaps faces.
        const underPage = turn.forward ? turn.to : turn.from;
        const leafPage = turn.forward ? turn.from : turn.to;
        const under = this.cloneFace(underPage, 'under');
        sheet.append(this.cloneFace(leafPage, 'front'));
        const shadow = document.createElement('div'); shadow.className = 'mobile-turn-shadow';
        Alpine.mutateDom(() => this.$refs.mobileTurnLayer.replaceChildren(under, shadow, sheet));
        for (const [clone, page] of [[under, underPage], [sheet, leafPage]]) {
            clone.querySelector('.face-scroll').scrollTop = page === turn.from
                ? this.$root.querySelector(`[data-page="${page}"] .face-scroll`).scrollTop : 0;
        }
    },
    clearMobileTurn() {
        this.$refs.mobileTurnLayer.classList.remove('mobile-forward','mobile-backward');
        Alpine.mutateDom(() => this.$refs.mobileTurnLayer.replaceChildren());
    },
    pageClick(event, page) {
        if (this.busy || this.contentsOpen || Date.now() < this.suppressClickUntil || event.target.closest(INTERACTIVE) || window.getSelection()?.toString()) return;
        if (this.isMobile) {
            const bounds = event.currentTarget.getBoundingClientRect();
            this.step(event.clientX > bounds.left + bounds.width/2 ? 1 : -1);
        } else this.step(page % 2 === 0 ? 1 : -1);
    },
    handleKey(event) {
        if (this.$refs.projectDialog.open || this.$refs.pageReadingDialog.open || this.contentsOpen || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey || event.target.closest('input,textarea,select,[contenteditable="true"],object')) return;
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') { event.preventDefault(); this.step(event.key === 'ArrowRight' ? 1 : -1); }
    },
    touchStart(event) {
        if (this.busy || this.contentsOpen || event.touches.length !== 1 || event.target.closest(INTERACTIVE)) { this.startTouch = null; return; }
        const touch = event.touches[0]; this.startTouch = { x: touch.clientX, y: touch.clientY, time: Date.now() };
    },
    touchEnd(event) {
        if (!this.startTouch || !event.changedTouches.length) return;
        const direction = swipeDirection(this.startTouch,event.changedTouches[0]); this.startTouch = null;
        if (direction) { this.suppressClickUntil = Date.now()+500; this.step(direction); }
    },
    applyTheme(dark) { this.dark = dark; document.documentElement.dataset.theme = dark ? 'dark' : 'light'; },
    toggleTheme() { this.applyTheme(!this.dark); try { localStorage.setItem('portfolio-theme',this.dark?'dark':'light'); } catch {} },
    toggleContents() {
        if (this.busy) return;
        if (this.contentsOpen) { this.closeContents(); return; }
        this.contentsOpen = true; this.$refs.contentsDialog.showModal(); document.body.classList.add('dialog-open');
        this.$nextTick(() => this.$refs.contentsDialog.querySelector('.contents-nav button.active')?.focus());
    },
    closeContents(focus = true) {
        if (!this.contentsOpen) return;
        this.returnContentsFocus = focus; this.$refs.contentsDialog.close(); this.contentsOpen = false;
        document.body.classList.remove('dialog-open');
    },
    contentsClosed() {
        this.contentsOpen = false; document.body.classList.remove('dialog-open');
        if (this.returnContentsFocus !== false) this.$refs.contentsTrigger.focus(); this.returnContentsFocus = true;
    },
    openProject(index, trigger) {
        if (this.busy || this.projectClosing || this.$refs.projectDialog.open || !this.projects[index]) return;
        this.selectedProject = index; this.projectTrigger = trigger;
        this.$nextTick(() => { this.$refs.projectDialog.showModal(); this.$refs.projectNotes.scrollTop = 0; document.body.classList.add('dialog-open'); });
    },
    closeProject() {
        if (!this.$refs.projectDialog.open || this.projectClosing) return;
        if (this.motion.matches) { this.finishProjectClose(); return; }
        this.projectClosing = true;
        this.projectCloseTimer = setTimeout(() => this.finishProjectClose(), 240);
    },
    finishProjectClose() {
        clearTimeout(this.projectCloseTimer);
        if (this.$refs.projectDialog.open) this.$refs.projectDialog.close();
    },
    restoreProjectFocus() {
        clearTimeout(this.projectCloseTimer); this.projectClosing = false;
        document.body.classList.remove('dialog-open'); this.projectTrigger?.focus();
    },
    readPage(page, trigger) {
        if (this.busy || this.$refs.projectDialog.open || this.$refs.pageReadingDialog.open) return;
        const content = this.$root.querySelector(`[data-page="${page}"] .face-scroll`);
        this.pageReadingTitle = this.bookPages[page].label;
        this.pageReadingText = content.innerText;
        this.pageReadingTrigger = trigger;
        this.$nextTick(() => {
            this.$refs.pageReadingDialog.showModal();
            this.$refs.pageReadingBody.scrollTop = 0;
            document.body.classList.add('dialog-open');
        });
    },
    closePageReading() { this.$refs.pageReadingDialog.close(); },
    restorePageReadingFocus() {
        document.body.classList.remove('dialog-open');
        if (this.pageReadingTrigger?.getClientRects().length) this.pageReadingTrigger.focus();
        else this.$refs.bookViewport.focus({preventScroll:true});
    },
    trapDialogFocus(event, dialog = this.$refs.projectDialog) {
        const controls = [...dialog.querySelectorAll('button:not([disabled]),a[href],[tabindex]:not([tabindex="-1"])')].filter(el => el.getClientRects().length);
        const first=controls[0],last=controls.at(-1);
        if (controls.length===1 || (event.shiftKey && document.activeElement===first) || (!event.shiftKey && document.activeElement===last)) { event.preventDefault(); (event.shiftKey?last:first)?.focus(); }
    },
    destroy() {
        pageFitters.get(this.$refs.bookShell)?.destroy();
        pageFitters.delete(this.$refs.bookShell);
        cancelAnimationFrame(this.frame); clearTimeout(this.turnTimer); clearTimeout(this.halfTimer); clearTimeout(this.projectCloseTimer);
        window.removeEventListener('hashchange',this.onHash); window.removeEventListener('resize',this.onResize);
        this.media.removeEventListener('change',this.onSystemTheme); this.motion.removeEventListener('change',this.onMotion);
        this.navigation?.cancel();
    },
}; }
