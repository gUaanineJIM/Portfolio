const TEXT_PROPERTIES = ['font-size', 'line-height', 'letter-spacing'];
// Keep horizontal auto margins under CSS layout control. Their computed pixel
// values would otherwise pin centered elements after their width is fitted.
const SPACE_PROPERTIES = ['margin-top', 'margin-bottom', 'padding-top', 'padding-right', 'padding-bottom', 'padding-left', 'row-gap', 'column-gap'];
const VISUALS = '.profile-intro img,.about-lead img,.portrait-art,.portrait-wrap';

// Fit actual rendered content, including web-font metrics and responsive layouts.
// Only book faces participate: project notes and the larger reading view keep
// their normal, scrollable typography.
export class BookPageFitter {
    constructor(root) {
        this.root = root;
        this.pages = [...root.querySelectorAll('.paper-face[data-page]')].map(face => ({
            face, viewport: face.querySelector('.face-scroll'), records: [],
        }));
        this.frame = null;
        this.stopped = false;
        this.schedule = () => {
            if (this.stopped || this.frame !== null) return;
            this.frame = requestAnimationFrame(() => { this.frame = null; this.fitAll(); });
        };
    }

    start() {
        this.resize = new ResizeObserver(this.schedule);
        this.pages.forEach(page => this.resize.observe(page.viewport));
        this.mutations = new MutationObserver(this.schedule);
        this.mutations.observe(this.root, {childList: true, characterData: true, subtree: true});
        window.addEventListener('resize', this.schedule);
        this.root.addEventListener('load', this.schedule, true);
        document.fonts?.addEventListener('loadingdone', this.schedule);
        document.fonts?.ready.then(this.schedule);
        this.fitAll();
    }

    flush() {
        if (this.frame === null) return;
        cancelAnimationFrame(this.frame);
        this.frame = null;
        this.fitAll();
    }

    restore(page) {
        for (const {element, properties} of page.records) {
            for (const property of properties) {
                if (property.original) element.style.setProperty(property.name, property.original, property.priority);
                else element.style.removeProperty(property.name);
            }
        }
        page.records = [];
    }

    capture(content) {
        return [content, ...content.querySelectorAll('*')].filter(element =>
            element.style && element.getClientRects().length &&
            (element instanceof HTMLElement || element.tagName.toLowerCase() === 'svg')
        ).map(element => {
            const style = getComputedStyle(element);
            const svg = element.tagName.toLowerCase() === 'svg';
            const names = svg ? ['width', 'height'] : [...TEXT_PROPERTIES, ...SPACE_PROPERTIES];
            if (!svg && element !== content) names.push('min-height');
            if (!svg && element.matches(VISUALS)) names.push('width', 'height');
            const properties = names.flatMap(name => {
                const value = style.getPropertyValue(name);
                if (!value.endsWith('px')) return [];
                return [{name, value: parseFloat(value), spacing: SPACE_PROPERTIES.includes(name),
                    original: element.style.getPropertyValue(name), priority: element.style.getPropertyPriority(name)}];
            });
            return {element, properties};
        });
    }

    apply(page, scale) {
        for (const {element, properties} of page.records) {
            for (const property of properties) {
                const ratio = property.spacing ? scale * scale : scale;
                element.style.setProperty(property.name, `${property.value * ratio}px`, 'important');
            }
        }
    }

    fits(viewport) {
        return viewport.scrollHeight <= viewport.clientHeight + 1 &&
            viewport.scrollWidth <= viewport.clientWidth + 1;
    }

    fitAll() {
        if (this.stopped) return;
        for (const page of this.pages) {
            const {viewport, face} = page;
            if (!viewport.clientWidth || !viewport.clientHeight) continue;
            this.restore(page);
            let scale = 1;
            if (!this.fits(viewport)) {
                page.records = this.capture(viewport.firstElementChild);
                let low = .01, high = 1;
                // Choose the largest fitting size, rather than repeatedly shrinking
                // the previous result when a window is resized.
                for (let pass = 0; pass < 12; pass++) {
                    const trial = (low + high) / 2;
                    this.apply(page, trial);
                    if (this.fits(viewport)) low = trial;
                    else high = trial;
                }
                scale = Math.floor(low * 1000) / 1000;
                this.apply(page, scale);
            }
            face.dataset.fitScale = String(scale);
            const needsLargerText = page.records.some(({element}) =>
                element.matches('p:not(.eyebrow):not(.timeline-date),li') && element.textContent.trim() &&
                parseFloat(getComputedStyle(element).fontSize) < 12
            );
            const largerButton = face.querySelector('[data-read-larger]');
            if (largerButton) largerButton.hidden = !needsLargerText;
        }
    }

    destroy() {
        this.stopped = true;
        cancelAnimationFrame(this.frame);
        this.resize?.disconnect();
        this.mutations?.disconnect();
        window.removeEventListener('resize', this.schedule);
        this.root.removeEventListener('load', this.schedule, true);
        document.fonts?.removeEventListener('loadingdone', this.schedule);
        this.pages.forEach(page => this.restore(page));
    }
}
