<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Password Lab: where does your password go?</title>
<style>
  :root{
    --ink:#0f1b2d; --muted:#556072; --bg:#eef1f6; --card:#fff; --line:#d5dbe6;
    --red:#c0303f; --amber:#b9650a; --teal:#0f766e; --blue:#1d4ed8;
    --mono:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
  }
  *{box-sizing:border-box}
  body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
  .wrap{max-width:1320px;margin:0 auto;padding:28px 20px 70px}
  h1{font-size:2.2rem;line-height:1.1;margin:0 0 8px;letter-spacing:-.02em}
  .sub{margin:0 0 20px;color:var(--muted);max-width:66ch;font-size:1.05rem}
  .top{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap}
  .box{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:16px;margin-bottom:18px}
  .box h2{margin:0 0 4px;font-size:1.15rem}
  .scene{display:inline-block;font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px}
  .hint{margin:0 0 10px;color:var(--muted);font-size:.95rem}
  .row{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
  input,select{font:inherit;padding:8px 10px;border:1px solid var(--line);border-radius:8px;background:#fff;min-width:0}
  input.mono{font-family:var(--mono)}
  .btn{font:inherit;font-weight:600;padding:9px 12px;border-radius:8px;border:1px solid var(--line);background:#fff;color:var(--ink);cursor:pointer}
  .btn:hover{border-color:var(--ink)}
  .btn:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid #2563eb;outline-offset:2px}
  .btn.dark{background:var(--ink);color:#fff;border-color:var(--ink)}
  .btn.ghost{font-weight:500;color:var(--muted)}
  .out{font-family:var(--mono);font-size:.85rem;word-break:break-all;background:#f6f8fb;border:1px solid var(--line);border-radius:8px;padding:10px;margin-top:10px}
  .out b{color:var(--teal)}
  .three{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:10px}
  .mini{font-family:var(--mono);font-size:.78rem;word-break:break-all;background:#f6f8fb;border:1px solid var(--line);border-radius:8px;padding:8px}
  .mini span{display:block;font-family:system-ui,sans-serif;font-weight:700;margin-bottom:2px;font-size:.8rem}

  .lanes{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;align-items:start}
  @media (max-width:1000px){.lanes,.three{grid-template-columns:1fr}}
  .lane{--c:var(--red);background:var(--card);border:1px solid var(--line);border-top:6px solid var(--c);border-radius:10px;padding:16px;display:flex;flex-direction:column;gap:12px}
  .lane h2{margin:0;font-size:1.2rem}
  .lane .blurb{margin:4px 0 0;color:var(--muted);font-size:.95rem}
  .form{display:grid;gap:8px}
  .actions{display:flex;flex-wrap:wrap;gap:8px}

  .result{position:relative;border:1px solid var(--line);border-radius:8px;padding:12px;min-height:170px;overflow:hidden}
  .result h3{margin:0 0 6px;font-size:.85rem;color:var(--muted);font-weight:600}
  .result pre{margin:0;font-family:var(--mono);font-size:.78rem;white-space:pre-wrap;word-break:break-all}
  table{width:100%;border-collapse:collapse;font-size:.8rem}
  td,th{text-align:left;padding:4px 6px;border-bottom:1px solid var(--line);vertical-align:top}
  th{color:var(--muted);font-weight:600}
  td.pw{font-family:var(--mono);word-break:break-all}
  .plainpw{color:var(--red);font-weight:700}
  tr.dup td.pw{background:#fde8ea;color:var(--red);font-weight:700}
  .a{color:#7c3aed;font-weight:700} .s{color:var(--amber);font-weight:700} .h{color:var(--teal);font-weight:700}
  .legend{margin:8px 0 0;font-size:.82rem;color:var(--muted)}
  .verdict{margin:10px 0 0;font-weight:600}
  .stamp{position:absolute;right:10px;top:8px;padding:2px 10px;border:4px solid currentColor;border-radius:8px;font-weight:800;font-size:1.2rem;letter-spacing:.03em;transform:rotate(-7deg);background:rgba(255,255,255,.9);display:none}
  .result.bad{background:#fff3f4;border-color:var(--red)} .result.bad .stamp{display:block;color:var(--red);animation:slam .35s ease-out}
  .result.warn{background:#fff8ee;border-color:var(--amber)} .result.warn .stamp{display:block;color:var(--amber);animation:slam .35s ease-out}
  .result.good{background:#effaf8;border-color:var(--teal)} .result.good .stamp{display:block;color:var(--teal);animation:slam .35s ease-out}
  @keyframes slam{from{transform:rotate(-7deg) scale(1.8);opacity:0}to{transform:rotate(-7deg) scale(1);opacity:1}}
  @media (prefers-reduced-motion:reduce){.stamp{animation:none!important}}
  details{font-size:.92rem;color:var(--muted)} summary{cursor:pointer;font-weight:600;color:var(--ink)}
  footer{margin-top:24px;color:var(--muted);font-size:.9rem;max-width:80ch}
</style>
</head>
<body data-api="{{ url('/api') }}">
<div class="wrap">
  <div class="top">
    <div>
      <h1>Password Lab: where does your password go?</h1>
      <p class="sub">Three servers save the same password in three different ways. Then we leak the database and play hacker. Follow the scenes from the reel.</p>
    </div>
    <button class="btn ghost" id="reset" type="button">Reset demo data</button>
  </div>

  <div class="box">
    <span class="scene">Scene 3: the juice machine</span>
    <h2>Hash machine</h2>
    <p class="hint">Type anything. The same text always gives the same hash. Change one letter and the whole hash changes. Nobody can turn a hash back into the text.</p>
    <div class="row"><input id="hin" class="mono" value="password123" aria-label="Text to hash" size="28"></div>
    <div class="out" id="hout"></div>
  </div>

  <div class="box">
    <span class="scene">Scene 1: where does the password go?</span>
    <h2>Register once, stored three ways</h2>
    <p class="hint">Make a new user. Each server saves the password in its own way. Try a password that Rahul already uses (123456).</p>
    <div class="row">
      <input id="rn" placeholder="Name" value="Kiran" aria-label="Name" size="10">
      <input id="re" placeholder="Email" value="kiran@lab.test" aria-label="Email" size="20">
      <input id="rp" class="mono" placeholder="Password" value="123456" aria-label="Password" size="16">
      <button class="btn dark" id="regBtn" type="button">Register on all three</button>
    </div>
    <div class="three" id="regOut"></div>
  </div>

  <div class="lanes" id="lanes"></div>

  <footer>
    Server 1 is deliberately insecure and Server 2 is a teaching example. Run this lab only on your own computer and never deploy it. The demo users and passwords are listed in the README.
  </footer>
</div>

@verbatim
<script>
const API = document.body.dataset.api;
const $ = (s, r = document) => r.querySelector(s);
const esc = s => String(s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));

const LANES = [
  { mode: 'plain',  color: '--red',   title: 'Server 1: plain text', scene: 'Scene 2: the wrong way',
    blurb: 'The password is saved exactly as typed.',
    why: 'Anyone who can read the database can read every password, and people reuse passwords on other sites.' },
  { mode: 'sha',    color: '--amber', title: 'Server 2: hash, no salt', scene: 'Scene 4 and 5: login and the catch',
    blurb: 'The password is turned into a SHA-256 hash. The same password always gives the same hash.',
    why: 'Equal passwords give equal hashes, so a hacker can hash a list of common passwords once and match every user at the same time.' },
  { mode: 'salted', color: '--teal',  title: 'Server 3: salted bcrypt', scene: 'Scene 6: salt',
    blurb: 'Laravel Hash (bcrypt). A random salt is added for every user, and the hash is slow on purpose.',
    why: 'The salt makes equal passwords look different, so a ready-made table is useless. The hacker must guess one user at a time, and each guess is slow.' }
];

function laneHTML(L) {
  return `
  <section class="lane" style="--c:var(${L.color})">
    <div><span class="scene">${L.scene}</span><h2>${L.title}</h2><p class="blurb">${L.blurb}</p></div>
    <div class="form">
      <input id="em-${L.mode}" value="rahul@lab.test" aria-label="Email">
      <input id="pw-${L.mode}" class="mono" value="123456" aria-label="Password">
    </div>
    <div class="actions">
      <button class="btn" data-mode="${L.mode}" data-act="login">Log in</button>
      <button class="btn dark" data-mode="${L.mode}" data-act="leak">Leak the database</button>
      <button class="btn dark" data-mode="${L.mode}" data-act="attack">Hacker: crack passwords</button>
    </div>
    <div class="result" id="res-${L.mode}" aria-live="polite">
      <span class="stamp" id="stamp-${L.mode}"></span>
      <h3 id="rt-${L.mode}">Nothing yet</h3>
      <div id="rb-${L.mode}"></div>
      <p class="verdict" id="rv-${L.mode}"></p>
    </div>
    <details><summary>Why does this happen?</summary><p>${L.why}</p></details>
  </section>`;
}
$('#lanes').innerHTML = LANES.map(laneHTML).join('');

async function api(path, { method = 'GET', body } = {}) {
  const res = await fetch(API + path, {
    method,
    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
    body: body ? JSON.stringify(body) : undefined
  });
  let data; try { data = await res.json(); } catch (e) { data = { error: 'Server did not return JSON. Did you run migrate --seed?' }; }
  return { status: res.status, data };
}

/* ---------- Scene 3: hash machine ---------- */
let hashTimer;
async function hashNow() {
  const r = await api('/hash', { method: 'POST', body: { text: $('#hin').value } });
  $('#hout').innerHTML = r.status === 200
    ? 'text   : ' + esc(r.data.input) + '<br>SHA-256: <b>' + esc(r.data.sha256) + '</b>'
    : esc(r.data.error || 'Error');
}
$('#hin').addEventListener('input', () => { clearTimeout(hashTimer); hashTimer = setTimeout(hashNow, 200); });

/* ---------- Scene 1: register ---------- */
$('#regBtn').addEventListener('click', async () => {
  const body = { name: $('#rn').value, email: $('#re').value, password: $('#rp').value };
  const out = $('#regOut'); out.innerHTML = '';
  for (const L of LANES) {
    const r = await api('/' + L.mode + '/register', { method: 'POST', body });
    out.innerHTML += `<div class="mini"><span>${esc(L.title)}</span>${esc(r.status === 200 ? r.data.saved_in_database : r.data.error)}</div>`;
  }
});

/* ---------- helpers ---------- */
function show(mode, cls, stamp, title, bodyHTML, verdict) {
  const box = $('#res-' + mode);
  box.className = 'result'; void box.offsetWidth; box.className = 'result ' + cls;
  $('#stamp-' + mode).textContent = stamp;
  $('#rt-' + mode).textContent = title;
  $('#rb-' + mode).innerHTML = bodyHTML;
  $('#rv-' + mode).textContent = verdict;
}

function bcryptParts(s) {
  if (!/^\$2[aby]\$\d\d\$/.test(s) || s.length !== 60) return esc(s);
  return `<span class="a">${esc(s.slice(0, 7))}</span><span class="s">${esc(s.slice(7, 29))}</span><span class="h">${esc(s.slice(29))}</span>`;
}

/* ---------- Scene 4: login ---------- */
async function doLogin(mode) {
  const r = await api('/' + mode + '/login', { method: 'POST', body: { email: $('#em-' + mode).value, password: $('#pw-' + mode).value } });
  const steps = (r.data.steps || [r.data.error || 'Error']).map((s, i) => (i + 1) + '. ' + esc(s)).join('\n');
  show(mode, r.data.ok ? 'good' : 'warn', r.data.ok ? 'LOGIN OK' : 'REFUSED', 'What the server did', `<pre>${steps}</pre>`,
       r.data.ok ? 'The server never needs to show or compare your real password in the open.' : 'Wrong email or password.');
}

/* ---------- Scenes 2, 5, 6: leak ---------- */
async function doLeak(mode) {
  const r = await api('/' + mode + '/leak');
  if (r.status !== 200) { show(mode, 'warn', 'ERROR', 'Leak', `<pre>${esc(r.data.error || 'Error')}</pre>`, ''); return; }
  const rows = r.data.rows, counts = {};
  rows.forEach(x => counts[x.password] = (counts[x.password] || 0) + 1);
  const dupNames = [];
  const body = '<table><tr><th>Name</th><th>Saved in database</th></tr>' + rows.map(x => {
    const dup = mode === 'sha' && counts[x.password] > 1;
    if (dup) dupNames.push(x.name);
    const cell = mode === 'plain' ? `<span class="plainpw">${esc(x.password)}</span>` : mode === 'salted' ? bcryptParts(x.password) : esc(x.password);
    return `<tr class="${dup ? 'dup' : ''}"><td>${esc(x.name)}</td><td class="pw">${cell}</td></tr>`;
  }).join('') + '</table>';
  let legend = '', stamp, cls, verdict;
  if (mode === 'plain') { stamp = 'READABLE'; cls = 'bad'; verdict = 'The hacker can read every password. Nothing to crack.'; }
  else if (mode === 'sha') {
    stamp = dupNames.length ? 'SAME HASH' : 'HASHED'; cls = dupNames.length ? 'bad' : 'warn';
    verdict = dupNames.length ? dupNames.join(' and ') + ' use the same password, so their hashes are identical.' : 'Hashed, but equal passwords would still give equal hashes.';
  } else {
    stamp = 'ALL DIFFERENT'; cls = 'good'; verdict = 'Even equal passwords look different, because each user has a different salt.';
    legend = '<p class="legend"><span class="a">algorithm + cost</span> then <span class="s">22 characters of salt</span> then <span class="h">31 characters of hash</span></p>';
  }
  show(mode, cls, stamp, 'What the hacker sees in the leaked database', body + legend, verdict);
}

/* ---------- Scenes 5 and 6: attack ---------- */
async function doAttack(mode) {
  show(mode, 'warn', 'WORKING', 'Hacker is guessing…', '<pre>Trying a list of common passwords. This can take a few seconds on Server 3.</pre>', '');
  const r = await api('/' + mode + '/attack', { method: 'POST' });
  if (r.status !== 200) { show(mode, 'warn', 'ERROR', 'Attack', `<pre>${esc(r.data.error || 'Error')}</pre>`, ''); return; }
  const d = r.data, total = d.cracked.length + d.safe.length;
  let body = `<pre>Method: ${esc(d.method)}\nHash operations: ${d.hash_operations}\nTime: ${d.time_ms} ms</pre><table><tr><th>Name</th><th>Result</th></tr>` +
    d.cracked.map(x => `<tr><td>${esc(x.name)}</td><td class="pw plainpw">cracked: ${esc(x.password)}</td></tr>`).join('') +
    d.safe.map(n => `<tr><td>${esc(n)}</td><td class="pw h">not found in the list</td></tr>`).join('') + '</table>';
  let cls, stamp, verdict;
  if (mode === 'plain') { cls = 'bad'; stamp = 'NO EFFORT'; verdict = 'Plain text needs no cracking at all.'; }
  else if (mode === 'sha') { cls = 'bad'; stamp = d.cracked.length + ' / ' + total + ' CRACKED'; verdict = 'The list was hashed once and matched against everyone. Equal passwords fall together.'; }
  else {
    cls = 'warn'; stamp = d.cracked.length + ' / ' + total + ' CRACKED';
    verdict = 'Salt removes the shortcut and bcrypt makes each guess slow. But a very weak password can still be guessed. Strong passwords survive.';
  }
  show(mode, cls, stamp, 'Hacker result', body, verdict);
}

$('#reset').addEventListener('click', async () => { await api('/reset', { method: 'POST' }); $('#regOut').innerHTML = ''; LANES.forEach(L => show(L.mode, '', '', 'Nothing yet', '', '')); });
document.addEventListener('click', e => {
  const b = e.target.closest('[data-act]'); if (!b) return;
  const m = b.dataset.mode;
  if (b.dataset.act === 'login') doLogin(m); else if (b.dataset.act === 'leak') doLeak(m); else doAttack(m);
});
hashNow();
</script>
@endverbatim
</body>
</html>
