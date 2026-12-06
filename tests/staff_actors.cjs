// Run with the local PHP server started at STAFF_ACTOR_TEST_URL.
const assert = require('node:assert/strict');
const base = process.env.STAFF_ACTOR_TEST_URL || 'http://127.0.0.1:8098/HTML/';
async function request(page, cookie, values) {
    return fetch(base + page, {
        redirect: 'manual', method: values ? 'POST' : 'GET',
        headers: cookie ? { Cookie: cookie } : {},
        body: values ? new URLSearchParams(values) : undefined
    });
}
(async () => {
    for (const [username, password, page] of [
        ['coithi_demo', 'CoiThi@2026', 'trangchucoithi.php'],
        ['chamthi_demo', 'ChamThi@2026', 'trangchuchamthi.php']
    ]) {
        const login = await request('dangnhap.php', '', { username, password });
        assert.equal(login.headers.get('location'), page);
        const cookie = login.headers.getSetCookie().map(s => s.split(';')[0]).join('; ');
        const home = await request(page, cookie);
        const html = await home.text();
        assert.equal(home.status, 200);
        assert.doesNotMatch(html, /Fatal error|<b>Warning|Deprecated:|SQLSTATE/);
        const csrf = html.match(/name="csrf" value="([^"]+)"/)[1];
        assert.equal((await request(page + '?dot_id=999999', cookie)).status, 403);
        const exportAttempt = await request('nhapdiem.php?download=scores&tui=1', cookie);
        assert.ok([302, 403].includes(exportAttempt.status));
        const otherPage = page === 'trangchucoithi.php' ? 'trangchuchamthi.php' : 'trangchucoithi.php';
        assert.ok([302, 403].includes((await request(otherPage, cookie)).status));
        for (const values of [{csrf, action:'staff_delete', staff_id:'1'}, {action:'actor_password'}]) {
            assert.match(await (await request(page, cookie, values)).text(), /class="error"/);
        }
        const logout = await request(page, cookie, {csrf, action:'logout'});
        assert.equal(logout.headers.get('location'), 'dangnhap.php');
        assert.equal((await request(page, cookie)).status, 302);
        console.log(username + ': login, render, scope, permissions, CSRF, logout OK');
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
