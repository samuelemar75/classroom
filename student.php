<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Classroom — Esercitazione</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#08090d;--panel:#0f1117;--panel2:#141822;--border:#1c2030;
  --gold:#f5c842;--gold2:#ffaa00;--red:#ff3b5c;--cyan:#00d4ff;
  --green:#39e85a;--purple:#b06dff;--text:#e8ecf5;--muted:#4a5068;--code:#0a0b10;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}

body::after{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");pointer-events:none;z-index:9999;opacity:.5}

/* ANNOUNCE */
#annBar{background:linear-gradient(90deg,rgba(245,200,66,.15),rgba(255,124,53,.1));border-bottom:1px solid rgba(245,200,66,.3);padding:.65rem 1.5rem;font-weight:600;font-size:.9rem;color:var(--gold);display:none;text-align:center;animation:slideIn .4s ease}
@keyframes slideIn{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}

/* SCORE STRIP */
.score-strip{background:var(--panel);border-bottom:1px solid var(--border);padding:.65rem 1.5rem;display:flex;gap:1.2rem;align-items:center;flex-wrap:wrap;position:sticky;top:0;z-index:100;backdrop-filter:blur(20px)}
.ss-title{font-family:'JetBrains Mono',monospace;font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:.12em;white-space:nowrap}
.ss-teams{display:flex;gap:1rem;flex-wrap:wrap;flex:1}
.ss-pill{display:flex;align-items:center;gap:.45rem;font-size:.85rem;font-weight:700}
.ss-num{font-family:'Bebas Neue',sans-serif;font-size:1.25rem;color:var(--gold)}
.live-dot{width:7px;height:7px;border-radius:50%;background:var(--red);animation:blink 1.2s infinite;flex-shrink:0}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.2}}

/* HERO */
.hero{position:relative;overflow:hidden;padding:3rem 2rem 2rem;text-align:center;border-bottom:1px solid var(--border)}
.hero-glow{position:absolute;top:-80px;left:50%;transform:translateX(-50%);width:700px;height:350px;background:radial-gradient(ellipse,rgba(245,200,66,.09) 0%,transparent 70%);pointer-events:none}
.hero-eye{font-family:'JetBrains Mono',monospace;font-size:.67rem;color:var(--gold);letter-spacing:.22em;text-transform:uppercase;margin-bottom:.6rem}
.hero h1{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.5rem,8vw,5.5rem);line-height:.9;letter-spacing:.03em;background:linear-gradient(135deg,#fff 30%,var(--gold) 70%,var(--gold2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:.4rem}
.hero-sub{font-size:.9rem;color:var(--muted)}

/* MAIN */
.main{max-width:880px;margin:0 auto;padding:2rem 1.5rem 4rem}

/* LOCKED */
.locked-ph{background:var(--panel);border:2px dashed var(--border);border-radius:10px;padding:2.5rem;text-align:center;color:var(--muted);margin-bottom:1.5rem}
.locked-ph .lk-icon{font-size:2rem;margin-bottom:.5rem}
.locked-ph p{font-size:.82rem;font-family:'JetBrains Mono',monospace}

/* EXERCISE CARD */
.ex-card{background:var(--panel);border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:1.5rem;animation:fadeUp .5s ease}
@keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}

.ex-head{display:flex;align-items:center;gap:1rem;padding:1rem 1.5rem;border-bottom:1px solid var(--border);background:rgba(255,255,255,.02);flex-wrap:wrap}
.ex-title-s{font-weight:700;font-size:1.05rem;flex:1}
.diff-badge{font-family:'JetBrains Mono',monospace;font-size:.62rem;padding:.18rem .5rem;border-radius:3px;text-transform:uppercase;letter-spacing:.1em}
.db-easy  {background:rgba(57,232,90,.12);color:var(--green);border:1px solid rgba(57,232,90,.28)}
.db-medium{background:rgba(245,200,66,.1);color:var(--gold);border:1px solid rgba(245,200,66,.22)}
.db-hard  {background:rgba(176,109,255,.1);color:var(--purple);border:1px solid rgba(176,109,255,.22)}
.db-boss  {background:rgba(255,59,92,.1);color:var(--red);border:1px solid rgba(255,59,92,.22)}
.pts-badge{font-family:'Bebas Neue',sans-serif;font-size:1rem;color:var(--gold)}

