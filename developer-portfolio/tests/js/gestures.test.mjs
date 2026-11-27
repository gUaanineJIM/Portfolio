import test from 'node:test';
import assert from 'node:assert/strict';
import { swipeDirection } from '../../resources/js/gestures.js';

const start = { x: 200, y: 200, time: 1000 };
test('a left swipe advances and a right swipe goes back', () => {
    assert.equal(swipeDirection(start, {clientX:70, clientY:210}, 1300), 1);
    assert.equal(swipeDirection(start, {clientX:330, clientY:190}, 1300), -1);
});
test('vertical and diagonal scrolling never turn a chapter', () => {
    assert.equal(swipeDirection(start, {clientX:190, clientY:60}, 1300), 0);
    assert.equal(swipeDirection(start, {clientX:100, clientY:100}, 1300), 0);
});
test('small movements and slow drags never turn a chapter', () => {
    assert.equal(swipeDirection(start, {clientX:145, clientY:200}, 1300), 0);
    assert.equal(swipeDirection(start, {clientX:70, clientY:200}, 1900), 0);
});
test('missing or cancelled touches are ignored', () => {
    assert.equal(swipeDirection(null, {clientX:70, clientY:200}, 1300), 0);
    assert.equal(swipeDirection(start, null, 1300), 0);
});
