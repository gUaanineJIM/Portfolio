import test from 'node:test';
import assert from 'node:assert/strict';
import { BookNavigation, pagesInView, chapterForPage, pageNumberLinks } from '../../resources/js/book-navigation.js';

const starts = [0,2,8,12,20,25,29,31];
const pages = Array.from({length:34}, (_,page) => ({label:`Page ${page+1}`, chapter:Math.max(0,starts.findLastIndex(start=>start<=page))}));
test('every desktop turn reveals the next physical spread and reverses cleanly', () => {
    const book = new BookNavigation(pages);
    assert.deepEqual(book.visiblePages,[0]);
    for(let spread=1;spread<=book.lastSpread;spread++) {
        const turn=book.step(1); assert.equal(turn.leaves.length,1); book.commit(turn.id);
        assert.deepEqual(book.visiblePages,spread===book.lastSpread?[33]:[spread*2-1,spread*2]);
    }
    assert.equal(book.step(1),null);
    for(let spread=book.lastSpread-1;spread>=0;spread--) { const turn=book.step(-1); book.commit(turn.id); }
    assert.equal(book.page,0); assert.equal(book.step(-1),null);
});
test('rapid mixed inputs cannot queue turns or commit stale callbacks', () => {
    const book=new BookNavigation(pages),turn=book.step(1);
    assert.equal(book.begin(18),null); assert.equal(book.step(-1),null); assert.equal(book.step(1),null);
    assert.equal(book.commit(turn.id+1),false); assert.equal(book.page,0);
    assert.equal(book.commit(turn.id),true); assert.equal(book.page,2); assert.equal(book.commit(turn.id),false);
});
test('chapter starts and continuation faces map to their owning chapter', () => {
    for(let chapter=0;chapter<8;chapter++) {
        const book=new BookNavigation(pages),turn=book.begin(starts[chapter]);
        if(!turn.immediate)book.commit(turn.id);
        assert.equal(chapterForPage(book.page,pages),chapter); assert.ok(book.visiblePages.includes(starts[chapter]));
    }
    assert.equal(chapterForPage(14,pages),3);
});
test('selecting the other face of a spread does not turn another leaf', () => {
    const book=new BookNavigation(pages,10);
    assert.deepEqual(book.begin(9),{immediate:true,to:9}); assert.equal(book.busy,false); assert.deepEqual(book.visiblePages,[9,10]);
});
test('mobile visits every authored page without skipping or crossing boundaries', () => {
    const book=new BookNavigation(pages,0,true);
    for(let page=1;page<pages.length;page++){const turn=book.step(1);book.commit(turn.id);assert.deepEqual(book.visiblePages,[page]);}
    assert.equal(book.step(1),null);
    for(let page=pages.length-2;page>=0;page--){const turn=book.step(-1);book.commit(turn.id);assert.equal(book.page,page);}
    assert.equal(book.step(-1),null);
});
test('non-adjacent chapter jumps move all intervening leaves together', () => {
    const book=new BookNavigation(pages);
    assert.deepEqual(book.begin(10).leaves,[0,1,2,3,4]); book.cancel();
    for(const page of [-1,34,2.5,NaN,undefined])assert.equal(book.begin(page),null);
    assert.deepEqual(pagesInView(25,false,33),[25,26]);
});
test('number navigation stays compact and includes both visible faces and endpoints', () => {
    for(let page=0;page<pages.length;page++) {
        const links=pageNumberLinks(page,pages,false),numbers=links.filter(item=>item.page!==null).map(item=>item.page);
        assert.ok(numbers.includes(0));assert.ok(numbers.includes(33));
        for(const visible of pagesInView(page,false,33))assert.ok(numbers.includes(visible));
        assert.ok(links.length<=8);
    }
});
test('the same navigation supports other even page counts without hardcoded endpoints', () => {
    for(const count of [4,12,42]) {
        const book=new BookNavigation(Array.from({length:count},()=>({label:'Page',chapter:0})));
        const turn=book.begin(count-1);book.commit(turn.id);assert.equal(book.lastPage,count-1);assert.deepEqual(book.visiblePages,[count-1]);assert.equal(book.step(1),null);
    }
    assert.throws(()=>new BookNavigation(pages.slice(0,-1)),/even number/);
});
