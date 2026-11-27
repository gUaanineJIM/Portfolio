export const spreadForPage = page => Math.floor((page + 1) / 2);
export function chapterForPage(page, pages) {
    for (let index = page; index >= 0; index--) if (Number.isInteger(pages[index]?.chapter)) return pages[index].chapter;
    return 0;
}

export function pagesInView(page, mobile, lastPage) {
    if (mobile || page === 0 || page === lastPage) return [page];
    const spread = spreadForPage(page);
    return [spread * 2 - 1, spread * 2];
}

// One transaction owns a turn. Input cannot queue a second turn or commit stale work.
// Chapter content and DOM effects live outside this small, testable state machine.
export class BookNavigation {
    constructor(pages, page = 0, mobile = false) {
        if (pages.length < 4 || pages.length % 2) throw new Error('A bound book needs an even number of faces.');
        this.pages = pages;
        this.page = page; this.mobile = mobile; this.turn = null; this.serial = 0;
    }
    get lastPage() { return this.pages.length - 1; }
    get lastSpread() { return spreadForPage(this.lastPage); }
    get busy() { return this.turn !== null; }
    get visiblePages() { return pagesInView(this.page, this.mobile, this.lastPage); }
    step(direction) {
        if (direction !== 1 && direction !== -1) return null;
        if (this.mobile) return this.begin(this.page + direction);
        const spread = spreadForPage(this.page) + direction;
        if (spread < 0 || spread > this.lastSpread) return null;
        return this.begin(spread === this.lastSpread ? this.lastPage : spread * 2);
    }
    begin(page) {
        if (this.busy || !Number.isInteger(page) || page < 0 || page >= this.pages.length) return null;
        const fromSpread = spreadForPage(this.page), toSpread = spreadForPage(page);
        if (page === this.page || (!this.mobile && fromSpread === toSpread)) {
            this.page = page;
            return { immediate: true, to: page };
        }
        this.turn = {
            id: ++this.serial, from: this.page, to: page, fromSpread, toSpread,
            forward: page > this.page,
            leaves: Array.from({length: Math.abs(toSpread - fromSpread)}, (_, i) => Math.min(fromSpread, toSpread) + i),
        };
        return this.turn;
    }
    commit(id) {
        if (!this.turn || this.turn.id !== id) return false;
        this.page = this.turn.to; this.turn = null; return true;
    }
    cancel() { this.serial++; this.turn = null; }
}

// A bounded number strip stays compact even when a chapter spans several faces.
export function pageNumberLinks(page, pages, mobile) {
    const last = pages.length - 1;
    const visible = pagesInView(page, mobile, last);
    const numbers = new Set([0, last]);
    for (let i = Math.max(0, visible[0]-1); i <= Math.min(last, visible.at(-1)+1); i++) numbers.add(i);
    const links = []; let previous = -1;
    for (const index of [...numbers].sort((a,b) => a-b)) {
        if (previous >= 0 && index-previous > 1) links.push({key:`gap-${index}`,page:null});
        links.push({key:`page-${index}`,page:index}); previous = index;
    }
    return links;
}
