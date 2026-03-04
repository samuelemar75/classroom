<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Classroom — Pannello Insegnante</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#07090e;--panel:#0d1018;--panel2:#121620;--border:#181e2c;
  --gold:#f5c842;--red:#ff3b5c;--cyan:#00d4ff;--green:#39e85a;
  --purple:#b06dff;--orange:#ff7c35;--text:#e4e8f5;--muted:#48506a;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}

/* ── LOGIN ── */
#loginWrap{position:fixed;inset:0;background:rgba(7,9,14,0.97);display:flex;align-items:center;justify-content:center;z-index:9999;backdrop-filter:blur(10px)}
.login-box{background:var(--panel);border:1px solid var(--border);border-radius:12px;padding:2.5rem;width:340px;text-align:center}
.login-box h2{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--gold);letter-spacing:.06em;margin-bottom:.3rem}
.login-box p{color:var(--muted);font-size:.82rem;margin-bottom:1.5rem}
.l-inp{width:100%;padding:.7rem 1rem;background:var(--panel2);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:'JetBrains Mono',monospace;font-size:.9rem;margin-bottom:.8rem;outline:none;transition:border-color .2s}
.l-inp:focus{border-color:var(--gold)}
.l-btn{width:100%;padding:.75rem;background:var(--gold);color:#000;font-family:'Outfit',sans-serif;font-weight:700;font-size:.9rem;border:none;border-radius:6px;cursor:pointer;transition:background .2s}
.l-btn:hover{background:#ffe066}
.l-err{color:var(--red);font-size:.78rem;margin-top:.5rem;min-height:1rem}

/* ── TOPBAR ── */
.topbar{background:var(--panel);border-bottom:1px solid var(--border);padding:.7rem 1.5rem;display:flex;align-items:center;gap:.8rem;flex-wrap:wrap;position:sticky;top:0;z-index:200}
.tb-title{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.06em;color:var(--gold)}
.tb-badge{font-family:'JetBrains Mono',monospace;font-size:.6rem;background:rgba(255,59,92,.15);color:var(--red);border:1px solid rgba(255,59,92,.3);padding:.18rem .5rem;border-radius:3px;text-transform:uppercase;letter-spacing:.1em}
.tb-right{margin-left:auto;display:flex;align-items:center;gap:.6rem}
.sync-dot{width:7px;height:7px;border-radius:50%;background:var(--green);animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
.sync-lbl{font-family:'JetBrains Mono',monospace;font-size:.6rem;color:var(--muted)}

/* ── TABS NAV ── */
.tab-nav{display:flex;gap:0;border-bottom:1px solid var(--border);background:var(--panel);padding:0 1.5rem}
.tab-nav-btn{font-family:'Outfit',sans-serif;font-weight:700;font-size:.82rem;padding:.75rem 1.2rem;border:none;border-bottom:2px solid transparent;background:transparent;color:var(--muted);cursor:pointer;transition:all .2s;letter-spacing:.03em;margin-bottom:-1px}
.tab-nav-btn:hover{color:var(--text)}
.tab-nav-btn.active{color:var(--gold);border-bottom-color:var(--gold)}
.tab-pane{display:none;padding:1.5rem;max-width:1200px;margin:0 auto}
.tab-pane.active{display:block}

/* ── CARDS ── */
.card{background:var(--panel);border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:1.2rem}
.card:last-child{margin-bottom:0}
.card-head{padding:.8rem 1.2rem;border-bottom:1px solid var(--border);background:rgba(255,255,255,.015);display:flex;align-items:center;gap:.6rem;flex-wrap:wrap}
.card-head h3{font-family:'Bebas Neue',sans-serif;font-size:.95rem;letter-spacing:.06em}
.card-head .sub{font-size:.7rem;color:var(--muted);margin-left:auto;font-family:'JetBrains Mono',monospace}
.card-body{padding:1.2rem}

/* ── BUTTONS ── */
.btn{font-family:'Outfit',sans-serif;font-weight:700;font-size:.73rem;padding:.38rem .7rem;border:none;border-radius:5px;cursor:pointer;transition:all .15s;letter-spacing:.04em;white-space:nowrap;display:inline-flex;align-items:center;gap:.3rem}
.btn:active{transform:scale(.96)}
.btn-gold{background:var(--gold);color:#000;padding:.45rem 1rem;font-size:.8rem}
.btn-gold:hover{background:#ffe066}
.btn-ghost{background:transparent;color:var(--muted);border:1px solid var(--border)}
.btn-ghost:hover{color:var(--text);border-color:rgba(255,255,255,.2)}
.btn-danger{background:rgba(255,59,92,.12);color:var(--red);border:1px solid rgba(255,59,92,.28)}
.btn-danger:hover{background:rgba(255,59,92,.28)}
.btn-cyan{background:rgba(0,212,255,.12);color:var(--cyan);border:1px solid rgba(0,212,255,.28)}
.btn-cyan:hover{background:rgba(0,212,255,.25)}
.btn-green{background:rgba(57,232,90,.12);color:var(--green);border:1px solid rgba(57,232,90,.28)}
.btn-green:hover{background:rgba(57,232,90,.25)}
.btn-orange{background:rgba(255,124,53,.12);color:var(--orange);border:1px solid rgba(255,124,53,.28)}
.btn-orange:hover{background:rgba(255,124,53,.25)}
.btn-purple{background:rgba(176,109,255,.12);color:var(--purple);border:1px solid rgba(176,109,255,.28)}
.btn-purple:hover{background:rgba(176,109,255,.25)}
.btn-lock{background:rgba(72,80,106,.2);color:var(--muted);border:1px solid var(--border)}
.btn-lock:hover{background:rgba(72,80,106,.4);color:var(--text)}

/* ── EXERCISE CONTROL ROWS ── */
.ex-row{background:var(--panel2);border:1px solid var(--border);border-radius:8px;padding:.8rem 1rem;margin-bottom:.55rem;display:grid;grid-template-columns:auto 1fr auto auto auto auto auto auto;align-items:center;gap:.5rem;transition:border-color .2s}
.ex-row:last-child{margin-bottom:0}
.ex-row.unlocked{border-color:rgba(0,212,255,.3)}
.ex-row.sol-on{border-color:rgba(255,59,92,.3)}
.ex-row.unlocked.sol-on{border-color:rgba(245,200,66,.4)}
.ex-drag{color:var(--muted);cursor:grab;font-size:1rem;padding:0 .2rem;user-select:none}
.ex-drag:active{cursor:grabbing}
.ex-info{min-width:0}
.ex-title-t{font-weight:700;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ex-tags{display:flex;gap:3px;margin-top:3px;flex-wrap:wrap}
.tag{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:.58rem;padding:.1rem .38rem;border-radius:2px;text-transform:uppercase;letter-spacing:.1em}
.tag-on{background:rgba(57,232,90,.15);color:var(--green);border:1px solid rgba(57,232,90,.28)}
.tag-off{background:rgba(72,80,106,.15);color:var(--muted);border:1px solid var(--border)}
.tag-sol{background:rgba(255,59,92,.15);color:var(--red);border:1px solid rgba(255,59,92,.28)}
.tag-run{background:rgba(0,212,255,.12);color:var(--cyan);border:1px solid rgba(0,212,255,.22)}
.tag-diff-easy{background:rgba(57,232,90,.1);color:var(--green);border:1px solid rgba(57,232,90,.2)}
.tag-diff-medium{background:rgba(245,200,66,.1);color:var(--gold);border:1px solid rgba(245,200,66,.2)}
.tag-diff-hard{background:rgba(176,109,255,.1);color:var(--purple);border:1px solid rgba(176,109,255,.2)}
.tag-diff-boss{background:rgba(255,59,92,.1);color:var(--red);border:1px solid rgba(255,59,92,.2)}
.timer-disp{font-family:'Bebas Neue',sans-serif;font-size:1.3rem;color:var(--gold);min-width:52px;text-align:center;letter-spacing:.04em}
.timer-disp.warn{color:#ffcc00}
.timer-disp.crit{color:var(--red);animation:pulse .4s infinite alternate}
@keyframes pulse{from{opacity:1}to{opacity:.3}}

/* ── TEAM CARDS ── */
.team-card{background:var(--panel2);border:1px solid var(--border);border-radius:8px;padding:.85rem 1rem;margin-bottom:.55rem;transition:border-color .2s}
.team-card:last-child{margin-bottom:0}
.team-card.leader{border-color:rgba(245,200,66,.45)}
.team-top{display:flex;align-items:center;gap:.6rem;margin-bottom:.7rem}
.team-dot{width:13px;height:13px;border-radius:50%;flex-shrink:0;cursor:pointer;border:2px solid rgba(255,255,255,.12);transition:transform .2s}
.team-dot:hover{transform:scale(1.35)}
.team-nm{font-weight:700;font-size:.9rem;flex:1;cursor:pointer;padding:2px 5px;border-radius:3px;transition:background .15s}
.team-nm:hover{background:rgba(255,255,255,.06)}
.team-sc{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;color:var(--gold);line-height:1;min-width:60px;text-align:right}
.crown{font-size:.85rem}
.score-row{display:flex;gap:.35rem;align-items:center;margin-bottom:.5rem}
.score-inp{flex:1;background:var(--panel);border:1px solid var(--border);border-radius:5px;color:var(--text);font-family:'JetBrains Mono',monospace;font-size:.9rem;padding:.38rem .55rem;outline:none;text-align:center;transition:border-color .2s;min-width:0}
.score-inp:focus{border-color:var(--gold)}
.score-inp::placeholder{color:var(--muted);font-size:.7rem}
.sa{font-family:'Bebas Neue',sans-serif;font-size:1rem;letter-spacing:.04em;padding:.35rem .75rem;border:none;border-radius:5px;cursor:pointer;transition:all .15s;flex-shrink:0}
.sa:active{transform:scale(.95)}
.sa-p{background:rgba(57,232,90,.18);color:var(--green);border:1px solid rgba(57,232,90,.3)}
.sa-p:hover{background:rgba(57,232,90,.35)}
.sa-m{background:rgba(255,59,92,.12);color:var(--red);border:1px solid rgba(255,59,92,.22)}
.sa-m:hover{background:rgba(255,59,92,.28)}
.sa-s{background:rgba(245,200,66,.1);color:var(--gold);border:1px solid rgba(245,200,66,.22);font-size:.7rem;padding:.35rem .6rem}
.sa-s:hover{background:rgba(245,200,66,.22)}
.quick{display:flex;gap:.26rem;flex-wrap:wrap}
.qb{font-family:'JetBrains Mono',monospace;font-size:.64rem;font-weight:700;padding:.24rem .46rem;border:1px solid rgba(57,232,90,.2);background:rgba(57,232,90,.05);color:var(--green);border-radius:4px;cursor:pointer;transition:all .12s;user-select:none}
.qb:hover{background:rgba(57,232,90,.18);transform:scale(1.06)}
.qb.neg{border-color:rgba(255,59,92,.18);background:rgba(255,59,92,.04);color:var(--red)}
.qb.neg:hover{background:rgba(255,59,92,.18)}
.team-bar{height:3px;background:var(--border);border-radius:2px;margin-top:.55rem;overflow:hidden}
.team-bar-fill{height:100%;border-radius:2px;transition:width .5s ease}
.team-del{font-size:.6rem;padding:.18rem .4rem;border-radius:4px;background:transparent;color:var(--muted);border:1px solid var(--border);cursor:pointer;transition:all .15s}
.team-del:hover{background:rgba(255,59,92,.15);color:var(--red);border-color:rgba(255,59,92,.3)}

/* ── ADD TEAM ── */
.add-form{background:rgba(57,232,90,.03);border:1px dashed rgba(57,232,90,.18);border-radius:8px;padding:.85rem;display:none;margin-top:.6rem}
.add-form.open{display:block;animation:slideDown .22s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.add-row{display:flex;gap:.4rem;align-items:center}
.add-nm{flex:1;padding:.46rem .7rem;background:var(--panel2);border:1px solid var(--border);border-radius:5px;color:var(--text);font-family:'Outfit',sans-serif;font-size:.85rem;outline:none;transition:border-color .2s}
.add-nm:focus{border-color:var(--green)}
.add-col{width:38px;height:32px;border:1px solid var(--border);border-radius:5px;background:var(--panel2);cursor:pointer;padding:2px}
.btn-add-team{background:rgba(57,232,90,.1);color:var(--green);border:1px solid rgba(57,232,90,.22);width:100%;padding:.5rem;margin-top:.6rem;font-size:.8rem;border-radius:6px;cursor:pointer;font-family:'Outfit',sans-serif;font-weight:700;transition:all .2s}
.btn-add-team:hover{background:rgba(57,232,90,.22)}

/* ── EXERCISE EDITOR MODAL ── */
#editorOverlay{position:fixed;inset:0;background:rgba(7,9,14,.92);z-index:500;display:none;align-items:flex-start;justify-content:center;overflow-y:auto;padding:2rem 1rem;backdrop-filter:blur(6px)}
#editorOverlay.open{display:flex}
.editor-box{background:var(--panel);border:1px solid var(--border);border-radius:12px;padding:2rem;width:100%;max-width:720px;margin:auto}
.editor-box h3{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.06em;color:var(--gold);margin-bottom:1.5rem}
.field-label{font-size:.68rem;color:var(--muted);font-family:'JetBrains Mono',monospace;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.35rem;display:block}
.field-input,.field-textarea,.field-select{width:100%;background:var(--panel2);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:'Outfit',sans-serif;font-size:.88rem;padding:.55rem .85rem;outline:none;transition:border-color .2s;margin-bottom:1rem}
.field-input:focus,.field-textarea:focus,.field-select:focus{border-color:var(--gold)}
.field-textarea{resize:vertical;min-height:80px;font-family:'JetBrains Mono',monospace;font-size:.8rem;line-height:1.7}
.field-select{cursor:pointer}
.field-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.8rem}
.field-row-2{display:grid;grid-template-columns:1fr 1fr;gap:.8rem}
.editor-section{border-top:1px solid var(--border);padding-top:1rem;margin-top:.5rem;margin-bottom:1rem}
.editor-section-title{font-family:'Bebas Neue',sans-serif;font-size:.85rem;letter-spacing:.06em;color:var(--muted);margin-bottom:.8rem}

/* Dynamic list items (tasks/links/code blocks) */
.dyn-list{display:flex;flex-direction:column;gap:.4rem;margin-bottom:.6rem}
.dyn-item{display:flex;gap:.4rem;align-items:flex-start}
.dyn-inp{flex:1;background:var(--panel2);border:1px solid var(--border);border-radius:5px;color:var(--text);font-family:'JetBrains Mono',monospace;font-size:.8rem;padding:.4rem .65rem;outline:none;transition:border-color .2s}
.dyn-inp:focus{border-color:var(--gold)}
.dyn-del{background:rgba(255,59,92,.1);color:var(--red);border:1px solid rgba(255,59,92,.22);border-radius:4px;padding:.28rem .5rem;cursor:pointer;font-size:.75rem;font-family:'Outfit',sans-serif;font-weight:700;transition:all .15s;flex-shrink:0}
.dyn-del:hover{background:rgba(255,59,92,.25)}
.btn-dyn-add{background:rgba(0,212,255,.08);color:var(--cyan);border:1px solid rgba(0,212,255,.2);border-radius:5px;padding:.35rem .8rem;cursor:pointer;font-size:.75rem;font-family:'Outfit',sans-serif;font-weight:700;transition:all .15s}
.btn-dyn-add:hover{background:rgba(0,212,255,.18)}
.code-block-item{background:var(--panel2);border:1px solid var(--border);border-radius:6px;padding:.8rem;margin-bottom:.5rem}
.cb-row{display:flex;gap:.4rem;margin-bottom:.4rem}

/* ── EDIT TEAM OVERLAY ── */
#editTeamOverlay{position:fixed;inset:0;background:rgba(7,9,14,.9);z-index:600;display:none;align-items:center;justify-content:center;backdrop-filter:blur(6px)}
#editTeamOverlay.open{display:flex}
.edit-box{background:var(--panel);border:1px solid var(--border);border-radius:10px;padding:1.8rem;width:340px}
.edit-box h3{font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:.06em;color:var(--gold);margin-bottom:1.2rem}
.presets{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.8rem}
.preset{width:24px;height:24px;border-radius:50%;cursor:pointer;border:2px solid transparent;transition:all .15s}
.preset:hover{transform:scale(1.25);border-color:rgba(255,255,255,.35)}
.color-row{display:flex;align-items:center;gap:.8rem;margin-bottom:1.3rem}
.color-preview{width:34px;height:34px;border-radius:50%;border:2px solid rgba(255,255,255,.12);flex-shrink:0}
.color-picker{width:100%;height:34px;border:1px solid var(--border);border-radius:6px;background:var(--panel2);cursor:pointer;padding:2px}
.edit-btns{display:flex;gap:.5rem}

/* ── ANNOUNCE ── */
.announce-inp{width:100%;padding:.6rem .9rem;background:var(--panel2);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:'Outfit',sans-serif;font-size:.84rem;outline:none;resize:none;transition:border-color .2s}
.announce-inp:focus{border-color:var(--gold)}

/* ── NOTIFY ── */
#notify{position:fixed;bottom:1.5rem;right:1.5rem;background:var(--panel);border:1px solid var(--green);color:var(--green);font-family:'JetBrains Mono',monospace;font-size:.75rem;padding:.5rem 1rem;border-radius:6px;opacity:0;transition:opacity .25s;pointer-events:none;z-index:9998;max-width:300px}
#notify.show{opacity:1}
#notify.err{border-color:var(--red);color:var(--red)}

/* drag-over highlight */
.ex-row.drag-over{border-color:var(--gold);background:rgba(245,200,66,.05)}

/* ── IMPORT / DROP ZONE ── */
#dropZone{border:2px dashed rgba(0,212,255,.25);border-radius:10px;padding:2.5rem;text-align:center;cursor:pointer;transition:all .25s;background:rgba(0,212,255,.03);position:relative}
#dropZone:hover,#dropZone.drag-active{border-color:var(--cyan);background:rgba(0,212,255,.08)}
#dropZone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
#dropIcon{font-size:2.5rem;margin-bottom:.5rem;transition:transform .2s}
#dropZone:hover #dropIcon,#dropZone.drag-active #dropIcon{transform:scale(1.15)}
#dropTitle{font-weight:700;font-size:.95rem;margin-bottom:.25rem}
#dropSub{font-size:.78rem;color:var(--muted);font-family:'JetBrains Mono',monospace}

#importPreview{display:none;margin-top:1rem}
#previewHeader{display:flex;align-items:center;justify-content:space-between;margin-bottom:.6rem}
#previewFilename{font-family:'JetBrains Mono',monospace;font-size:.78rem;color:var(--cyan)}
#previewHeader button{font-size:.7rem;padding:.2rem .5rem;background:transparent;color:var(--muted);border:1px solid var(--border);border-radius:4px;cursor:pointer;transition:all .15s}
#previewHeader button:hover{color:var(--red);border-color:rgba(255,59,92,.3)}
.preview-item{display:flex;align-items:center;gap:.6rem;padding:.5rem .7rem;background:var(--panel2);border:1px solid var(--border);border-radius:6px;margin-bottom:.35rem;font-size:.83rem}
.preview-item:last-child{margin-bottom:0}
.pi-diff{font-family:'JetBrains Mono',monospace;font-size:.6rem;padding:.1rem .38rem;border-radius:2px;text-transform:uppercase;letter-spacing:.08em;flex-shrink:0}
.pi-title{flex:1;font-weight:600}
.pi-pts{font-family:'Bebas Neue',sans-serif;font-size:.95rem;color:var(--gold);flex-shrink:0}
.pi-warn{color:var(--orange);font-size:.7rem;font-family:'JetBrains Mono',monospace}

#importOptions{display:none;margin-top:1.2rem}
.mode-opt{display:flex;gap:0;cursor:pointer}
.mode-opt input{display:none}
.mode-box{display:block;padding:.75rem 1rem;background:var(--panel2);border:1px solid var(--border);border-radius:8px;transition:all .2s;min-width:200px}
.mode-opt input:checked + .mode-box{border-color:var(--gold);background:rgba(245,200,66,.07)}
.mode-title{display:block;font-weight:700;font-size:.85rem;margin-bottom:.25rem}
.mode-desc{display:block;font-size:.75rem;color:var(--muted);line-height:1.5}

#importResult{margin-top:1rem;display:none;padding:.8rem 1.1rem;border-radius:7px;font-family:'JetBrains Mono',monospace;font-size:.8rem;line-height:1.6}
#importResult.ok{background:rgba(57,232,90,.08);border:1px solid rgba(57,232,90,.25);color:var(--green)}
#importResult.err{background:rgba(255,59,92,.08);border:1px solid rgba(255,59,92,.25);color:var(--red)}

/* ── FILTER BAR ── */
.filter-bar{display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;margin-bottom:1rem;padding:.8rem 1rem;background:var(--panel);border:1px solid var(--border);border-radius:8px}
.filter-bar label{font-family:'JetBrains Mono',monospace;font-size:.65rem;color:var(--muted);text-transform:uppercase;letter-spacing:.1em;white-space:nowrap}
.filter-sel{background:var(--panel2);border:1px solid var(--border);border-radius:5px;color:var(--text);font-family:'Outfit',sans-serif;font-size:.8rem;padding:.32rem .6rem;outline:none;cursor:pointer;transition:border-color .2s}
.filter-sel:focus{border-color:var(--gold)}
.filter-reset{font-size:.7rem;padding:.3rem .6rem;background:transparent;color:var(--muted);border:1px solid var(--border);border-radius:4px;cursor:pointer;transition:all .15s;font-family:'Outfit',sans-serif;font-weight:600}
.filter-reset:hover{color:var(--text);border-color:rgba(255,255,255,.2)}
.filter-count{margin-left:auto;font-family:'JetBrains Mono',monospace;font-size:.65rem;color:var(--muted)}

/* ── LANGUAGE / CLASS BADGES ── */
.lang-badge{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:.58rem;padding:.1rem .38rem;border-radius:2px;text-transform:uppercase;letter-spacing:.08em;background:rgba(0,212,255,.1);color:var(--cyan);border:1px solid rgba(0,212,255,.22)}
.class-badge{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:.58rem;padding:.1rem .38rem;border-radius:2px;text-transform:uppercase;letter-spacing:.08em;background:rgba(245,200,66,.1);color:var(--gold);border:1px solid rgba(245,200,66,.22)}

/* ── LANG CHECKBOXES in editor ── */
.lang-checks{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem}
.lang-check{cursor:pointer}
.lang-check input{display:none}
.lang-chip{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:.7rem;padding:.28rem .65rem;border-radius:4px;background:var(--panel2);border:1px solid var(--border);color:var(--muted);transition:all .18s;user-select:none}
.lang-check input:checked + .lang-chip{background:rgba(0,212,255,.12);color:var(--cyan);border-color:rgba(0,212,255,.35)}

/* import classe select */
.import-classe-row{margin-top:.8rem;display:flex;align-items:center;gap:.8rem}
.import-classe-row label{font-family:'JetBrains Mono',monospace;font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:.1em}

/* ── DEBUG PANEL ── */
#debugOutput{display:none;margin-top:1rem;background:var(--code,#0a0b10);border:1px solid var(--border);border-radius:8px;overflow:hidden}
#debugOutput .debug-head{padding:.5rem 1rem;border-bottom:1px solid var(--border);font-family:'JetBrains Mono',monospace;font-size:.65rem;color:var(--muted);text-transform:uppercase;letter-spacing:.1em;display:flex;justify-content:space-between;align-items:center}
#debugOutput .debug-head button{background:transparent;border:none;color:var(--muted);cursor:pointer;font-size:.8rem}
#debugOutput .debug-head button:hover{color:var(--text)}
.debug-grid{padding:1rem;display:grid;grid-template-columns:1fr 1fr;gap:.4rem}
@media(max-width:700px){.debug-grid{grid-template-columns:1fr}}
.debug-row{display:flex;flex-direction:column;padding:.45rem .6rem;background:rgba(255,255,255,.025);border-radius:5px;border:1px solid var(--border)}
.debug-row.ok {border-color:rgba(57,232,90,.25);background:rgba(57,232,90,.04)}
.debug-row.err{border-color:rgba(255,59,92,.3);background:rgba(255,59,92,.06)}
.debug-row.warn{border-color:rgba(245,200,66,.25);background:rgba(245,200,66,.04)}
.debug-key{font-family:'JetBrains Mono',monospace;font-size:.62rem;color:var(--muted);margin-bottom:.18rem}
.debug-val{font-family:'JetBrains Mono',monospace;font-size:.76rem;font-weight:700;word-break:break-all}
.debug-val.ok  {color:var(--green)}
.debug-val.err {color:var(--red)}
.debug-val.warn{color:var(--gold)}
.debug-full{grid-column:1/-1;padding:.45rem .6rem;background:rgba(255,255,255,.025);border-radius:5px;border:1px solid var(--border)}
.debug-full pre{font-family:'JetBrains Mono',monospace;font-size:.72rem;line-height:1.7;white-space:pre-wrap;word-break:break-all;color:var(--text)}
</style>
</head>
<body>

<!-- LOGIN -->
<div id="loginWrap">
  <div class="login-box">
    <h2>👨‍🏫 CLASSROOM</h2>
    <p>Pannello insegnante — inserisci la password</p>
    <input class="l-inp" type="password" id="loginPass" placeholder="Password..." onkeydown="if(event.key==='Enter')doLogin()">
    <button class="l-btn" onclick="doLogin()">ENTRA</button>
    <div class="l-err" id="loginErr"></div>
  </div>
</div>

<!-- EDIT TEAM OVERLAY -->
<div id="editTeamOverlay">
  <div class="edit-box">
    <h3>✏️ MODIFICA SQUADRA</h3>
    <label class="field-label">Nome</label>
    <input class="field-input" type="text" id="editTeamName" maxlength="30" style="margin-bottom:1rem">
    <label class="field-label">Colore rapido</label>
    <div class="presets" id="colorPresets"></div>
    <label class="field-label">Colore personalizzato</label>
    <div class="color-row">
      <div class="color-preview" id="colorPreview"></div>
      <input class="color-picker" type="color" id="editTeamColor" oninput="syncPreview()">
    </div>
    <div class="edit-btns">
      <button class="btn btn-gold" style="flex:1" onclick="saveTeamEdit()">✓ Salva</button>
      <button class="btn btn-ghost" onclick="closeTeamEdit()">Annulla</button>
    </div>
  </div>
</div>

<!-- EXERCISE EDITOR MODAL -->
<div id="editorOverlay">
  <div class="editor-box">
    <h3 id="editorTitle">＋ NUOVO ESERCIZIO</h3>

    <div class="field-row">
      <div>
        <label class="field-label">Titolo *</label>
        <input class="field-input" type="text" id="eTitle" placeholder="Es: Array e foreach">
      </div>
      <div>
        <label class="field-label">Punti</label>
        <input class="field-input" type="number" id="ePoints" value="100" min="0">
      </div>
      <div>
        <label class="field-label">Durata (min)</label>
        <input class="field-input" type="number" id="eDuration" value="15" min="1">
      </div>
    </div>

    <div class="field-row-2">
      <div>
        <label class="field-label">Classe</label>
        <select class="field-select" id="eClasse" style="width:100%">
          <option value="classe3">Classe 3</option>
          <option value="classe4">Classe 4</option>
          <option value="classe5">Classe 5</option>
        </select>
      </div>
      <div>
        <label class="field-label">Difficoltà</label>
        <select class="field-select" id="eDifficulty" style="width:100%">
          <option value="easy">🟢 Facile</option>
          <option value="medium">🟡 Medio</option>
          <option value="hard">🟣 Difficile</option>
          <option value="boss">🔴 Boss</option>
        </select>
      </div>
    </div>

    <div>
      <label class="field-label">Linguaggi</label>
      <div class="lang-checks" id="eLinguaggio">
        <label class="lang-check"><input type="checkbox" value="PHP"><span class="lang-chip">PHP</span></label>
        <label class="lang-check"><input type="checkbox" value="HTML/CSS"><span class="lang-chip">HTML/CSS</span></label>
        <label class="lang-check"><input type="checkbox" value="JavaScript"><span class="lang-chip">JavaScript</span></label>
        <label class="lang-check"><input type="checkbox" value="SQL"><span class="lang-chip">SQL</span></label>
        <label class="lang-check"><input type="checkbox" value="Java"><span class="lang-chip">Java</span></label>
      </div>
    </div>

    <div class="editor-section">
      <div class="editor-section-title">📖 TEORIA (opzionale — HTML consentito)</div>
      <textarea class="field-textarea" id="eTheory" placeholder="Es: Un array in PHP è una lista di valori..."></textarea>
    </div>

    <div class="editor-section">
      <div class="editor-section-title">📝 DESCRIZIONE</div>
      <textarea class="field-textarea" id="eDesc" placeholder="Descrizione del problema, contesto, file da creare..."></textarea>
    </div>

    <div class="editor-section">
      <div class="editor-section-title">🎯 TASK (uno per riga)</div>
      <div class="dyn-list" id="taskList"></div>
      <button class="btn-dyn-add" onclick="addTask()">＋ Aggiungi task</button>
    </div>

    <div class="editor-section">
      <div class="editor-section-title">💻 BLOCCHI DI CODICE (opzionale)</div>
      <div id="codeBlockList"></div>
      <button class="btn-dyn-add" onclick="addCodeBlock()">＋ Aggiungi blocco codice</button>
    </div>

    <div class="editor-section">
      <div class="editor-section-title">🔗 LINK UTILI (opzionale)</div>
      <div class="dyn-list" id="linkList"></div>
      <button class="btn-dyn-add" onclick="addLink()">＋ Aggiungi link</button>
    </div>

    <div class="editor-section">
      <div class="editor-section-title">✅ SOLUZIONE (visibile solo quando sbloccata)</div>
      <label class="field-label">Codice soluzione</label>
      <textarea class="field-textarea" id="eSolCode" placeholder="Codice della soluzione..." style="min-height:120px;font-size:.78rem"></textarea>
      <label class="field-label">Nota alla soluzione</label>
      <textarea class="field-textarea" id="eSolNote" placeholder="Spiegazione, pattern usati, errori comuni..."></textarea>
    </div>

    <div style="display:flex;gap:.6rem;margin-top:1rem">
      <button class="btn btn-gold" style="flex:1;padding:.6rem 1rem" onclick="saveExercise()">✓ Salva esercizio</button>
      <button class="btn btn-ghost" onclick="closeEditor()">Annulla</button>
    </div>
  </div>
</div>

<!-- TOPBAR -->
<div class="topbar">
  <div class="tb-title">⚙️ CLASSROOM</div>
  <div class="tb-badge">INSEGNANTE</div>
  <div class="tb-right">
    <span class="sync-dot"></span>
    <span class="sync-lbl">sync 3s</span>
  </div>
</div>

<!-- TABS -->
<div class="tab-nav">
  <button class="tab-nav-btn active" onclick="switchTab('exercises')">⚡ Esercizi</button>
  <button class="tab-nav-btn" onclick="switchTab('scores')">🏆 Punteggi</button>
  <button class="tab-nav-btn" onclick="switchTab('settings')">⚙️ Impostazioni</button>
</div>

<!-- TAB: ESERCIZI -->
<div class="tab-pane active" id="tab-exercises">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.8rem;flex-wrap:wrap;gap:.6rem">
    <div style="font-size:.8rem;color:var(--muted);font-family:'JetBrains Mono',monospace" id="exCount"></div>
    <div style="display:flex;gap:.5rem">
      <button class="btn btn-gold" onclick="openEditor(null)">＋ Nuovo esercizio</button>
      <button class="btn btn-ghost" onclick="resetExState()">↺ Reset stati</button>
    </div>
  </div>

  <!-- FILTER BAR -->
  <div class="filter-bar">
    <label>Classe</label>
    <select class="filter-sel" id="fClasse" onchange="applyFilters()">
      <option value="">Tutte</option>
      <option value="classe3">Classe 3</option>
      <option value="classe4">Classe 4</option>
      <option value="classe5">Classe 5</option>
    </select>
    <label>Linguaggio</label>
    <select class="filter-sel" id="fLinguaggio" onchange="applyFilters()">
      <option value="">Tutti</option>
      <option value="PHP">PHP</option>
      <option value="HTML/CSS">HTML/CSS</option>
      <option value="JavaScript">JavaScript</option>
      <option value="SQL">SQL</option>
      <option value="Java">Java</option>
    </select>
    <label>Difficoltà</label>
    <select class="filter-sel" id="fDifficulty" onchange="applyFilters()">
      <option value="">Tutte</option>
      <option value="easy">Facile</option>
      <option value="medium">Medio</option>
      <option value="hard">Difficile</option>
      <option value="boss">Boss</option>
    </select>
    <button class="filter-reset" onclick="resetFilters()">✕ Reset filtri</button>
    <span class="filter-count" id="filterCount"></span>
  </div>

  <div id="exList"></div>
</div>

<!-- TAB: PUNTEGGI -->
<div class="tab-pane" id="tab-scores">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;max-width:900px">

    <div>
      <div class="card">
        <div class="card-head"><span>🏆</span><h3>SQUADRE</h3><span class="sub" id="teamCount2"></span></div>
        <div class="card-body">
          <div id="scorePanel"></div>
          <button class="btn-add-team" onclick="toggleAddForm()">＋ Aggiungi squadra</button>
          <div class="add-form" id="addForm">
            <div class="add-row">
              <input class="add-nm" type="text" id="newTeamName" placeholder="Es: 🦊 Team Fox" maxlength="30" onkeydown="if(event.key==='Enter')addTeam()">
              <input class="add-col" type="color" id="newTeamColor" value="#00d4ff">
              <button class="btn btn-green" onclick="addTeam()">＋</button>
            </div>
          </div>
          <div style="display:flex;gap:.5rem;margin-top:1rem">
            <button class="btn btn-danger" style="flex:1" onclick="resetScores()">↺ Azzera punti</button>
            <button class="btn btn-ghost" onclick="resetAll()">⚠ Reset totale</button>
          </div>
        </div>
      </div>
    </div>

    <div>
      <div class="card">
        <div class="card-head"><span>📢</span><h3>ANNUNCIO GLOBALE</h3></div>
        <div class="card-body">
          <textarea class="announce-inp" id="announceText" rows="3" placeholder="Scrivi un messaggio a tutti gli studenti..."></textarea>
          <div style="display:flex;gap:.5rem;margin-top:.5rem">
            <button class="btn btn-gold" style="flex:1" onclick="sendAnnounce()">📢 Invia</button>
            <button class="btn btn-ghost" onclick="clearAnnounce()">✕</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- TAB: IMPOSTAZIONI -->
<div class="tab-pane" id="tab-settings">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;max-width:960px">

    <!-- IMPORT JSON -->
    <div class="card" style="grid-column:1/-1">
      <div class="card-head"><span>📂</span><h3>IMPORTA ESERCIZI DA FILE JSON</h3></div>
      <div class="card-body">
        <div id="dropZone">
          <div id="dropIcon">📄</div>
          <div id="dropTitle">Trascina qui il file JSON</div>
          <div id="dropSub">oppure clicca per selezionare</div>
          <input type="file" id="fileInput" accept=".json,application/json">
        </div>
        <div id="importPreview">
          <div id="previewHeader">
            <span id="previewFilename"></span>
            <button onclick="clearImport()">✕ Rimuovi</button>
          </div>
          <div id="previewList"></div>
        </div>
        <div id="importOptions">
          <div class="import-classe-row">
            <label>Classe di destinazione</label>
            <select class="filter-sel" id="importClasse">
              <option value="classe3">Classe 3</option>
              <option value="classe4">Classe 4</option>
              <option value="classe5" selected>Classe 5</option>
            </select>
          </div>
          <div style="font-size:.72rem;color:var(--muted);font-family:'JetBrains Mono',monospace;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.6rem;margin-top:.8rem">Modalità importazione</div>
          <div style="display:flex;gap:.8rem;flex-wrap:wrap">
            <label class="mode-opt">
              <input type="radio" name="importMode" value="append" checked>
              <span class="mode-box">
                <span class="mode-title">➕ Aggiungi</span>
                <span class="mode-desc">Aggiunge agli esercizi esistenti. Salta i duplicati (stesso id).</span>
              </span>
            </label>
            <label class="mode-opt">
              <input type="radio" name="importMode" value="replace">
              <span class="mode-box">
                <span class="mode-title">🔄 Sostituisci</span>
                <span class="mode-desc">Elimina tutti gli esercizi esistenti e li sostituisce con quelli del file.</span>
              </span>
            </label>
          </div>
          <button class="btn btn-gold" id="importBtn" style="margin-top:1rem;padding:.6rem 1.5rem" onclick="doImport()">
            📥 Importa esercizi
          </button>
        </div>
        <div id="importResult"></div>
      </div>
    </div>

    <!-- NOTE -->
    <div class="card">
      <div class="card-head"><span>ℹ️</span><h3>NOTE</h3></div>
      <div class="card-body" style="font-size:.84rem;color:var(--muted);line-height:1.8">
        <p>La password si cambia nella costante <code style="background:rgba(255,255,255,.07);padding:1px 5px;border-radius:3px">TEACHER_PASS</code> in <code style="background:rgba(255,255,255,.07);padding:1px 5px;border-radius:3px">api.php</code>.</p><br>
        <p>Il JSON deve essere un <strong style="color:var(--text)">array di esercizi</strong> o un <strong style="color:var(--text)">singolo oggetto</strong>. Campi obbligatori: <code style="background:rgba(255,255,255,.07);padding:1px 5px;border-radius:3px">id</code>, <code style="background:rgba(255,255,255,.07);padding:1px 5px;border-radius:3px">title</code>, <code style="background:rgba(255,255,255,.07);padding:1px 5px;border-radius:3px">tasks</code>.</p><br>
        <p>Gli stati (unlock, timer, soluzione) vengono sempre resettati all'importazione.</p>
      </div>
    </div>

    <!-- ZONA PERICOLOSA -->
    <div class="card">
      <div class="card-head"><span>⚠️</span><h3>ZONA PERICOLOSA</h3></div>
      <div class="card-body">
        <p style="font-size:.82rem;color:var(--muted);margin-bottom:1rem">Queste azioni non sono reversibili.</p>
        <div style="display:flex;flex-direction:column;gap:.6rem">
          <button class="btn btn-danger" onclick="resetExState()">↺ Reset stati esercizi</button>
          <button class="btn btn-danger" onclick="resetAll()">⚠ Reset totale (squadre + punteggi + stati)</button>
        </div>
      </div>
    </div>

    <!-- DIAGNOSTICA -->
    <div class="card" style="grid-column:1/-1">
      <div class="card-head"><span>🔍</span><h3>DIAGNOSTICA SERVER</h3><span class="sub">utile in caso di problemi</span></div>
      <div class="card-body">
        <p style="font-size:.82rem;color:var(--muted);margin-bottom:.8rem">
          Controlla permessi, percorsi e file JSON sul server. Da usare se gli esercizi non si caricano o non si salvano.
        </p>
        <button class="btn btn-cyan" onclick="runDiagnostic()">🔍 Esegui diagnostica</button>
        <div id="debugOutput">
          <div class="debug-head">
            <span>OUTPUT DIAGNOSTICA</span>
            <button onclick="document.getElementById('debugOutput').style.display='none'">✕</button>
          </div>
          <div id="debugGrid" class="debug-grid"></div>
        </div>
      </div>
    </div>

  </div>
</div>

<div id="notify"></div>

<script>
// ══════════════════════════════════════════════════════════════════════════
//  STATE
// ══════════════════════════════════════════════════════════════════════════
const PRESETS = ['#ff3b5c','#ff7c35','#f5c842','#39e85a','#00d4ff','#7c8eff','#b06dff','#ff6eb4','#ffffff','#888'];
let pass = '', data = null, localTimers = {}, editTeamIdx = null, editExId = null;
let dragSrcId = null;

// ══════════════════════════════════════════════════════════════════════════
//  LOGIN  —  usa endpoint /login che richiede la password
// ══════════════════════════════════════════════════════════════════════════
async function doLogin() {
  const p = document.getElementById('loginPass').value.trim();
  if (!p) return;
  pass = p;
  try {
    // Chiama l'endpoint 'login' che verifica la password server-side
    const r = await post('login');
    if (r.ok) {
      document.getElementById('loginWrap').style.display = 'none';
      data = await getAll();
      buildPresets();
      initDropZone();
      render();
      startPoll();
    } else {
      document.getElementById('loginErr').textContent = 'Password errata.';
      pass = '';
    }
  } catch {
    document.getElementById('loginErr').textContent = 'Errore: api.php non raggiungibile.';
    pass = '';
  }
}

// ══════════════════════════════════════════════════════════════════════════
//  API
// ══════════════════════════════════════════════════════════════════════════
async function post(action, params = {}) {
  const b = new FormData();
  b.append('action', action);
  b.append('pass', pass);
  for (const [k, v] of Object.entries(params)) b.append(k, v);
  const r = await fetch('api.php', { method: 'POST', body: b });
  return r.json();
}
async function getAll() {
  return (await fetch('api.php?action=get_all&t=' + Date.now())).json();
}
async function refresh() { data = await getAll(); render(); }
function startPoll() { setInterval(async () => { data = await getAll(); render(); }, 3000); }

// ══════════════════════════════════════════════════════════════════════════
//  TABS
// ══════════════════════════════════════════════════════════════════════════
function switchTab(name) {
  document.querySelectorAll('.tab-nav-btn').forEach((b,i) => {
    const ids = ['exercises','scores','settings'];
    b.classList.toggle('active', ids[i] === name);
  });
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
}

// ══════════════════════════════════════════════════════════════════════════
//  RENDER
// ══════════════════════════════════════════════════════════════════════════
function render() {
  if (!data) return;
  renderExercises();
  renderScores();
}

// ══════════════════════════════════════════════════════════════════════════
//  EXERCISES PANEL
// ══════════════════════════════════════════════════════════════════════════
const DIFF_LABELS  = { easy:'🟢 Facile', medium:'🟡 Medio', hard:'🟣 Difficile', boss:'🔴 Boss' };
const CLASS_LABELS = { classe3:'3ª', classe4:'4ª', classe5:'5ª' };
const ALL_LANGS    = ['PHP','HTML/CSS','JavaScript','SQL','Java'];

function applyFilters() { renderExercises(); }
function resetFilters() {
  document.getElementById('fClasse').value     = '';
  document.getElementById('fLinguaggio').value = '';
  document.getElementById('fDifficulty').value = '';
  renderExercises();
}

function renderExercises() {
  const all  = data.exercises || [];
  const fc   = document.getElementById('fClasse')?.value     || '';
  const fl   = document.getElementById('fLinguaggio')?.value || '';
  const fd   = document.getElementById('fDifficulty')?.value || '';
  const list = all.filter(ex => {
    if (fc && ex.classe !== fc) return false;
    if (fl && !(ex.linguaggio || []).includes(fl)) return false;
    if (fd && ex.difficulty !== fd) return false;
    return true;
  });
  const filtered = fc || fl || fd;
  document.getElementById('exCount').textContent = all.length + ' esercizi totali';
  document.getElementById('filterCount').textContent = filtered ? `${list.length} visualizzati` : '';
  const el = document.getElementById('exList');
  el.innerHTML = '';
  if (!list.length) {
    el.innerHTML = filtered
      ? '<div style="text-align:center;padding:2rem;color:var(--muted);font-family:\'JetBrains Mono\',monospace;font-size:.8rem">Nessun esercizio corrisponde ai filtri.</div>'
      : '<div style="text-align:center;padding:3rem;color:var(--muted);font-family:\'JetBrains Mono\',monospace;font-size:.8rem">Nessun esercizio — clicca "+ Nuovo esercizio" per crearne uno.</div>';
    return;
  }
  list.forEach(ex => {
    const rem = ex.timer_end ? Math.max(0, ex.timer_end - Math.floor(Date.now()/1000)) : null;
    const run = rem !== null && rem > 0;
    const row = document.createElement('div');
    row.className = 'ex-row' + (ex.unlocked?' unlocked':'') + (ex.solution_visible?' sol-on':'');
    row.id = 'exrow-' + ex.id;
    row.draggable = true;
    row.dataset.id = ex.id;
    row.innerHTML = `
      <div class="ex-drag" title="Trascina per riordinare">⠿</div>
      <div class="ex-info">
        <div class="ex-title-t">${ex.title}</div>
        <div class="ex-tags">
          <span class="tag tag-diff-${ex.difficulty}">${DIFF_LABELS[ex.difficulty]||ex.difficulty}</span>
          <span class="tag" style="background:rgba(245,200,66,.08);color:var(--gold);border:1px solid rgba(245,200,66,.2)">🏆 ${ex.points} pts</span>
          <span class="tag ${ex.unlocked?'tag-on':'tag-off'}">${ex.unlocked?'✓ aperto':'bloccato'}</span>
          ${ex.solution_visible?'<span class="tag tag-sol">sol. visibile</span>':''}
          ${run?'<span class="tag tag-run">⏱ running</span>':''}
        </div>
      </div>
      <div class="timer-disp" id="td-${ex.id}">${rem!==null?(rem>0?fmt(rem):'TIME!'):'--:--'}</div>
      <button class="btn ${ex.unlocked?'btn-lock':'btn-cyan'}" onclick="toggleUnlock('${ex.id}')">
        ${ex.unlocked?'🔒':'🔓'}
      </button>
      <button class="btn ${run?'btn-orange':'btn-green'}" onclick="${run?`stopTimer('${ex.id}')`:`startTimer('${ex.id}')`}">
        ${run?'⏹':'▶'}
      </button>
      <button class="btn ${ex.solution_visible?'btn-purple':'btn-danger'}" onclick="toggleSolution('${ex.id}')">
        ${ex.solution_visible?'🙈':'👁'}
      </button>
      <button class="btn btn-ghost" onclick="openEditor('${ex.id}')" title="Modifica esercizio">✏️</button>
      <button class="btn btn-danger" onclick="deleteExercise('${ex.id}')" title="Elimina">✕</button>`;

    // Drag & Drop per riordinare
    row.addEventListener('dragstart', e => { dragSrcId = ex.id; row.style.opacity = '.4'; });
    row.addEventListener('dragend',   e => { row.style.opacity = '1'; document.querySelectorAll('.ex-row').forEach(r=>r.classList.remove('drag-over')); });
    row.addEventListener('dragover',  e => { e.preventDefault(); row.classList.add('drag-over'); });
    row.addEventListener('dragleave', e => row.classList.remove('drag-over'));
    row.addEventListener('drop',      e => { e.preventDefault(); row.classList.remove('drag-over'); reorder(ex.id); });

    el.appendChild(row);
    if (run) countdown(ex.id, rem, ex.duration);
  });
}

async function reorder(targetId) {
  if (!dragSrcId || dragSrcId === targetId) return;
  const ids = [...document.querySelectorAll('.ex-row')].map(r => r.dataset.id);
  // Swap nella lista visualizzata
  const si = ids.indexOf(dragSrcId), ti = ids.indexOf(targetId);
  if (si < 0 || ti < 0) return;
  ids.splice(si, 1); ids.splice(ti, 0, dragSrcId);
  await post('reorder_exercises', { order: JSON.stringify(ids) });
  dragSrcId = null;
  await refresh();
}

function countdown(id, initRem, duration) {
  if (localTimers[id]) clearInterval(localTimers[id]);
  let r = initRem;
  localTimers[id] = setInterval(() => {
    r--;
    const el = document.getElementById('td-' + id);
    if (!el) { clearInterval(localTimers[id]); return; }
    if (r <= 0) { el.textContent = 'TIME!'; el.className = 'timer-disp crit'; clearInterval(localTimers[id]); return; }
    const pct = r / (duration||1) * 100;
    el.textContent = fmt(r);
    el.className = 'timer-disp' + (pct<=15?' crit':pct<=35?' warn':'');
  }, 1000);
}
function fmt(s){ return String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0'); }

// Exercise controls
async function toggleUnlock(id)   { await post('toggle_unlock',   {id}); await refresh(); }
async function startTimer(id)     { await post('start_timer',     {id}); await refresh(); flash('Timer avviato'); }
async function stopTimer(id)      { await post('stop_timer',      {id}); if(localTimers[id]){clearInterval(localTimers[id]);delete localTimers[id];} await refresh(); flash('Timer fermato'); }
async function toggleSolution(id) { await post('toggle_solution', {id}); await refresh(); }
async function deleteExercise(id) {
  const ex = (data.exercises||[]).find(e=>e.id===id);
  if (!ex || !confirm(`Eliminare "${ex.title}"?`)) return;
  await post('delete_exercise', {id}); await refresh(); flash('Esercizio eliminato');
}
async function resetExState() {
  if (!confirm('Resettare tutti gli stati (unlock/timer/soluzione) senza eliminare gli esercizi?')) return;
  await post('reset_exercise_state'); await refresh(); flash('Stati resettati');
}

// ══════════════════════════════════════════════════════════════════════════
//  EXERCISE EDITOR
// ══════════════════════════════════════════════════════════════════════════
function openEditor(id) {
  editExId = id;
  const ex = id ? (data.exercises||[]).find(e=>e.id===id) : null;
  document.getElementById('editorTitle').textContent = ex ? '✏️ MODIFICA ESERCIZIO' : '＋ NUOVO ESERCIZIO';
  document.getElementById('eTitle').value      = ex?.title       || '';
  document.getElementById('ePoints').value     = ex?.points      ?? 100;
  document.getElementById('eDuration').value   = ex ? Math.round(ex.duration/60) : 15;
  document.getElementById('eDifficulty').value = ex?.difficulty  || 'easy';
  document.getElementById('eClasse').value     = ex?.classe      || 'classe5';
  document.getElementById('eTheory').value     = ex?.theory      || '';
  document.getElementById('eDesc').value       = ex?.description || '';
  document.getElementById('eSolCode').value    = ex?.solution_code || '';
  document.getElementById('eSolNote').value    = ex?.solution_note || '';
  // Linguaggi: tick le checkbox corrispondenti
  const activeLangs = ex?.linguaggio || [];
  document.querySelectorAll('#eLinguaggio input[type=checkbox]').forEach(cb => {
    cb.checked = activeLangs.includes(cb.value);
  });

  // Tasks
  const tl = document.getElementById('taskList'); tl.innerHTML = '';
  (ex?.tasks || ['']).forEach(t => addTask(t));

  // Code blocks
  const cl = document.getElementById('codeBlockList'); cl.innerHTML = '';
  (ex?.code_blocks || []).forEach(b => addCodeBlock(b));

  // Links
  const ll = document.getElementById('linkList'); ll.innerHTML = '';
  (ex?.links || []).forEach(l => addLink(l));

  document.getElementById('editorOverlay').classList.add('open');
  document.getElementById('eTitle').focus();
}

function closeEditor() {
  document.getElementById('editorOverlay').classList.remove('open');
  editExId = null;
}

async function saveExercise() {
  const title = document.getElementById('eTitle').value.trim();
  if (!title) { flash('Il titolo è obbligatorio', 1); return; }

  const tasks  = [...document.querySelectorAll('.task-inp')].map(i=>i.value.trim()).filter(Boolean);
  const links  = [...document.querySelectorAll('.link-item')].map(row => ({
    label: row.querySelector('.link-label').value.trim(),
    url:   row.querySelector('.link-url').value.trim(),
  })).filter(l => l.url);
  const blocks = [...document.querySelectorAll('.code-block-item')].map(row => ({
    filename: row.querySelector('.cb-filename').value.trim() || 'codice',
    language: row.querySelector('.cb-lang').value.trim()     || 'php',
    code:     row.querySelector('.cb-code').value,
  })).filter(b => b.code.trim());

  const linguaggio = [...document.querySelectorAll('#eLinguaggio input:checked')].map(cb => cb.value);
  const params = {
    title,
    points:        document.getElementById('ePoints').value,
    duration:      parseInt(document.getElementById('eDuration').value) * 60,
    difficulty:    document.getElementById('eDifficulty').value,
    classe:        document.getElementById('eClasse').value,
    linguaggio:    JSON.stringify(linguaggio),
    theory:        document.getElementById('eTheory').value,
    description:   document.getElementById('eDesc').value,
    solution_code: document.getElementById('eSolCode').value,
    solution_note: document.getElementById('eSolNote').value,
    tasks:  JSON.stringify(tasks),
    links:  JSON.stringify(links),
    blocks: JSON.stringify(blocks),
  };

  if (editExId) {
    params.id = editExId;
    await post('edit_exercise', params);
    flash('Esercizio aggiornato');
  } else {
    await post('add_exercise', params);
    flash('Esercizio creato!');
  }
  closeEditor();
  await refresh();
}

// Dynamic list builders
function addTask(val='') {
  const row = document.createElement('div');
  row.className = 'dyn-item';
  row.innerHTML = `<input class="dyn-inp task-inp" type="text" value="${esc(val)}" placeholder="Descrivi il task (HTML consentito)">
    <button class="dyn-del" onclick="this.parentElement.remove()">✕</button>`;
  document.getElementById('taskList').appendChild(row);
}

function addLink(l={}) {
  const row = document.createElement('div');
  row.className = 'dyn-item link-item';
  row.innerHTML = `<input class="dyn-inp link-label" type="text" value="${esc(l.label||'')}" placeholder="Etichetta (es: PHP Docs)" style="flex:.6">
    <input class="dyn-inp link-url" type="url" value="${esc(l.url||'')}" placeholder="https://...">
    <button class="dyn-del" onclick="this.parentElement.remove()">✕</button>`;
  document.getElementById('linkList').appendChild(row);
}

function addCodeBlock(b={}) {
  const div = document.createElement('div');
  div.className = 'code-block-item';
  div.innerHTML = `<div class="cb-row">
    <input class="dyn-inp cb-filename" type="text" value="${esc(b.filename||'')}" placeholder="nome file (es: soluzione.php)" style="flex:1">
    <input class="dyn-inp cb-lang" type="text" value="${esc(b.language||'php')}" placeholder="linguaggio" style="width:90px;flex:none">
    <button class="dyn-del" onclick="this.closest('.code-block-item').remove()">✕</button>
  </div>
  <textarea class="dyn-inp cb-code" rows="6" placeholder="Inserisci il codice...">${esc(b.code||'')}</textarea>`;
  document.getElementById('codeBlockList').appendChild(div);
}

function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

// ══════════════════════════════════════════════════════════════════════════
//  SCORES
// ══════════════════════════════════════════════════════════════════════════
function renderScores() {
  const teams = data?.state?.teams || [];
  const max   = Math.max(...teams.map(t=>t.score), 1);
  document.getElementById('teamCount2').textContent = teams.length + ' squadre';
  const panel = document.getElementById('scorePanel');
  panel.innerHTML = '';
  teams.forEach((t, i) => {
    const leader = t.score > 0 && t.score === max;
    const pct    = (t.score / max) * 100;
    const card = document.createElement('div');
    card.className = 'team-card' + (leader?' leader':'');
    card.innerHTML = `
      <div class="team-top">
        <div class="team-dot" style="background:${t.color}" onclick="openTeamEdit(${i})" title="Modifica"></div>
        <div class="team-nm" onclick="openTeamEdit(${i})">${t.name}</div>
        <div class="team-sc">${t.score}</div>
        ${leader?'<span class="crown">👑</span>':''}
        <button class="team-del" onclick="delTeam(${i})">✕</button>
      </div>
      <div class="score-row">
        <input class="score-inp" type="number" id="inp-${i}" placeholder="N. punti..." min="0" max="9999"
          onkeydown="if(event.key==='Enter')applyPlus(${i})">
        <button class="sa sa-p" onclick="applyPlus(${i})">＋</button>
        <button class="sa sa-m" onclick="applyMinus(${i})">－</button>
        <button class="sa sa-s" onclick="applySet(${i})" title="Imposta valore assoluto">SET</button>
      </div>
      <div class="quick">
        <span class="qb" onclick="quick(${i},50)">+50</span>
        <span class="qb" onclick="quick(${i},100)">+100</span>
        <span class="qb" onclick="quick(${i},150)">+150</span>
        <span class="qb" onclick="quick(${i},200)">+200</span>
        <span class="qb" onclick="quick(${i},250)">+250</span>
        <span class="qb neg" onclick="quick(${i},-50)">−50</span>
        <span class="qb neg" onclick="quick(${i},-100)">−100</span>
      </div>
      <div class="team-bar"><div class="team-bar-fill" style="width:${pct}%;background:${t.color}"></div></div>`;
    panel.appendChild(card);
  });
}

function getVal(i){ const v=parseInt(document.getElementById('inp-'+i)?.value||''); return isNaN(v)?null:Math.abs(v); }
function clrVal(i){ const el=document.getElementById('inp-'+i); if(el)el.value=''; }

async function applyPlus(i){  const v=getVal(i); if(!v){flash('Inserisci i punti',1);return;} await post('update_score',{team:i,delta:v});  clrVal(i); await refresh(); flash(`+${v} → ${data.state.teams[i]?.name}`); }
async function applyMinus(i){ const v=getVal(i); if(!v){flash('Inserisci i punti',1);return;} await post('update_score',{team:i,delta:-v}); clrVal(i); await refresh(); flash(`−${v} → ${data.state.teams[i]?.name}`); }
async function applySet(i){
  const el=document.getElementById('inp-'+i);
  if(!el||el.value===''){flash('Inserisci il valore',1);return;}
  await post('set_score',{team:i,score:Math.max(0,parseInt(el.value)||0)});
  clrVal(i); await refresh(); flash('Punteggio impostato');
}
async function quick(i,d){ await post('update_score',{team:i,delta:d}); await refresh(); flash((d>0?'+':'')+d+' → '+data.state.teams[i]?.name); }

// ── Team management ──
function toggleAddForm(){
  const f=document.getElementById('addForm');
  f.classList.toggle('open');
  if(f.classList.contains('open')) setTimeout(()=>document.getElementById('newTeamName').focus(),50);
}
async function addTeam(){
  const name=document.getElementById('newTeamName').value.trim();
  const color=document.getElementById('newTeamColor').value;
  if(!name){flash('Inserisci un nome',1);return;}
  const r=await post('add_team',{name,color});
  if(r.ok){ document.getElementById('newTeamName').value=''; document.getElementById('addForm').classList.remove('open'); await refresh(); flash('Squadra aggiunta!'); }
  else flash('Limite raggiunto (max 8)',1);
}
async function delTeam(i){
  if(!confirm('Eliminare "'+data.state.teams[i]?.name+'"?')) return;
  await post('delete_team',{team:i}); await refresh(); flash('Squadra eliminata');
}

// ── Edit team overlay ──
function buildPresets(){
  const el=document.getElementById('colorPresets');
  PRESETS.forEach(c=>{
    const d=document.createElement('div');
    d.className='preset'; d.style.background=c;
    d.onclick=()=>{ document.getElementById('editTeamColor').value=c; syncPreview(); };
    el.appendChild(d);
  });
}
function openTeamEdit(i){
  editTeamIdx=i;
  const t=data.state.teams[i];
  document.getElementById('editTeamName').value=t.name;
  document.getElementById('editTeamColor').value=t.color;
  syncPreview();
  document.getElementById('editTeamOverlay').classList.add('open');
  setTimeout(()=>document.getElementById('editTeamName').focus(),50);
}
function closeTeamEdit(){ document.getElementById('editTeamOverlay').classList.remove('open'); editTeamIdx=null; }
function syncPreview(){ document.getElementById('colorPreview').style.background=document.getElementById('editTeamColor').value; }
async function saveTeamEdit(){
  if(editTeamIdx===null) return;
  const name=document.getElementById('editTeamName').value.trim();
  if(!name){flash('Il nome non può essere vuoto',1);return;}
  await post('edit_team',{team:editTeamIdx,name,color:document.getElementById('editTeamColor').value});
  closeTeamEdit(); await refresh(); flash('Squadra aggiornata');
}

// ── Announce ──
async function sendAnnounce(){ const t=document.getElementById('announceText').value.trim(); if(!t)return; await post('set_announcement',{text:t}); flash('📢 Annuncio inviato'); }
async function clearAnnounce(){ document.getElementById('announceText').value=''; await post('set_announcement',{text:''}); flash('Annuncio cancellato'); }

// ── Reset ──
async function resetScores(){ if(!confirm('Azzerare tutti i punteggi?')) return; await post('reset_scores'); await refresh(); flash('Punteggi azzerati'); }
async function resetAll(){    if(!confirm('RESET TOTALE: sicuro?')) return; await post('reset_all'); Object.values(localTimers).forEach(clearInterval); localTimers={}; await refresh(); flash('Reset completato'); }

// ── Flash notify ──
function flash(msg, err=0){
  const el=document.getElementById('notify');
  el.textContent=(err?'✗ ':'✓ ')+msg;
  el.className='show'+(err?' err':'');
  clearTimeout(el._t); el._t=setTimeout(()=>el.className='',2400);
}


// ══════════════════════════════════════════════════════════════════════════
//  IMPORT JSON
// ══════════════════════════════════════════════════════════════════════════
let importedJson = null;
let importedFilename = '';

const DIFF_COLORS = {
  easy:   'background:rgba(57,232,90,.12);color:var(--green);border:1px solid rgba(57,232,90,.25)',
  medium: 'background:rgba(245,200,66,.1);color:var(--gold);border:1px solid rgba(245,200,66,.2)',
  hard:   'background:rgba(176,109,255,.1);color:var(--purple);border:1px solid rgba(176,109,255,.2)',
  boss:   'background:rgba(255,59,92,.1);color:var(--red);border:1px solid rgba(255,59,92,.2)',
};

function initDropZone() {
  const zone  = document.getElementById('dropZone');
  const input = document.getElementById('fileInput');

  // Drag events
  zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-active'); });
  zone.addEventListener('dragleave', e => zone.classList.remove('drag-active'));
  zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('drag-active');
    const file = e.dataTransfer.files[0];
    if (file) loadFile(file);
  });

  // Click to select
  input.addEventListener('change', e => {
    if (e.target.files[0]) loadFile(e.target.files[0]);
  });
}

function loadFile(file) {
  if (!file.name.endsWith('.json') && file.type !== 'application/json') {
    showImportResult('Seleziona un file .json', false);
    return;
  }
  importedFilename = file.name;
  const reader = new FileReader();
  reader.onload = e => parseImportJson(e.target.result);
  reader.readAsText(file);
}

function parseImportJson(raw) {
  let parsed;
  try {
    parsed = JSON.parse(raw);
  } catch(err) {
    showImportResult('JSON non valido: ' + err.message, false);
    return;
  }

  // Accetta array o singolo oggetto
  if (!Array.isArray(parsed)) parsed = [parsed];

  importedJson = parsed;
  showPreview(parsed);
}

function showPreview(exercises) {
  document.getElementById('dropZone').style.display    = 'none';
  document.getElementById('importPreview').style.display = 'block';
  document.getElementById('importOptions').style.display = 'block';
  document.getElementById('importResult').style.display  = 'none';

  document.getElementById('previewFilename').textContent = '📄 ' + importedFilename + ' — ' + exercises.length + ' esercizi';

  const list = document.getElementById('previewList');
  list.innerHTML = '';

  // Check existing ids for duplicates
  const existingIds = (data?.exercises || []).map(e => e.id);

  exercises.forEach(ex => {
    const diff    = ex.difficulty || 'easy';
    const isDup   = existingIds.includes(ex.id);
    const item    = document.createElement('div');
    item.className = 'preview-item';
    item.innerHTML = `
      <span class="pi-diff" style="${DIFF_COLORS[diff] || DIFF_COLORS.easy}">${diff}</span>
      <span class="pi-title">${ex.title || '(senza titolo)'}</span>
      <span class="pi-pts">${ex.points || 0} pts</span>
      ${isDup ? '<span class="pi-warn">⚠ id duplicato</span>' : ''}`;
    list.appendChild(item);
  });
}

function clearImport() {
  importedJson     = null;
  importedFilename = '';
  document.getElementById('dropZone').style.display      = 'block';
  document.getElementById('importPreview').style.display  = 'none';
  document.getElementById('importOptions').style.display  = 'none';
  document.getElementById('importResult').style.display   = 'none';
  document.getElementById('fileInput').value = '';
}

async function doImport() {
  if (!importedJson) { flash('Nessun file caricato', 1); return; }

  const mode = document.querySelector('input[name="importMode"]:checked')?.value || 'append';
  const btn  = document.getElementById('importBtn');
  btn.disabled    = true;
  btn.textContent = '⏳ Importazione...';

  try {
    const classe = document.getElementById('importClasse')?.value || 'classe5';
    const r = await post('import_exercises', {
      json: JSON.stringify(importedJson),
      mode,
      classe,
    });

    if (r.ok) {
      const msg = mode === 'replace'
        ? `✓ Sostituzione completata: ${r.imported} esercizi caricati.`
        : `✓ Aggiunti ${r.imported} esercizi${r.skipped > 0 ? `, saltati ${r.skipped} duplicati` : ''}. Totale: ${r.total}.`;
      showImportResult(msg, true);
      clearImport();
      await refresh();
      // Vai al tab esercizi
      switchTab('exercises');
      flash('Importazione completata!');
    } else {
      showImportResult('Errore: ' + (r.error || 'risposta non valida'), false);
    }
  } catch(err) {
    showImportResult('Errore di rete: ' + err.message, false);
  }

  btn.disabled    = false;
  btn.textContent = '📥 Importa esercizi';
}

function showImportResult(msg, ok) {
  const el = document.getElementById('importResult');
  el.textContent  = msg;
  el.className    = ok ? 'ok' : 'err';
  el.style.display = 'block';
}

// Init drop zone quando il DOM è pronto (chiamato dopo il login)

// ══════════════════════════════════════════════════════════════════════════
//  DIAGNOSTICA
// ══════════════════════════════════════════════════════════════════════════
async function runDiagnostic() {
  const out  = document.getElementById('debugOutput');
  const grid = document.getElementById('debugGrid');
  out.style.display = 'block';
  grid.innerHTML = '<div class="debug-full"><pre>⏳ Caricamento...</pre></div>';

  let info;
  try {
    info = await post('debug');
  } catch(e) {
    grid.innerHTML = `<div class="debug-full debug-row err"><div class="debug-key">Errore di rete</div><div class="debug-val err">${e.message}</div></div>`;
    return;
  }

  grid.innerHTML = '';

  // Helper per aggiungere righe
  function row(key, val, status='') {
    const d = document.createElement('div');
    d.className = 'debug-row' + (status?' '+status:'');
    d.innerHTML = `<span class="debug-key">${key}</span><span class="debug-val ${status}">${val}</span>`;
    grid.appendChild(d);
  }
  function fullRow(key, content) {
    const d = document.createElement('div');
    d.className = 'debug-full';
    d.innerHTML = `<div class="debug-key" style="margin-bottom:.3rem">${key}</div><pre>${content}</pre>`;
    grid.appendChild(d);
  }

  // Info base
  row('PHP Version',       info.php_version,     info.php_version ? 'ok' : 'err');
  row('Server',            info.server_software  || '—');
  row('__DIR__',           info.__DIR__           || '—');
  row('exercises/ dir',    info.EXERCISES_DIR     || '—');

  // Permessi exercises/
  const edOk = info.exercises_dir_exists && info.exercises_dir_writable;
  row('exercises/ esiste',   info.exercises_dir_exists   ? '✓ sì' : '✗ no', info.exercises_dir_exists   ? 'ok' : 'err');
  row('exercises/ leggibile',info.exercises_dir_readable ? '✓ sì' : '✗ no', info.exercises_dir_readable ? 'ok' : 'err');
  row('exercises/ scrivibile',info.exercises_dir_writable? '✓ sì' : '✗ no', info.exercises_dir_writable ? 'ok' : 'err');

  // Test scrittura
  const wok = info.write_test === 'OK';
  row('Test scrittura file', info.write_test, wok ? 'ok' : 'err');

  // state.json
  row('state.json esiste',    info.state_file_exists   ? '✓ sì' : '✗ no (verrà creato)', info.state_file_exists ? 'ok' : 'warn');
  row('Cartella root scrivibile', info.state_dir_writable ? '✓ sì' : '✗ no', info.state_dir_writable ? 'ok' : 'err');

  // Sottocartelle classi
  ['classe3','classe4','classe5'].forEach(c => {
    const d = info['dir_' + c];
    if (!d) return;
    const ok = d.exists && d.writable;
    const files = d.files && d.files.length ? d.files.map(f => f.split('/').pop()).join(', ') : '(nessun file)';
    row(c + '/ esiste',    d.exists   ? '✓' : '✗ mancante', d.exists   ? 'ok' : 'err');
    row(c + '/ scrivibile',d.writable ? '✓' : '✗ no chmod', d.writable ? 'ok' : 'err');
    row(c + '/ file JSON', files, d.files && d.files.length ? 'ok' : 'warn');
  });

  // Esercizi caricati
  row('Esercizi caricati', info.exercises_loaded, info.exercises_loaded > 0 ? 'ok' : 'warn');

  // Errori JSON
  const hasJsonErrors = info.json_errors && info.json_errors !== 'none' && info.json_errors.length > 0;
  if (hasJsonErrors) {
    fullRow('❌ Errori JSON', Array.isArray(info.json_errors) ? info.json_errors.join('\n') : info.json_errors);
  } else {
    row('Errori JSON', '✓ nessuno', 'ok');
  }

  // Lista esercizi
  if (info.exercises_list && info.exercises_list.length) {
    const listText = info.exercises_list.map(e => `[${e.classe}] ${e.id} — ${e.title}  (${e.source_file})`).join('\n');
    fullRow('📚 Esercizi trovati', listText);
  }

  // Suggerimenti automatici
  const tips = [];
  if (!info.exercises_dir_writable) tips.push('⚠ Esegui: chmod -R 775 exercises/ (o 777 se necessario)');
  if (!info.state_dir_writable)     tips.push('⚠ PHP non può scrivere in questa cartella — controlla i permessi della root del progetto');
  if (!info.exercises_dir_exists)   tips.push('⚠ La cartella exercises/ non esiste sul server — creala e ricrea le sottocartelle classe3/ classe4/ classe5/');
  ['classe3','classe4','classe5'].forEach(c => {
    if (info['dir_' + c] && !info['dir_' + c].exists) tips.push(`⚠ Manca la cartella exercises/${c}/ — creala manualmente`);
  });
  if (!wok) tips.push('⚠ PHP non riesce a scrivere file — controlla owner/group (chown www-data:www-data exercises/)');

  if (tips.length) {
    fullRow('💡 Suggerimenti', tips.join('\n'));
  } else if (info.exercises_loaded === 0) {
    fullRow('💡 Tutto ok ma nessun esercizio', 'Le cartelle esistono e sono scrivibili.\nCarica un file JSON dal tab Impostazioni → Importa esercizi.');
  } else {
    fullRow('✅ Tutto ok', `Server configurato correttamente.\n${info.exercises_loaded} esercizi caricati.`);
  }
}

// ── Keyboard shortcuts ──
document.addEventListener('keydown', e => {
  if (e.key==='Escape') { closeTeamEdit(); closeEditor(); }
});
document.getElementById('editTeamOverlay').addEventListener('click', e=>{ if(e.target===e.currentTarget) closeTeamEdit(); });
document.getElementById('editorOverlay').addEventListener('click',   e=>{ if(e.target===e.currentTarget) closeEditor(); });
</script>
</body>
</html>
