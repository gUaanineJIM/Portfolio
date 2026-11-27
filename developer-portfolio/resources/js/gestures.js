// Return a chapter offset only for a deliberate, brief horizontal gesture.
// Vertical/diagonal movement returns zero and never turns a book page.
export function swipeDirection(start, end, now = Date.now()) {
    if (!start || !end) return 0;
    const dx = end.clientX - start.x;
    const dy = end.clientY - start.y;
    return Math.abs(dx) > 65 && Math.abs(dx) > Math.abs(dy) * 1.7 && now - start.time < 800
        ? (dx < 0 ? 1 : -1) : 0;
}
