import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import vm from 'node:vm';

// Exercise draft ordering and POST fields without changing database records.
class Element {
    constructor(tag = 'div') {
        this.tag = tag; this.children = []; this.value = ''; this.disabled = false;
        this.dataset = {}; this.style = {}; this.listeners = {}; this.classList = {toggle() {}};
    }
    appendChild(child) { this.children.push(child); return child; }
    replaceChildren() { this.children = []; }
    setAttribute() {}
    scrollIntoView() {}
    addEventListener(type, handler) { this.listeners[type] = handler; }
    querySelectorAll() { return []; }
    get options() { return this.children; }
    get selectedOptions() { return this.children.filter(option => String(option.value) === String(this.value)); }
}
function workspace({saved = false, editable = true, initial = []} = {}) {
    const elements = new Map();
    const el = id => {
        if (!elements.has(id)) elements.set(id, new Element());
        return elements.get(id);
    };
    for (let id = 0; id <= 4; id++) {
        const option = new Element('option'); option.value = id || ''; el('wishSchool').appendChild(option);
    }
    for (let id = 0; id <= 3; id++) {
        const option = new Element('option'); option.value = id || ''; el('wishPriority').appendChild(option);
    }
    let printed = 0;
    const context = vm.createContext({
        document: {getElementById: el, createElement: tag => new Element(tag), querySelector: el},
        window: {addEventListener() {}, print() { printed++; }},
        schools: [1, 2, 3, 4].map(id => ({id, ten: 'School ' + id, so_luong: 100})),
        nguyenVong: [...initial], wishMax: 3, wishCanEdit: editable,
        wishHasSaved: saved, wishPostFailed: false,
    });
    vm.runInContext(readFileSync(new URL('../JS/wish-registration.js', import.meta.url), 'utf8'), context);
    return {el, context, get printed() {return printed;}, add(id, rank) {
        el('wishSchool').value = String(id); el('wishPriority').value = String(rank); el('addWish').onclick();
    }};
}
const draft = workspace();
assert.equal(draft.el('printWishes').disabled, true);
draft.add(1, 2); assert.equal(draft.context.nguyenVong.length, 0, 'Reject gaps in priorities');
draft.add(1, 1); draft.add(2, 1); draft.add(3, 3);
assert.deepEqual([...draft.context.nguyenVong], [2, 1, 3], 'Insert at selected rank');
draft.add(4, 1); assert.equal(draft.context.nguyenVong.length, 3, 'Enforce limit');
draft.add(2, 1); assert.equal(draft.context.nguyenVong.length, 3, 'Reject duplicate');
let row = draft.el('selectedList').children[0];
row.children[4].children[1].onclick();
assert.deepEqual([...draft.context.nguyenVong], [1, 2, 3], 'Move down');
row = draft.el('selectedList').children[1];
row.children[4].children[2].onclick();
assert.deepEqual([...draft.context.nguyenVong], [1, 3], 'Remove and renumber');
assert.deepEqual(draft.el('wishInputs').children.map(input => [input.name, input.value]), [['nv1', 1], ['nv2', 3]]);
draft.el('clearWishes').onclick(); assert.equal(draft.context.nguyenVong.length, 0);
assert.equal(draft.el('saveWishes').disabled, true, 'Empty draft cannot be submitted');
const saved = workspace({saved: true, initial: [1]});
assert.equal(saved.el('printWishes').disabled, false); saved.el('printWishes').onclick(); assert.equal(saved.printed, 1);
saved.add(2, 2); assert.equal(saved.el('printWishes').disabled, true, 'Cannot print unpersisted changes');
saved.el('printWishes').onclick(); assert.equal(saved.printed, 1);
const locked = workspace({saved: true, editable: false, initial: [1]});
locked.add(2, 2); locked.el('clearWishes').onclick();
assert.deepEqual([...locked.context.nguyenVong], [1], 'Locked records stay unchanged');
assert.equal(locked.el('saveWishes').disabled, true);
console.log('PASS: add, insert, duplicate/limit checks, reorder, remove, POST fields, clear draft, print state, locked records');