/* TIMER BAR */
.timer-bar{background:rgba(0,0,0,.4);border-bottom:1px solid var(--border);padding:.65rem 1.5rem;display:flex;align-items:center;gap:1rem}
.t-num{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;color:var(--gold);min-width:78px;letter-spacing:.04em;line-height:1;transition:color .3s}
.t-num.warn{color:#ffcc00}
.t-num.crit{color:var(--red);animation:pulse .4s infinite alternate}
@keyframes pulse{from{opacity:1}to{opacity:.3}}
.t-track{flex:1;height:8px;background:var(--border);border-radius:9px;overflow:hidden}
.t-fill{height:100%;border-radius:9px;background:linear-gradient(90deg,var(--gold),var(--cyan));transition:width 1s linear,background .5s}
.t-fill.warn{background:linear-gradient(90deg,#ffcc00,#ff7c35)}
.t-fill.crit{background:var(--red)}
.t-lbl{font-family:'JetBrains Mono',monospace;font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:.1em}

/* BODY */
.ex-body{padding:1.5rem}

/* THEORY */
.theory{background:linear-gradient(135deg,rgba(0,212,255,.05),rgba(176,109,255,.05));border:1px solid rgba(0,212,255,.14);border-radius:8px;padding:1.1rem 1.3rem;margin-bottom:1.4rem}
.theory-lbl{font-family:'JetBrains Mono',monospace;font-size:.62rem;color:var(--cyan);text-transform:uppercase;letter-spacing:.15em;margin-bottom:.7rem}
.theory-lbl::before{content:'⚡ '}
.theory-body{font-size:.88rem;line-height:1.75;color:#c5cde0}

code{font-family:'JetBrains Mono',monospace;font-size:.82em;background:rgba(255,255,255,.08);padding:.12rem .38rem;border-radius:3px;color:#a8c4ff}

/* DESCRIPTION */
.desc{font-size:.92rem;line-height:1.7;margin-bottom:1.2rem}

/* TASKS */
.task-box{background:var(--panel2);border:2px dashed rgba(245,200,66,.22);border-radius:8px;padding:1.1rem 1.3rem;margin-bottom:1.2rem}
.task-lbl{font-family:'Bebas Neue',sans-serif;font-size:.95rem;letter-spacing:.1em;color:var(--gold);margin-bottom:.6rem}
.task-list{list-style:none}
.task-list li{padding:.35rem 0 .35rem 1.3rem;position:relative;font-size:.87rem;line-height:1.65;color:#c0c8dd}
.task-list li::before{content:'→';position:absolute;left:0;color:var(--gold2)}

/* CODE BLOCK */
.code-wrap{background:var(--code);border:1px solid var(--border);border-radius:8px;overflow:hidden;margin:1rem 0}
.code-top{display:flex;align-items:center;justify-content:space-between;padding:.45rem 1rem;border-bottom:1px solid var(--border);background:rgba(255,255,255,.02)}
.code-dots{display:flex;gap:5px}.code-dots span{width:10px;height:10px;border-radius:50%}
.cd1{background:#ff5f57}.cd2{background:#febc2e}.cd3{background:#28c840}
.code-fname{font-family:'JetBrains Mono',monospace;font-size:.68rem;color:var(--muted)}
pre{padding:1.2rem;font-family:'JetBrains Mono',monospace;font-size:.79rem;line-height:1.9;overflow-x:auto;tab-size:4;white-space:pre}

/* LINKS */
.links-box{display:flex;gap:.6rem;flex-wrap:wrap;margin:1rem 0}
.link-pill{display:inline-flex;align-items:center;gap:.4rem;font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--cyan);background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);padding:.3rem .7rem;border-radius:5px;text-decoration:none;transition:all .2s}
.link-pill:hover{background:rgba(0,212,255,.18);transform:translateY(-1px)}
.link-pill::before{content:'🔗'}

/* SOLUTION */
.sol-locked{border:1px solid var(--border);border-radius:8px;padding:1.1rem;text-align:center;color:var(--muted);font-family:'JetBrains Mono',monospace;font-size:.76rem;margin-top:1rem;background:rgba(0,0,0,.2)}
.sol-locked::before{content:'🔐  '}
.sol-panel{border:1px solid rgba(255,59,92,.22);border-radius:8px;overflow:hidden;margin-top:1rem;animation:fadeUp .4s ease}
.sol-head{background:rgba(255,59,92,.09);border-bottom:1px solid rgba(255,59,92,.18);padding:.55rem 1.2rem;font-family:'JetBrains Mono',monospace;font-size:.66rem;color:var(--red);text-transform:uppercase;letter-spacing:.15em}
.sol-head::before{content:'✓  '}
.sol-body{padding:1.2rem}
.sol-note{margin-top:.8rem;padding:.75rem 1rem;background:rgba(176,109,255,.07);border-left:2px solid var(--purple);border-radius:0 6px 6px 0;font-size:.83rem;line-height:1.7;color:#c4b8e8}

/* WAIT */
#waitScreen{position:fixed;inset:0;background:var(--bg);z-index:500;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem}
.wait-spin{width:48px;height:48px;border:3px solid var(--border);border-top-color:var(--gold);border-radius:50%;animation:spin .8s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.wait-t{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;letter-spacing:.06em;background:linear-gradient(135deg,#fff,var(--gold));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.wait-s{color:var(--muted);font-size:.82rem;font-family:'JetBrains Mono',monospace}

/* CLASS / LANG BADGES */
.ex-meta-badges{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.8rem}
.badge-lang{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:.62rem;padding:.15rem .45rem;border-radius:3px;background:rgba(0,212,255,.1);color:var(--cyan);border:1px solid rgba(0,212,255,.2);text-transform:uppercase;letter-spacing:.08em}
.badge-class{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:.62rem;padding:.15rem .45rem;border-radius:3px;background:rgba(245,200,66,.08);color:var(--gold);border:1px solid rgba(245,200,66,.18);text-transform:uppercase;letter-spacing:.08em}
</style>
</head>
<body>

<div id="waitScreen">
  <div class="wait-spin"></div>
  <div class="wait-t">CLASSROOM</div>
  <div class="wait-s">Connessione in corso...</div>
</div>

<div id="annBar"></div>

<div class="score-strip">
  <div class="ss-title">🏆 Live</div>
  <div class="ss-teams" id="ssTeams">—</div>
  <div style="display:flex;align-items:center;gap:.4rem">
    <span class="live-dot"></span>
    <span style="font-family:'JetBrains Mono',monospace;font-size:.6rem;color:var(--muted)">live</span>
  </div>
</div>

<div class="hero">
  <div class="hero-glow"></div>
  <div class="hero-eye" id="heroEye">Esercitazione</div>
  <h1 id="heroTitle">CLASSROOM</h1>
  <p class="hero-sub" id="heroSub">In attesa del professore...</p>
</div>

<div class="main" id="mainContent">
  <div class="locked-ph">
    <div class="lk-icon">🔒</div>
    <p>In attesa che il professore sblocchi il primo esercizio</p>
  </div>
</div>

<script>
let data = null;
let countdowns = {};

// ── Chiave di confronto leggera: non include timer_end (cambia ogni secondo lato server)
function stateKey(d) {
  if (!d) return '';
  const ex = (d.exercises||[]).map(e => `${e.id}:${e.unlocked?1:0}:${e.solution_visible?1:0}:${e.timer_end||0}`).join('|');
  const teams = (d.state?.teams||[]).map(t => `${t.name}:${t.score}`).join('|');
  const ann = d.state?.announcement || '';
  return ex + '§' + teams + '§' + ann;
}

async function init() {
  await poll();
  document.getElementById('waitScreen').style.display = 'none';
  setInterval(poll, 2000);
}

async function poll() {
  try {
    const r     = await fetch('api.php?action=get_all&t=' + Date.now());
    const fresh = await r.json();
    const oldKey = stateKey(data);
    const newKey = stateKey(fresh);
    data = fresh;
    if (oldKey !== newKey) render();
  } catch {}
}

function render() {
  if (!data) return;
  renderAnnouncement();
  renderScoreStrip();
  renderExercises();
}

// ── Announcement — aggiorna solo il testo, niente ricostruzione DOM ────────
function renderAnnouncement() {
  const bar = document.getElementById('annBar');
  const txt = data.state?.announcement || '';
  if (bar.dataset.last !== txt) {
    bar.textContent    = txt ? '📢  ' + txt : '';
    bar.style.display  = txt ? 'block' : 'none';
    bar.dataset.last   = txt;
  }
}

// ── Score strip — aggiorna solo se i punteggi sono cambiati ───────────────
function renderScoreStrip() {
  const teams = data.state?.teams || [];
  const max   = Math.max(...teams.map(t=>t.score), 1);
  const html  = teams.map(t => `
    <div class="ss-pill">
      <span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:${t.color}"></span>
      <span>${t.name}</span>
      <span class="ss-num" style="color:${t.color}">${t.score}</span>
      ${t.score>0&&t.score===max?'<span>👑</span>':''}
    </div>`).join('');
  const el = document.getElementById('ssTeams');
  if (el.dataset.last !== html) { el.innerHTML = el.dataset.last = html; }
}

// ── Exercises — differenziale: aggiunge/rimuove/aggiorna solo il necessario
const DIFF     = { easy:'🟢 Facile', medium:'🟡 Medio', hard:'🟣 Difficile', boss:'🔴 Boss' };
const DB_CLASS = { easy:'db-easy', medium:'db-medium', hard:'db-hard', boss:'db-boss' };

function renderExercises() {
  const exs      = data.exercises || [];
  const unlocked = exs.filter(e => e.unlocked);
  const main     = document.getElementById('mainContent');

  document.getElementById('heroSub').textContent =
    unlocked.length ? `${unlocked.length} esercizi${unlocked.length===1?'o':''} aperti` : 'In attesa del professore...';

  // Nessun esercizio aperto
  if (!unlocked.length) {
    if (!document.getElementById('empty-ph')) {
      main.innerHTML = '<div class="locked-ph" id="empty-ph"><div class="lk-icon">🔒</div><p>In attesa che il professore sblocchi il primo esercizio</p></div>';
    }
    return;
  }

  // Rimuovi placeholder vuoto se c'era
  const emptyPh = document.getElementById('empty-ph');
  if (emptyPh) emptyPh.remove();

  // Per ogni esercizio sbloccato: aggiorna o crea la card
  unlocked.forEach(ex => {
    const existing = document.getElementById('card-' + ex.id);
    if (!existing) {
      // Nuova card: inserisci prima del placeholder "prossimo bloccato"
      const lockPh = document.getElementById('next-locked-ph');
      const card   = buildCard(ex);
      if (lockPh) main.insertBefore(card, lockPh);
      else        main.appendChild(card);
    } else {
      // Card già presente: aggiorna solo i pezzi dinamici
      patchCard(existing, ex);
    }
  });

  // Rimuovi card di esercizi che non sono più sbloccati
  main.querySelectorAll('.ex-card').forEach(card => {
    const id = card.id.replace('card-', '');
    if (!unlocked.find(e => e.id === id)) card.remove();
  });

  // Placeholder "prossimo bloccato"
  const hasMore = exs.some(e => !e.unlocked);
  let lockPh = document.getElementById('next-locked-ph');
  if (hasMore && !lockPh) {
    lockPh = document.createElement('div');
    lockPh.id        = 'next-locked-ph';
    lockPh.className = 'locked-ph';
    lockPh.innerHTML = '<div class="lk-icon">🔒</div><p>Il prossimo esercizio sarà sbloccato dal professore</p>';
    main.appendChild(lockPh);
  } else if (!hasMore && lockPh) {
    lockPh.remove();
  }
}

// ── Aggiorna i soli elementi dinamici di una card già nel DOM ─────────────
function patchCard(card, ex) {
  // Soluzione: appare/scompare senza toccare il resto della card
  const hasSol  = ex.solution_visible && (ex.solution_code || ex.solution_note);
  const solEl   = card.querySelector('.sol-panel');
  const lockEl  = card.querySelector('.sol-locked');

  if (hasSol && !solEl) {
    // Aggiungi soluzione
    const body = card.querySelector('.ex-body');
    if (lockEl) lockEl.remove();
    const div = document.createElement('div');
    div.innerHTML = buildSolutionHTML(ex);
    body.appendChild(div.firstElementChild);
  } else if (!hasSol && solEl) {
    // Rimuovi soluzione, aggiungi locked
    solEl.remove();
    if (!lockEl) {
      const body = card.querySelector('.ex-body');
      const d = document.createElement('div');
      d.className = 'sol-locked';
      d.textContent = 'Soluzione non ancora disponibile — in attesa del professore';
      body.appendChild(d);
    }
  }

  // Timer: aggiorna timer_end se cambia (il countdown locale continua da solo)
  const rem = ex.timer_end ? Math.max(0, ex.timer_end - Math.floor(Date.now()/1000)) : null;
  const run = rem !== null && rem > 0;
  const tn  = card.querySelector('.t-num');

  if (ex.timer_end !== null && !card.querySelector('.timer-bar')) {
    // Timer appena avviato: inserisci la barra dopo l'header
    const tb  = buildTimerBar(ex, rem, run);
    const head = card.querySelector('.ex-head');
    head.insertAdjacentElement('afterend', tb);
    if (run) startCountdown(ex.id, rem, ex.duration);
  } else if (ex.timer_end === null && card.querySelector('.timer-bar')) {
    // Timer fermato
    card.querySelector('.timer-bar').remove();
    if (countdowns[ex.id]) { clearInterval(countdowns[ex.id]); delete countdowns[ex.id]; }
  } else if (run && !countdowns[ex.id] && tn) {
    // Timer in corso ma countdown locale non attivo (es. dopo un reload)
    startCountdown(ex.id, rem, ex.duration);
  }
}

// ── Timer bar element ─────────────────────────────────────────────────────
function buildTimerBar(ex, rem, run) {
  const pct = run && ex.duration ? (rem / ex.duration * 100) : 0;
  const cls = !run||pct<=15 ? 'crit' : pct<=35 ? 'warn' : '';
  const tb  = document.createElement('div');
  tb.className = 'timer-bar';
  tb.innerHTML = `
    <div><div class="t-lbl">Tempo rimasto</div>
    <div class="t-num ${cls}" id="tn-${ex.id}">${run ? fmt(rem) : 'TIME!'}</div></div>
    <div class="t-track"><div class="t-fill ${cls}" id="tf-${ex.id}" style="width:${pct}%"></div></div>`;
  return tb;
}

// ── Solution HTML ─────────────────────────────────────────────────────────
function buildSolutionHTML(ex) {
  return `<div class="sol-panel">
    <div class="sol-head">Soluzione</div>
    <div class="sol-body">
      ${ex.solution_code ? `<div class="code-wrap">
        <div class="code-top">
          <div class="code-dots"><span class="cd1"></span><span class="cd2"></span><span class="cd3"></span></div>
          <div class="code-fname">soluzione</div>
        </div>
        <pre>${escHtml(ex.solution_code)}</pre>
      </div>` : ''}
      ${ex.solution_note ? `<div class="sol-note">💡 ${ex.solution_note}</div>` : ''}
    </div>
  </div>`;
}

// ── Costruisce una card da zero (solo per nuovi esercizi) ─────────────────
function buildCard(ex) {
  const rem  = ex.timer_end ? Math.max(0, ex.timer_end - Math.floor(Date.now()/1000)) : null;
  const run  = rem !== null && rem > 0;
  const card = document.createElement('div');
  card.className = 'ex-card';
  card.id = 'card-' + ex.id;

  // Header (statico per tutta la vita della card)
  const head = document.createElement('div');
  head.className = 'ex-head';
  head.innerHTML = `
    <span class="diff-badge ${DB_CLASS[ex.difficulty]||'db-easy'}">${DIFF[ex.difficulty]||ex.difficulty}</span>
    <span class="ex-title-s">${ex.title}</span>
    <span class="pts-badge">🏆 ${ex.points} pts</span>`;
  card.appendChild(head);

  // Badge classe + linguaggi (statici)
  if (ex.classe || (ex.linguaggio && ex.linguaggio.length)) {
    const meta = document.createElement('div');
    meta.className = 'ex-meta-badges';
    meta.style.padding = '0 1.5rem .2rem';
    const classLabels = { classe3:'Classe 3', classe4:'Classe 4', classe5:'Classe 5' };
    if (ex.classe) meta.innerHTML += `<span class="badge-class">📚 ${classLabels[ex.classe]||ex.classe}</span>`;
    (ex.linguaggio||[]).forEach(l => { meta.innerHTML += `<span class="badge-lang">${l}</span>`; });
    card.appendChild(meta);
  }

  // Timer bar (dinamica — esiste solo se il timer è stato avviato)
  if (ex.timer_end !== null) {
    card.appendChild(buildTimerBar(ex, rem, run));
    if (run) startCountdown(ex.id, rem, ex.duration);
  }

  // Body (statico: teoria, descrizione, task, codice, link)
  const body = document.createElement('div');
  body.className = 'ex-body';

  if (ex.theory)
    body.innerHTML += `<div class="theory"><div class="theory-lbl">Teoria Flash</div><div class="theory-body">${ex.theory}</div></div>`;

  if (ex.description)
    body.innerHTML += `<div class="desc">${ex.description}</div>`;

  if (ex.tasks?.length)
    body.innerHTML += `<div class="task-box"><div class="task-lbl">🎯 COSA DEVI FARE</div>
      <ul class="task-list">${ex.tasks.map(t=>`<li>${t}</li>`).join('')}</ul></div>`;

  (ex.code_blocks||[]).forEach(b => {
    if (!b.code) return;
    body.innerHTML += `<div class="code-wrap">
      <div class="code-top">
        <div class="code-dots"><span class="cd1"></span><span class="cd2"></span><span class="cd3"></span></div>
        <div class="code-fname">${escHtml(b.filename||'codice')}</div>
      </div>
      <pre>${escHtml(b.code)}</pre></div>`;
  });

  const linksHtml = (ex.links||[]).filter(l=>l.url)
    .map(l=>`<a class="link-pill" href="${escHtml(l.url)}" target="_blank" rel="noopener">&nbsp;${escHtml(l.label||l.url)}</a>`).join('');
  if (linksHtml) body.innerHTML += `<div class="links-box">${linksHtml}</div>`;

  // Soluzione (dinamica — cambia quando il teacher la sblocca)
  if (ex.solution_visible && (ex.solution_code || ex.solution_note)) {
    body.innerHTML += buildSolutionHTML(ex);
  } else {
    const d = document.createElement('div');
    d.className = 'sol-locked';
    d.textContent = 'Soluzione non ancora disponibile — in attesa del professore';
    body.appendChild(d);
  }

  card.appendChild(body);
  return card;
}

// ── Timer ──────────────────────────────────────────────────────────────────
function fmt(s){ return String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0'); }

function startCountdown(id, initRem, duration) {
  if (countdowns[id]) clearInterval(countdowns[id]);
  let r = initRem;
  countdowns[id] = setInterval(() => {
    r--;
    const tn = document.getElementById('tn-' + id);
    const tf = document.getElementById('tf-' + id);
    if (!tn) { clearInterval(countdowns[id]); return; }
    if (r <= 0) {
      tn.textContent = 'TIME!'; tn.className = 't-num crit';
      if (tf) { tf.style.width = '0%'; tf.className = 't-fill crit'; }
      clearInterval(countdowns[id]); return;
    }
    const pct = r / (duration || 1) * 100;
    tn.textContent = fmt(r);
    tn.className = 't-num' + (pct<=15?' crit':pct<=35?' warn':'');
    if (tf) { tf.style.width = pct + '%'; tf.className = 't-fill' + (pct<=15?' crit':pct<=35?' warn':''); }
  }, 1000);
}

function escHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

init();
</script>
</body>
</html>
