const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const elements = new Map();
const requests = [];
class Element {
    constructor() { this.options = []; this.value = ''; this.classes = new Set(); this.visible = true; this.handlers = {}; }
    empty() { this.options = []; this.value = ''; return this; }
    append(option) { this.options.push(option); if (this.options.length === 1) this.value = option.value; return this; }
    val(value) { if (arguments.length) { this.value = String(value); return this; } return this.value; }
    text(value) { this.label = value; return this; }
    find() { return { length: this.options.length }; }
    trigger() { return this; }
    show() { this.visible = true; return this; }
    hide() { this.visible = false; return this; }
    addClass(value) { this.classes.add(value); return this; }
    removeClass(value) { this.classes.delete(value); return this; }
    select2() { return this; }
    on(event, handler) { this.handlers[event] = handler; return this; }
}
const document = {};
function $(selector) {
    if (selector === document) return { ready: fn => fn() };
    if (selector instanceof Element) return selector;
    if (selector.startsWith('<')) return new Element();
    if (!elements.has(selector)) elements.set(selector, new Element());
    return elements.get(selector);
}
$.ajax = options => { requests.push(options); return {}; };
const context = vm.createContext({ $, document, stateUrl: '/states', cityUrl: '/cities', agentUrl: '/agents' });
vm.runInContext(fs.readFileSync(path.join(__dirname, '../../public/assets/js/property.js'), 'utf8'), context);
function change(selector, value) { const el = $(selector).val(value); el.handlers.change.call(el); return requests.length - 1; }
function finish(index, data, failed = false) { const req = requests[index]; (failed ? req.error : req.success)(data); req.complete(); }
function loading() { return $('.request-loader').classes.has('show'); }
function city(state) { const target = new Element().val(state); context.getCities({ target }); return requests.length - 1; }
// Old responses must not overwrite the most recent state selection.
const oldCity = city(1);
const newCity = city(2);
finish(newCity, { cities: [{ id: 20, city_content: { name: 'New city' } }] });
assert.equal($('.city_id').val(), '20');
assert.equal(loading(), true, 'Another request is still pending');
finish(oldCity, { cities: [{ id: 10, city_content: { name: 'Old city' } }] });
assert.equal($('.city_id').val(), '20');
assert.equal(loading(), false);
// Failure clears the old city and always releases the loading overlay.
finish(city(3), null, true);
assert.equal($('.city_id').val(), '');
assert.match($('.city_id').options[0].label, /Unable to load/);
assert.equal(loading(), false);
// Country without states or cities cannot retain an unrelated location.
$('.state_id').val(99); $('.city_id').val(99);
finish(change('.country', 5), { states: [], cities: [] });
assert.equal($('.state_id').val(), ''); assert.equal($('.city_id').val(), '');
// Nested city loading must keep the loader visible until it completes.
const country = change('.country', 6);
finish(country, { states: [{ id: 60, state_content: { name: 'Region' } }] });
assert.equal(loading(), true);
finish(requests.length - 1, { cities: [{ id: 61, city_content: { name: 'Commune' } }] });
assert.equal($('.city_id').val(), '61'); assert.equal(loading(), false);
// Failed country requests leave no previous region or city selected.
finish(change('.country', 7), null, true);
assert.equal($('.state_id').val(), ''); assert.equal($('.city_id').val(), ''); assert.equal(loading(), false);
// Switching vendors must clear the previous agent, even for empty/error responses.
const firstVendor = change('.vendor', 1);
const secondVendor = change('.vendor', 2);
finish(secondVendor, { agents: [] });
finish(firstVendor, { agents: [{ id: 100, username: 'Old agent' }] });
assert.equal($('.agent_id').val(), ''); assert.equal($('.agent_id').options.length, 1);
assert.equal($('.agent').classes.has('d-none'), true);
finish(change('.vendor', 3), null, true);
assert.equal($('.agent_id').val(), ''); assert.equal(loading(), false);
finish(change('.vendor', 4), { agents: [{ id: 400, username: '<b>Agent name</b>' }] });
assert.equal($('.agent_id').options[1].label, '<b>Agent name</b>');
assert.equal($('.agent_id').val(), ''); assert.equal($('.agent').classes.has('d-none'), false);
console.log('PASS: stale responses, failed requests, empty locations, nested loading, and vendor-agent reset.');
