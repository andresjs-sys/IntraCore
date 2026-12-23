<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>INTRAPLAS · Registro diario de cierres magnéticos · In-house Haceb</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
<style>
:root{--slate:#3C474B;--slate2:#5A7275;--teal:#A6D8D8;--teal-l:#CFE8E8;--bg1:#E7F4FC;--bg2:#F5FBFB;--line:#DCE9EA;
--ok:#2E8B7A;--ok-bg:#E3F4F0;--warn:#B7791F;--warn-bg:#FDF3E1;--bad:#B54747;--bad-bg:#FBE9E9;
--font:'Ebrima','Quicksand','Segoe UI','Nunito',system-ui,sans-serif}
*{box-sizing:border-box}
body{margin:0;font-family:var(--font);background:var(--bg2);color:var(--slate);font-size:15px}
button,input,select{font-family:inherit;font-size:inherit;color:inherit}
header{position:relative;overflow:hidden;background:#fff;border-bottom:1px solid var(--line)}
header .c{position:absolute;border-radius:50%;pointer-events:none}
.c1{width:320px;height:320px;right:-90px;top:-200px;background:var(--teal-l);opacity:.45}
.c2{width:160px;height:160px;right:190px;top:-110px;background:var(--teal);opacity:.25}
.c3{width:100px;height:100px;right:40px;top:40px;background:var(--bg1)}
.hw{position:relative;width:100%;margin:0 auto;padding:18px 34px 0;display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.hw img{height:50px}
.hw h1{margin:0;font-size:19px}
.hw p{margin:2px 0 0;color:var(--slate2);font-size:13px}
body > .intracore-page nav{position:relative;width:100%;margin:0 auto;padding:12px 34px 0;display:flex;gap:4px}
body > .intracore-page nav button{border:0;background:none;padding:10px 18px;cursor:pointer;color:var(--slate2);font-weight:600;border-bottom:3px solid transparent}
body > .intracore-page nav button.active{color:var(--slate);border-bottom-color:var(--slate)}
main{width:100%;margin:0 auto;padding:20px 34px 60px}
.intracore-menu-toggle{display:none;border:0;background:var(--slate);color:#fff;width:38px;height:38px;border-radius:8px;cursor:pointer;font-size:20px}
@media(max-width:820px){.intracore-menu-toggle{display:inline-grid;place-items:center}.intracore-page header .hw{padding-left:18px}.intracore-page nav{padding-left:18px;padding-right:18px}.intracore-page main{padding-left:18px;padding-right:18px}}
.view{display:none}.view.active{display:block}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px 20px;margin-bottom:16px}
.card h2{margin:0 0 12px;font-size:16px}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end}
.field{display:flex;flex-direction:column;gap:5px}
.field label{font-size:12px;font-weight:600;color:var(--slate2)}
input[type=text],input[type=date],input[type=number],select{border:1px solid #cfdfe0;background:#fff;border-radius:10px;padding:9px 11px;outline:none}
input:focus,select:focus{border-color:var(--teal);box-shadow:0 0 0 3px rgba(143,184,187,.25)}
input:disabled{background:#f1f5f5;color:#9aabad}
.btn{border:1px solid var(--slate);background:var(--slate);color:#fff;border-radius:99px;padding:9px 18px;cursor:pointer;font-weight:600;white-space:nowrap}
.btn:hover{background:#2c373a}
.btn.ghost{background:#fff;color:var(--slate);border-color:#cfdfe0}
.btn.ghost:hover{border-color:var(--slate)}
.btn.teal{background:var(--teal);border-color:var(--teal);color:var(--slate)}
.btn.sm{padding:6px 12px;font-size:13px}
.btn.danger{background:#fff;color:var(--bad);border-color:#ecc9c9}
.x{border:0;background:none;cursor:pointer;color:var(--slate2);font-size:16px;padding:6px 9px;border-radius:8px}
.x:hover{background:var(--bad-bg);color:var(--bad)}
.spacer{flex:1}
.muted{color:var(--slate2);font-size:13px}
.kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(100px,1fr));gap:10px;margin-bottom:16px}
.kpi{background:#fff;border:1px solid var(--line);border-radius:14px;padding:13px 15px}
.kpi .v{font-size:23px;font-weight:700}
.kpi .l{font-size:12px;color:var(--slate2)}
.kpi.main{background:var(--slate);color:#fff;border-color:var(--slate)}
.kpi.main .l{color:var(--teal-l)}
table{width:100%;border-collapse:collapse}
th{font-size:11.5px;text-transform:uppercase;letter-spacing:.4px;color:var(--slate2);text-align:left;padding:9px 8px;background:var(--bg2);border-bottom:1px solid var(--line)}
td{padding:7px 8px;border-bottom:1px solid #edf3f3}
td select,td input{width:100%}
.wrap{overflow-x:auto}
.tg{display:inline-flex;border:1px solid #cfdfe0;border-radius:99px;overflow:hidden}
.tg button{border:0;background:#fff;padding:7px 14px;cursor:pointer;font-weight:600;color:var(--slate2)}
.tg button.on{background:var(--slate);color:#fff}
select.nov{background:var(--warn-bg);color:var(--warn);border-color:#f0d9ad;font-weight:600}
.empty{padding:22px;text-align:center;color:var(--slate2)}
.bar{position:sticky;bottom:14px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;background:var(--slate);color:#fff;border-radius:18px;padding:12px 16px;box-shadow:0 8px 24px rgba(60,74,78,.25)}
.bar .btn{background:#fff;color:var(--slate);border-color:#fff}
.bar .btn:hover{background:var(--teal-l)}
.bar span{font-size:13px;color:var(--teal-l)}
.bar .btn.cierre{background:var(--teal);border-color:var(--teal);color:var(--slate);font-size:16px;padding:11px 24px}
.bar .btn.cierre:hover{background:var(--teal-l)}
.bar.cerrado{background:var(--ok);display:none}
.bar .btn.ghost2{background:transparent;color:#fff;border-color:rgba(255,255,255,.6)}
.bar .btn.ghost2:hover{background:rgba(255,255,255,.15)}
.lock{background:var(--ok-bg);color:var(--ok);border:1px solid #bfe3da;border-radius:12px;padding:10px 14px;margin-bottom:12px;font-weight:600;display:none}
.tg button:disabled{cursor:default}
#toast{position:fixed;left:50%;top:16px;transform:translate(-50%,-80px);background:var(--slate);color:#fff;padding:11px 18px;border-radius:12px;transition:.3s;z-index:50}
#toast.show{transform:translate(-50%,0)}
#toast.warn{background:var(--warn)}
.mbg{position:fixed;inset:0;background:rgba(60,74,78,.45);display:none;align-items:center;justify-content:center;z-index:60;padding:16px}
.mbg.show{display:flex}
.mbox{background:#fff;border-radius:18px;max-width:460px;width:100%;padding:22px;box-shadow:0 12px 40px rgba(0,0,0,.2)}
.mbox p{margin:0 0 18px;line-height:1.5;white-space:pre-line}
.mbox .row{justify-content:flex-end}
</style>
</head>
<body>
@include('partials.sidebar')
<div class="intracore-page lg:pl-[260px]">
<header>
  <div class="c c1"></div><div class="c c2"></div><div class="c c3"></div>
  <button class="intracore-menu-toggle" data-intracore-menu type="button" aria-label="Abrir navegación" style="position:absolute;z-index:5;left:12px;top:12px">☰</button>
  <div class="hw">
    <div><h1 class="text-2xl font-bold text-[#3C474B]">Registro diario · Cierres magnéticos</h1><p>In-house Haceb · Producción por operario y turno</p></div></div>
  <nav>
    <button data-v="registro" class="active">📝 Registro diario</button>
    <button data-v="personal">👥 Personal</button>
    <button data-v="historial">📚 Historial</button>
  </nav>
</header>

<main>
<section class="view active" id="v-registro">
  <div class="card">
    <div class="row">
      <div class="field"><label>Fecha</label><input type="date" id="fecha"></div>
      <div class="field" style="flex:1;min-width:220px"><label>Responsable del informe</label><input type="text" id="resp" placeholder="Nombre de quien reporta"></div>
      <div class="field"><label>🚚 Cierres entregados al cliente hoy</label><input type="number" min="0" inputmode="numeric" id="entregados" placeholder="0" style="width:210px;font-weight:700"></div>
    </div>
  </div>

  <div class="kpis" id="kpis"></div>

  <div class="card">
    <div class="row" style="margin-bottom:12px">
      <h2 style="margin:0">Producción del día</h2><div class="spacer"></div>
      <button class="btn teal sm" id="addAll">＋ Agregar todo el personal</button>
      <button class="btn sm" id="addRow">＋ Agregar persona</button>
    </div>
    <div class="lock" id="lockMsg">🔒 Este día ya fue cerrado y está en el histórico. Para corregir algo, use “Reabrir para corregir”.</div>
    <div class="wrap"><table>
      <thead><tr><th style="width:30px">#</th><th>Persona</th><th style="width:120px">Turno</th><th style="width:120px">Cierres</th><th style="width:220px">Logística · entregas</th><th style="width:190px">Novedad</th><th style="width:40px"></th></tr></thead>
      <tbody id="tb"></tbody>
    </table></div>
  </div>

  <div class="bar" id="barAbierto">
    <button class="btn cierre" id="cerrar">✅ Cerrar registro del día</button>
    <span>Al cerrar, el día pasa al histórico y se descargan el PDF y el Excel para enviar.</span>
  </div>
  <div class="bar cerrado" id="barCerrado">
    <b id="cerradoTxt">🔒 Registro cerrado</b>
    <div class="spacer"></div>
    <button class="btn" id="pdf">⬇ PDF</button>
    <button class="btn" id="xls">⬇ Excel</button>
    <button class="btn ghost2" id="reabrir">✏️ Reabrir para corregir</button>
  </div>
</section>

<section class="view" id="v-personal">
  <div class="card">
    <h2>Agregar persona</h2>
    <div class="row">
      <div class="field" style="flex:1;min-width:240px"><label>Nombre completo</label><input type="text" id="pNombre" placeholder="Ej. Ana María Pérez"></div>
      <button class="btn" id="pAdd">＋ Agregar</button>
    </div>
  </div>
  <div class="card">
    <h2>Personal activo <span class="muted" id="pCount"></span></h2>
    <table><tbody id="pList"></tbody></table>
  </div>
  <div class="card" id="retCard">
    <h2>Personal retirado</h2>
    <table><tbody id="rList"></tbody></table>
  </div>
</section>

<section class="view" id="v-historial">
  <div class="card">
    <h2>📊 Descargar histórico consolidado</h2>
    <p class="muted" style="margin-top:-4px">Un solo documento con todos los días del periodo: resumen de productividad por persona, tendencia, resumen por día y detalle completo.</p>
    <div class="row">
      <div class="field"><label>Periodo</label>
        <select id="hTipo"><option value="dia">Por fecha</option><option value="semana" selected>Por semana del año</option><option value="mes">Por mes</option><option value="anio">Por año</option><option value="rango">Rango de fechas</option></select></div>
      <div id="hSel" class="row"></div>
    </div>
    <div class="row" style="margin-top:14px;align-items:center">
      <span class="muted" id="hInfo"></span><div class="spacer"></div>
      <button class="btn ghost" id="hPdf">⬇ PDF consolidado</button>
      <button class="btn" id="hXls">⬇ Excel consolidado</button>
    </div>
  </div>
  <div class="card">
    <h2>Días registrados</h2>
    <table><thead><tr><th>Fecha</th><th>Semana</th><th style="text-align:right">Producidos</th><th style="text-align:right">Entregados</th><th style="text-align:right">Personas</th><th></th></tr></thead><tbody id="hList"></tbody></table>
  </div>
</section>
</main>
<div id="toast"></div>
<div class="mbg" id="mbg"><div class="mbox"><p id="mtxt"></p><input type="text" id="minp" style="width:100%;margin:-6px 0 18px;display:none"><div class="row"><button class="btn ghost" id="mno">Cancelar</button><button class="btn" id="myes">Confirmar</button></div></div></div>

<div style="height:1px"></div>
</div>
<script>
const LOGO = "data:image/png;base64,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";
const KEY = 'intraplas_cierres_inhouse_haceb_v2';
const TURNOS = ['Turno 1','Turno 2','Turno 3'];
const NOVEDADES = ['Sin novedad','Vacaciones','Incapacidad','Permiso','Licencia','Calamidad doméstica','Ausencia','Otra'];

const SERVER_STATE = @json($state);
let S;
if(SERVER_STATE) S = SERVER_STATE;
try{ if(!S) S = JSON.parse(localStorage.getItem(KEY)) }catch(e){}
if(!S) S = { personas:[], reportes:{}, responsable:'' };
const save = () => {
  for(const f in S.reportes){ const r = S.reportes[f]; if(!r.filas.length && String(r.entregados??'').trim()==='') delete S.reportes[f]; }
  try{ localStorage.setItem(KEY, JSON.stringify(S)); }catch(e){ toast('No se pudo guardar. Descargue un respaldo.','warn'); }
  if(typeof FECHA !== 'undefined' && FECHA && S.reportes[FECHA]){
    const r = S.reportes[FECHA];
    fetch(@json(route('copacabana.cierres.store')), {
      method:'POST',
      headers:{
        'Content-Type':'application/json',
        'Accept':'application/json',
        'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
      },
      credentials:'same-origin',
      body:JSON.stringify({
        fecha:FECHA,
        cerrado:!!r.cerrado,
        cabecera:{personas:S.personas,responsable:S.responsable,entregados:r.entregados??''},
        filas:r.filas||[]
      })
    }).catch(() => toast('No se pudo sincronizar con el servidor.','warn'));
  }
};
const $ = s => document.querySelector(s);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const id = () => Math.random().toString(36).slice(2,10);
const n = v => { const x = parseFloat(v); return isFinite(x) ? x : 0; };
const fmt = v => Math.round(v).toLocaleString('es-CO');
const hoy = () => { const d = new Date(); d.setMinutes(d.getMinutes()-d.getTimezoneOffset()); return d.toISOString().slice(0,10); };
const larga = f => { const s = new Date(f+'T12:00').toLocaleDateString('es-CO',{weekday:'long',day:'numeric',month:'long',year:'numeric'}); return s[0].toUpperCase()+s.slice(1); };
const persona = pid => S.personas.find(p => p.id === pid);
const nombre = pid => persona(pid)?.nombre || '';
function toast(m, c=''){ const t = $('#toast'); t.textContent = m; t.className = 'show '+c; clearTimeout(t.h); t.h = setTimeout(()=>t.className=c, 3000); }
function ask(msg, yesTxt, onYes, val){
  const inp = $('#minp'); inp.style.display = val === undefined ? 'none' : ''; inp.value = val ?? '';
  inp.onkeydown = e => { if(e.key === 'Enter') $('#myes').click(); };
  $('#mtxt').textContent = msg; $('#myes').textContent = yesTxt || 'Confirmar'; $('#mbg').classList.add('show');
  if(val !== undefined) setTimeout(() => { inp.focus(); inp.select(); }, 50);
  $('#myes').onclick = () => { $('#mbg').classList.remove('show'); onYes(inp.value); };
  $('#mno').onclick = () => $('#mbg').classList.remove('show');
}
function download(blob, name){ const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = name; a.click(); setTimeout(()=>URL.revokeObjectURL(a.href), 800); }

let FECHA = hoy();
const rep = f => S.reportes[f] || (S.reportes[f] = { filas:[], responsable:S.responsable||'' });

/* nav */
document.querySelectorAll('nav button').forEach(b => b.onclick = () => {
  document.querySelectorAll('nav button').forEach(x => x.classList.toggle('active', x===b));
  document.querySelectorAll('.view').forEach(v => v.classList.toggle('active', v.id==='v-'+b.dataset.v));
  ({registro:renderReg, personal:renderPers, historial:renderHist})[b.dataset.v]();
});

/* ---------- Registro ---------- */
function renderReg(){
  $('#fecha').value = FECHA;
  const r = rep(FECHA); $('#resp').value = r.responsable || ''; $('#entregados').value = r.entregados ?? '';
  const activos = S.personas.filter(p => p.activo).sort((a,b)=>a.nombre.localeCompare(b.nombre));
  $('#tb').innerHTML = r.filas.length ? r.filas.map((f,i) => {
    const opts = activos.slice(); const cur = persona(f.pid); if(cur && !cur.activo) opts.unshift(cur);
    const nov = f.nov && f.nov !== 'Sin novedad';
    return `<tr data-i="${i}">
      <td class="muted">${i+1}</td>
      <td><select data-k="pid"><option value="">— Seleccione —</option>${opts.map(p=>`<option value="${p.id}" ${p.id===f.pid?'selected':''}>${esc(p.nombre)}</option>`).join('')}</select></td>
      <td><select data-k="turno"><option value="">—</option>${TURNOS.map(t=>`<option ${t===f.turno?'selected':''}>${t}</option>`).join('')}</select></td>
      <td><input type="number" min="0" inputmode="numeric" data-k="cierres" value="${esc(f.cierres)}" placeholder="0" ${nov?'disabled':''}></td>
      <td><div style="display:flex;gap:8px;align-items:center"><div class="tg"><button data-log="1" class="${f.log?'on':''}">Sí</button><button data-log="0" class="${f.log?'':'on'}">No</button></div>${f.log?`<input type="number" min="0" inputmode="numeric" data-k="entregas" value="${esc(f.entregas??'')}" placeholder="# entregas" title="¿Cuántas entregas hizo en el turno?" style="width:100px">`:''}</div></td>
      <td><select data-k="nov" class="${nov?'nov':''}">${NOVEDADES.map(x=>`<option ${x===(f.nov||'Sin novedad')?'selected':''}>${x}</option>`).join('')}</select></td>
      <td><button class="x" data-del title="Quitar">✕</button></td></tr>`;
  }).join('') : `<tr><td colspan="7" class="empty">${S.personas.some(p=>p.activo) ? 'Agregue las personas que trabajaron hoy.' : 'Primero registre el personal en la pestaña “Personal”.'}</td></tr>`;
  const cerrado = !!r.cerrado;
  $('#tb').querySelectorAll('select,input,button').forEach(el => el.disabled = cerrado);
  $('#tb').querySelectorAll('[data-del]').forEach(el => el.style.visibility = cerrado ? 'hidden' : '');
  $('#resp').disabled = cerrado; $('#entregados').disabled = cerrado; $('#addAll').style.display = $('#addRow').style.display = cerrado ? 'none' : '';
  $('#lockMsg').style.display = cerrado ? 'block' : 'none';
  $('#barAbierto').style.display = cerrado ? 'none' : 'flex'; $('#barCerrado').style.display = cerrado ? 'flex' : 'none';
  if(cerrado) $('#cerradoTxt').textContent = '🔒 Registro cerrado · ' + new Date(r.cerrado).toLocaleString('es-CO',{dateStyle:'medium',timeStyle:'short'});
  kpis();
}
function calc(r){
  const c = { entregas:0, total:0, personas:new Set(), log:0, nov:0, turnos:{} }; TURNOS.forEach(t => c.turnos[t]=0);
  r.filas.forEach(f => { if(!f.pid) return; c.personas.add(f.pid); c.total += n(f.cierres); if(f.turno) c.turnos[f.turno] += n(f.cierres); if(f.log){ c.log++; c.entregas += n(f.entregas); } if(f.nov && f.nov!=='Sin novedad') c.nov++; });
  return c;
}
function kpis(){
  const r = rep(FECHA), c = calc(r);
  $('#kpis').innerHTML = `<div class="kpi main"><div class="v">${fmt(c.total)}</div><div class="l">Cierres producidos</div></div>` +
    `<div class="kpi" style="background:var(--teal-l);border-color:var(--teal)"><div class="v">${String(r.entregados??'').trim()===''?'—':fmt(n(r.entregados))}</div><div class="l">Entregados al cliente</div></div>` +
    TURNOS.map(t => `<div class="kpi"><div class="v">${fmt(c.turnos[t])}</div><div class="l">${t}</div></div>`).join('') +
    `<div class="kpi"><div class="v">${c.log}</div><div class="l">Hicieron logística</div></div><div class="kpi"><div class="v">${fmt(c.entregas)}</div><div class="l">Entregas realizadas</div></div><div class="kpi"><div class="v">${c.nov}</div><div class="l">Con novedad</div></div>`;
}
$('#tb').addEventListener('input', e => {
  const k = e.target.dataset.k; if(!k) return;
  const f = rep(FECHA).filas[e.target.closest('tr').dataset.i]; f[k] = e.target.value;
  if(k === 'pid' && f.pid && rep(FECHA).filas.filter(x => x.pid === f.pid).length > 1) toast(nombre(f.pid) + ' ya está en el registro de hoy.','warn');
  if(k === 'nov'){ if(f.nov !== 'Sin novedad') f.cierres = ''; save(); renderReg(); return; }
  save(); kpis();
});
$('#tb').addEventListener('click', e => {
  const tr = e.target.closest('tr'); if(!tr) return; const r = rep(FECHA);
  if(e.target.dataset.log){ const fl = r.filas[tr.dataset.i]; fl.log = e.target.dataset.log === '1'; if(!fl.log) fl.entregas = ''; save(); renderReg(); if(fl.log){ const inp = document.querySelector(`tr[data-i="${tr.dataset.i}"] [data-k=entregas]`); if(inp) inp.focus(); } }
  if(e.target.hasAttribute('data-del')){ r.filas.splice(tr.dataset.i,1); save(); renderReg(); }
});
const nueva = pid => ({ pid:pid||'', turno:'', cierres:'', log:false, entregas:'', nov:'Sin novedad' });
$('#addRow').onclick = () => { rep(FECHA).filas.push(nueva()); save(); renderReg(); };
$('#addAll').onclick = () => {
  const r = rep(FECHA); const ya = new Set(r.filas.map(f => f.pid));
  const faltan = S.personas.filter(p => p.activo && !ya.has(p.id)).sort((a,b)=>a.nombre.localeCompare(b.nombre));
  if(!faltan.length){ toast(S.personas.some(p=>p.activo) ? 'Todo el personal ya está en el registro.' : 'Primero registre el personal.','warn'); return; }
  r.filas = r.filas.filter(f => f.pid); faltan.forEach(p => r.filas.push(nueva(p.id))); save(); renderReg();
};
$('#fecha').onchange = e => { if(e.target.value){ FECHA = e.target.value; renderReg(); } };
$('#entregados').oninput = e => { rep(FECHA).entregados = e.target.value; save(); kpis(); };
$('#resp').oninput = e => { rep(FECHA).responsable = e.target.value; S.responsable = e.target.value; save(); };

/* ---------- Personal ---------- */
function renderPers(){
  const act = S.personas.filter(p => p.activo).sort((a,b)=>a.nombre.localeCompare(b.nombre));
  const ret = S.personas.filter(p => !p.activo).sort((a,b)=>a.nombre.localeCompare(b.nombre));
  $('#pCount').textContent = `(${act.length})`;
  $('#pList').innerHTML = act.length ? act.map(p => `<tr><td><b>${esc(p.nombre)}</b></td><td style="text-align:right;white-space:nowrap"><button class="btn ghost sm" data-edit="${p.id}">✏️ Editar</button> <button class="btn danger sm" data-ret="${p.id}">Retirar</button></td></tr>`).join('') : `<tr><td class="empty">Aún no hay personal registrado.</td></tr>`;
  $('#retCard').style.display = ret.length ? '' : 'none';
  $('#rList').innerHTML = ret.map(p => `<tr><td class="muted">${esc(p.nombre)}</td><td style="text-align:right;white-space:nowrap"><button class="btn ghost sm" data-edit="${p.id}">✏️ Editar</button> <button class="btn ghost sm" data-act="${p.id}">Reactivar</button></td></tr>`).join('');
}
$('#pAdd').onclick = () => {
  const nm = $('#pNombre').value.trim().replace(/\s+/g,' ');
  if(!nm){ toast('Escriba el nombre.','warn'); return; }
  const ex = S.personas.find(p => p.nombre.toLowerCase() === nm.toLowerCase());
  if(ex){ if(ex.activo){ toast('Esa persona ya existe.','warn'); return; } ex.activo = true; }
  else S.personas.push({ id:id(), nombre:nm, activo:true });
  save(); $('#pNombre').value = ''; $('#pNombre').focus(); renderPers(); toast('Agregado: ' + nm);
};
$('#pNombre').onkeydown = e => { if(e.key === 'Enter') $('#pAdd').click(); };
$('#v-personal').addEventListener('click', e => {
  const r = e.target.dataset.ret, a = e.target.dataset.act, ed = e.target.dataset.edit;
  if(ed){ const p = persona(ed); ask('Corregir el nombre:', 'Guardar', v => {
    const nm = v.trim().replace(/\s+/g,' ');
    if(!nm){ toast('El nombre no puede quedar vacío.','warn'); return; }
    if(S.personas.some(x => x.id !== p.id && x.nombre.toLowerCase() === nm.toLowerCase())){ toast('Ya existe otra persona con ese nombre.','warn'); return; }
    p.nombre = nm; save(); renderPers(); toast('Nombre actualizado.'); }, p.nombre); }
  if(r){ const p = persona(r); ask(`¿Retirar a ${p.nombre}?\nDejará de aparecer en el registro diario. Su historial se conserva.`, 'Retirar', () => { p.activo = false; save(); renderPers(); toast(p.nombre + ' quedó retirado.'); }); }
  if(a){ persona(a).activo = true; save(); renderPers(); }
});

/* ---------- Historial ---------- */
const MESES = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
function isoWeek(f){ const d = new Date(f+'T12:00:00'); const day = (d.getDay()+6)%7; d.setDate(d.getDate()-day+3);
  const y = d.getFullYear(); const j = new Date(y,0,4,12); const w = 1 + Math.round(((d-j)/864e5 - 3 + (j.getDay()+6)%7)/7); return { y, w }; }
function weekRange(y, w){ const j = new Date(y,0,4,12); const mon = new Date(j); mon.setDate(j.getDate() - (j.getDay()+6)%7 + (w-1)*7);
  const sun = new Date(mon); sun.setDate(mon.getDate()+6); const iso = d => { const x = new Date(d); x.setMinutes(x.getMinutes()-x.getTimezoneOffset()); return x.toISOString().slice(0,10); }; return [iso(mon), iso(sun)]; }
function weeksInYear(y){ return isoWeek(y+'-12-28').w; }
const corta = f => new Date(f+'T12:00').toLocaleDateString('es-CO',{day:'numeric',month:'short'});
const semLbl = f => { const k = isoWeek(f); return `S${String(k.w).padStart(2,'0')}-${k.y}`; };
const mesLbl = f => MESES[+f.slice(5,7)-1] + ' ' + f.slice(0,4);
function fechasData(){ return Object.keys(S.reportes).filter(f => S.reportes[f].cerrado && S.reportes[f].filas.some(x => x.pid)).sort(); }

function renderHist(){
  const fs = fechasData();
  $('#hList').innerHTML = fs.length ? fs.slice().reverse().map(f => { const c = calc(S.reportes[f]);
    return `<tr><td><b>${larga(f)}</b></td><td class="muted">${semLbl(f)}</td><td style="text-align:right">${fmt(c.total)}</td><td style="text-align:right">${String(S.reportes[f].entregados??'').trim()===''?'—':fmt(n(S.reportes[f].entregados))}</td><td style="text-align:right">${c.personas.size}</td>
      <td style="text-align:right;white-space:nowrap"><button class="btn ghost sm" data-h="abrir" data-f="${f}">Abrir</button> <button class="btn ghost sm" data-h="pdf" data-f="${f}">PDF</button> <button class="btn ghost sm" data-h="xls" data-f="${f}">Excel</button></td></tr>`; }).join('')
    : `<tr><td colspan="6" class="empty">Aún no hay días registrados.</td></tr>`;
  renderSel();
}
function anios(){ const ys = new Set(fechasData().map(f => +f.slice(0,4))); ys.add(+hoy().slice(0,4)); return [...ys].sort((a,b)=>b-a); }
function renderSel(){
  const t = $('#hTipo').value, H = hoy(), y0 = +H.slice(0,4), yOpt = sel => anios().map(y => `<option ${y===sel?'selected':''}>${y}</option>`).join('');
  let h = '';
  if(t==='dia') h = `<div class="field"><label>Fecha</label><input type="date" id="hD" value="${H}"></div>`;
  if(t==='semana'){ const k = isoWeek(H); h = `<div class="field"><label>Año</label><select id="hY">${yOpt(k.y)}</select></div><div class="field"><label>Semana</label><select id="hW"></select></div>`; }
  if(t==='mes') h = `<div class="field"><label>Año</label><select id="hY">${yOpt(y0)}</select></div><div class="field"><label>Mes</label><select id="hM">${MESES.map((m,i)=>`<option value="${i+1}" ${i+1===+H.slice(5,7)?'selected':''}>${m}</option>`).join('')}</select></div>`;
  if(t==='anio') h = `<div class="field"><label>Año</label><select id="hY">${yOpt(y0)}</select></div>`;
  if(t==='rango') h = `<div class="field"><label>Desde</label><input type="date" id="hA" value="${H.slice(0,8)}01"></div><div class="field"><label>Hasta</label><input type="date" id="hB" value="${H}"></div>`;
  $('#hSel').innerHTML = h;
  if(t==='semana') fillWeeks(isoWeek(H).w);
  info();
}
function fillWeeks(sel){ const y = +$('#hY').value; const conData = new Set(fechasData().map(f => isoWeek(f)).filter(k => k.y===y).map(k => k.w));
  let o = ''; for(let w=1; w<=weeksInYear(y); w++){ const [a,b] = weekRange(y,w); o += `<option value="${w}" ${w===sel?'selected':''}>Semana ${w} · ${corta(a)} – ${corta(b)}${conData.has(w)?' ●':''}</option>`; }
  $('#hW').innerHTML = o; }
function periodo(){
  const t = $('#hTipo').value; let a, b, nombre;
  if(t==='dia'){ a = b = $('#hD').value; nombre = larga(a); }
  if(t==='semana'){ const y = +$('#hY').value, w = +$('#hW').value; [a,b] = weekRange(y,w); nombre = `Semana ${w} de ${y} (${corta(a)} – ${corta(b)})`; }
  if(t==='mes'){ const y = $('#hY').value, m = $('#hM').value.padStart(2,'0'); a = `${y}-${m}-01`; b = `${y}-${m}-31`; nombre = `${MESES[+m-1]} ${y}`; }
  if(t==='anio'){ const y = $('#hY').value; a = `${y}-01-01`; b = `${y}-12-31`; nombre = `Año ${y}`; }
  if(t==='rango'){ a = $('#hA').value; b = $('#hB').value; nombre = `Del ${a} al ${b}`; }
  const fechas = (a && b && a <= b) ? fechasData().filter(f => f >= a && f <= b) : [];
  const slug = nombre.replace(/[()–]/g,'').replace(/[^0-9A-Za-zÁÉÍÓÚáéíóúñÑ]+/g,'_').replace(/_+$/,'');
  return { t, a, b, nombre, fechas, slug };
}
function info(){ const p = periodo(); $('#hInfo').textContent = p.fechas.length ? `${p.nombre}: ${p.fechas.length} día(s) con registro.` : `${p.nombre}: no hay días registrados en este periodo.`; }
$('#hTipo').onchange = renderSel;
$('#hSel').addEventListener('change', e => { if(e.target.id==='hY' && $('#hW')) fillWeeks(+$('#hW').value); info(); });
$('#hList').addEventListener('click', e => { const b = e.target.dataset; if(!b.h) return;
  if(b.h==='abrir'){ FECHA = b.f; document.querySelector('nav button[data-v=registro]').click(); }
  if(b.h==='pdf') safePdf(b.f); if(b.h==='xls') xlsGo(b.f); });

/* consolidado */
function consolidar(fechas){
  const det = [], porP = {}, porD = [];
  fechas.forEach(f => { const r = S.reportes[f]; const c = calc(r);
    porD.push({ f, total:c.total, ent: String(r.entregados??'').trim()===''?null:n(r.entregados), t:TURNOS.map(t => c.turnos[t]), lab:new Set(r.filas.filter(x => x.pid && (!x.nov||x.nov==='Sin novedad')).map(x=>x.pid)).size, log:c.log, entregas:c.entregas, nov:c.nov, resp:r.responsable||'' });
    r.filas.forEach(x => { if(!x.pid) return; const nov = x.nov && x.nov!=='Sin novedad'; const ci = nov ? 0 : n(x.cierres); const nm = nombre(x.pid);
      det.push({ f, sem:semLbl(f), mes:mesLbl(f), anio:+f.slice(0,4), nombre:nm, turno:x.turno||'Sin turno', cierres:nov?null:ci, log:x.log?'Sí':'No', entregas:x.log?n(x.entregas):null, nov:x.nov||'Sin novedad', resp:r.responsable||'' });
      const p = porP[x.pid] || (porP[x.pid] = { nombre:nm, activo:persona(x.pid)?.activo, lab:0, total:0, max:0, min:Infinity, t:TURNOS.map(()=>0), log:0, entregas:0, nov:{}, reg:0 });
      p.reg++; if(x.log){ p.log++; p.entregas += n(x.entregas); }
      if(nov) p.nov[x.nov] = (p.nov[x.nov]||0) + 1;
      else { p.lab++; p.total += ci; p.max = Math.max(p.max, ci); p.min = Math.min(p.min, ci); const ti = TURNOS.indexOf(x.turno); if(ti>=0) p.t[ti] += ci; }
    }); });
  const personas = Object.values(porP).map(p => ({ ...p, prom: p.lab ? p.total/p.lab : 0, min: p.min===Infinity ? 0 : p.min })).sort((a,b) => b.total - a.total);
  // tendencia: granularidad según duración
  const span = fechas.length ? (new Date(fechas[fechas.length-1]) - new Date(fechas[0]))/864e5 : 0;
  const gran = span <= 31 ? 'dia' : span <= 190 ? 'semana' : 'mes';
  const key = f => gran==='dia' ? f : gran==='semana' ? semLbl(f) : f.slice(0,7);
  const lbl = k => gran==='dia' ? corta(k) : gran==='semana' ? k : MESES[+k.slice(5,7)-1].slice(0,3)+' '+k.slice(0,4);
  const cols = [...new Set(fechas.map(key))];
  const tend = {}; det.forEach(d => { if(d.cierres==null) return; const k = key(d.f); (tend[d.nombre] = tend[d.nombre] || {})[k] = (tend[d.nombre][k]||0) + d.cierres; });
  const total = personas.reduce((a,p)=>a+p.total,0), lab = personas.reduce((a,p)=>a+p.lab,0);
  return { det, personas, porD, gran, cols, colLbl:cols.map(lbl), tend, kpi:{ total, ent: porD.reduce((a,d)=>a+(d.ent||0),0), dias:fechas.length, promDia: fechas.length ? total/fechas.length : 0, promTurno: lab ? total/lab : 0, lab,
    nov: det.filter(d => d.nov!=='Sin novedad').length, log: det.filter(d => d.log==='Sí').length, entregas: det.reduce((a,d)=>a+(d.entregas||0),0), personas:personas.length } };
}
const novTxt = o => Object.entries(o).map(([k,v]) => `${k} (${v})`).join(', ');

$('#hXls').onclick = async () => {
  const p = periodo(); if(!p.fechas.length){ toast('No hay días registrados en ese periodo.','warn'); return; }
  if(!window.ExcelJS){ toast('Se necesita conexión a internet para generar el Excel.','warn'); return; }
  const C = consolidar(p.fechas), K = C.kpi;
  const wb = new ExcelJS.Workbook(); wb.creator = 'INTRAPLAS S.A.S.'; const logo = wb.addImage({ base64:LOGO, extension:'png' });
  const bd = { style:'thin', color:{argb:'FFDCE9EA'} }, B = { top:bd, left:bd, bottom:bd, right:bd }, fill = a => ({ type:'pattern', pattern:'solid', fgColor:{argb:a} });
  function sheet(name, title, heads, rows, widths, o={}){
    const ws = wb.addWorksheet(name, { views:[{ state:'frozen', ySplit:6, xSplit:o.xSplit||0 }] });
    widths.forEach((w,i) => ws.getColumn(i+1).width = w);
    const nc = Math.max(heads.length, 6);
    for(let r=1;r<=5;r++) for(let c=1;c<=nc;c++) ws.getCell(r,c).fill = fill('FFF5FBFB');
    ws.addImage(logo, { tl:{col:0.15,row:0.3}, ext:{width:150,height:55} });
    const tc = o.titleCol || 3;
    ws.getCell(1,tc).value = title; ws.getCell(1,tc).font = { bold:true, size:14, color:{argb:'FF3C4A4E'} };
    ws.getCell(2,tc).value = 'In-house Haceb · Cierres magnéticos · ' + p.nombre; ws.getCell(2,tc).font = { color:{argb:'FF5A7275'} };
    ws.getCell(3,tc).value = `${K.dias} día(s) con registro · ${fmt(K.total)} cierres · Generado ${new Date().toLocaleDateString('es-CO')}`; ws.getCell(3,tc).font = { size:9, color:{argb:'FF5A7275'} };
    heads.forEach((h,i) => { const c = ws.getCell(6,i+1); c.value = h; c.font = { bold:true, color:{argb:'FFFFFFFF'} }; c.fill = fill('FF3C4A4E'); c.border = B; c.alignment = { horizontal:'center', vertical:'middle', wrapText:true }; });
    ws.getRow(6).height = 32;
    rows.forEach((v,ri) => { const row = ws.getRow(7+ri); v.forEach((x,ci) => { const c = row.getCell(ci+1); c.value = x; c.border = B; if(ri%2) c.fill = fill('FFF5FBFB');
      if(typeof x === 'number'){ c.numFmt = o.dec?.includes(ci) ? '#,##0.0' : o.pct?.includes(ci) ? '0%' : '#,##0'; }
      if(o.novCol === ci && x && x !== 'Sin novedad') c.font = { bold:true, color:{argb:'FFB7791F'} }; }); });
    if(o.tot){ const row = ws.getRow(7+rows.length); o.tot.forEach((x,ci) => { const c = row.getCell(ci+1); c.value = x; c.border = B; c.fill = fill('FFA8D5D8'); c.font = { bold:true, color:{argb:'FF3C4A4E'} }; if(typeof x==='number') c.numFmt = o.dec?.includes(ci) ? '#,##0.0' : '#,##0'; }); }
    ws.autoFilter = { from:{row:6,column:1}, to:{row:6+rows.length,column:heads.length} };
    return ws;
  }
  // 1 productividad por persona
  sheet('Productividad por persona', 'Productividad por persona',
    ['Persona','Estado','Turnos laborados','Total cierres','Promedio por turno','Máximo en un turno','Mínimo en un turno', ...TURNOS.map(t=>'Cierres '+t), '% del total','Turnos con logística','Entregas realizadas','Días con novedad','Detalle de novedades'],
    C.personas.map(x => [x.nombre, x.activo===false?'Retirado':'Activo', x.lab, x.total, x.lab?x.prom:null, x.lab?x.max:null, x.lab?x.min:null, ...x.t, K.total? x.total/K.total : 0, x.log, x.entregas, Object.values(x.nov).reduce((a,b)=>a+b,0), novTxt(x.nov)]),
    [30,11,12,13,13,13,13,13,13,13,10,12,12,12,40],
    { dec:[4], pct:[10], tot:['TOTAL','',K.lab,K.total,K.promTurno,'','', ...TURNOS.map((t,i)=>C.personas.reduce((a,x)=>a+x.t[i],0)), '', K.log, K.entregas, K.nov, ''] });
  // 2 tendencia
  const gl = { dia:'por día', semana:'por semana', mes:'por mes' }[C.gran];
  sheet('Tendencia', 'Cierres por persona ' + gl, ['Persona', ...C.colLbl, 'Total'],
    C.personas.map(x => [x.nombre, ...C.cols.map(k => C.tend[x.nombre]?.[k] ?? null), x.total]),
    [30, ...C.cols.map(()=>11), 13],
    { xSplit:1, titleCol:3, tot:['TOTAL', ...C.cols.map(k => C.personas.reduce((a,x)=>a+(C.tend[x.nombre]?.[k]||0),0)), K.total] });
  // 3 resumen por día
  sheet('Resumen por día', 'Resumen por día', ['Fecha','Semana','Mes','Total producido','Entregados al cliente', ...TURNOS, 'Personas que laboraron','Promedio por persona','Con logística','Entregas realizadas','Novedades','Responsable'],
    C.porD.map(d => [d.f, semLbl(d.f), mesLbl(d.f), d.total, d.ent, ...d.t, d.lab, d.lab ? d.total/d.lab : null, d.log, d.entregas, d.nov, d.resp]),
    [12,11,15,13,13,11,11,11,13,13,12,12,11,26],
    { dec:[9], tot:['TOTAL','','',K.total, K.ent, ...TURNOS.map((t,i)=>C.porD.reduce((a,d)=>a+d.t[i],0)), '', K.promTurno, K.log, K.entregas, K.nov, ''] });
  // 4 detalle
  sheet('Detalle', 'Detalle de registros', ['Fecha','Semana','Mes','Año','Persona','Turno','Cierres','Logística','Entregas','Novedad','Responsable'],
    C.det.map(d => [d.f, d.sem, d.mes, d.anio, d.nombre, d.turno, d.cierres, d.log, d.entregas, d.nov, d.resp]),
    [12,11,15,7,30,11,11,10,10,18,26], { novCol:9 });
  wb.getWorksheet('Detalle').getColumn(4).numFmt = '0';
  const buf = await wb.xlsx.writeBuffer();
  download(new Blob([buf],{type:'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'}), `Historico_Cierres_InHouse_Haceb_${p.slug}.xlsx`);
  toast('Excel consolidado descargado.');
};

$('#hPdf').onclick = () => {
  const p = periodo(); if(!p.fechas.length){ toast('No hay días registrados en ese periodo.','warn'); return; }
  if(!window.jspdf){ toast('Se necesita conexión a internet para generar el PDF.','warn'); return; }
  const C = consolidar(p.fechas), K = C.kpi;
  const { jsPDF } = window.jspdf; const d = new jsPDF({ orientation:'landscape', unit:'mm', format:'a4', compress:true });
  const W = 297, M = 12, SL=[60,74,78], SL2=[90,114,117], TL=[168,213,216], BG=[245,251,251], BG1=[231,244,252];
  const st = { styles:{fontSize:8.5, cellPadding:1.8, textColor:SL, lineColor:[220,233,234], lineWidth:.2}, headStyles:{fillColor:SL, textColor:255}, footStyles:{fillColor:TL, textColor:SL, fontStyle:'bold'}, alternateRowStyles:{fillColor:BG}, margin:{left:M,right:M}, theme:'grid', showFoot:'lastPage', showHead:'everyPage' };
  d.setFillColor(...BG); d.rect(0,0,W,32,'F'); d.setFillColor(...TL); d.circle(W-8,-6,30,'F'); d.setFillColor(...BG1); d.circle(W-48,4,12,'F');
  d.addImage(LOGO,'PNG',M,8,44,44*283/761);
  d.setFont('helvetica','bold'); d.setFontSize(15); d.setTextColor(...SL); d.text('Histórico de productividad · Cierres magnéticos', 64, 14);
  d.setFont('helvetica','normal'); d.setFontSize(10); d.setTextColor(...SL2); d.text('In-house Haceb  ·  ' + p.nombre, 64, 20.5);
  d.text(`${K.dias} día(s) con registro`, 64, 26);
  const k = [['Cierres producidos',fmt(K.total)],['Entregados al cliente',fmt(K.ent)],['Promedio por día',fmt(K.promDia)],['Prom. persona-turno',fmt(K.promTurno)],['Turnos laborados',fmt(K.lab)],['Entregas realizadas',fmt(K.entregas)],['Novedades',String(K.nov)]];
  const kw = (W-2*M-(k.length-1)*4)/k.length; let y = 38;
  k.forEach((x,i) => { const X = M+i*(kw+4); d.setFillColor(...(i?BG1:SL)); d.roundedRect(X,y,kw,17,3,3,'F');
    d.setFont('helvetica','bold'); d.setFontSize(14); d.setTextColor(...(i?SL:[255,255,255])); d.text(x[1],X+4,y+8);
    d.setFont('helvetica','normal'); d.setFontSize(7.5); d.setTextColor(...(i?SL2:TL)); d.text(x[0],X+4,y+13.5); });
  y += 26;
  d.setFont('helvetica','bold'); d.setFontSize(11.5); d.setTextColor(...SL); d.text('Productividad por persona', M, y);
  d.autoTable({ ...st, startY:y+3,
    head:[['#','Persona','Turnos lab.','Total cierres','Prom./turno','Máx.','Mín.', ...TURNOS, '% total','Logística','Entregas','Novedades']],
    body: C.personas.map((x,i) => [i+1, x.nombre + (x.activo===false?' (retirado)':''), x.lab, fmt(x.total), x.lab?fmt(x.prom):'—', x.lab?fmt(x.max):'—', x.lab?fmt(x.min):'—', ...x.t.map(fmt), K.total?Math.round(x.total/K.total*100)+'%':'—', x.log, fmt(x.entregas), novTxt(x.nov)||'—']),
    foot:[['','TOTAL',K.lab,fmt(K.total),fmt(K.promTurno),'','', ...TURNOS.map((t,i)=>fmt(C.personas.reduce((a,x)=>a+x.t[i],0))),'100%',K.log,fmt(K.entregas),K.nov]],
    columnStyles:{0:{cellWidth:8,halign:'center'},1:{fontStyle:'bold',cellWidth:48},2:{halign:'right'},3:{halign:'right'},4:{halign:'right'},5:{halign:'right'},6:{halign:'right'},7:{halign:'right'},8:{halign:'right'},9:{halign:'right'},10:{halign:'right'},11:{halign:'center'},12:{halign:'right'},13:{cellWidth:46}} });
  y = d.lastAutoTable.finalY + 10; if(y > 170){ d.addPage(); y = 16; }
  d.setFont('helvetica','bold'); d.setFontSize(11.5); d.setTextColor(...SL); d.text('Resumen por día', M, y);
  d.autoTable({ ...st, startY:y+3, head:[['Fecha','Semana','Producidos','Entregados', ...TURNOS, 'Laboraron','Prom./persona','Logística','Entregas','Novedades']],
    body: C.porD.map(x => [larga(x.f), semLbl(x.f), fmt(x.total), x.ent==null?'—':fmt(x.ent), ...x.t.map(fmt), x.lab, x.lab?fmt(x.total/x.lab):'—', x.log, fmt(x.entregas), x.nov]),
    foot:[['TOTAL','',fmt(K.total),fmt(K.ent), ...TURNOS.map((t,i)=>fmt(C.porD.reduce((a,x)=>a+x.t[i],0))),'',fmt(K.promTurno),K.log,fmt(K.entregas),K.nov]],
    columnStyles:{0:{cellWidth:62},2:{halign:'right'},3:{halign:'right'},4:{halign:'right'},5:{halign:'right'},6:{halign:'right'},7:{halign:'right'},8:{halign:'right'},9:{halign:'center'},10:{halign:'right'},11:{halign:'center'}} });
  const np = d.getNumberOfPages();
  for(let i=1;i<=np;i++){ d.setPage(i); d.setFillColor(...SL); d.rect(0,203,W,7,'F'); d.setFontSize(7.5); d.setTextColor(255,255,255);
    d.text('INTRAPLAS S.A.S.  ·  www.intraplas.com  ·  Generado ' + new Date().toLocaleDateString('es-CO'), M, 207.5); d.text(`Página ${i} de ${np}`, W-M, 207.5, {align:'right'}); }
  d.save(`Historico_Cierres_InHouse_Haceb_${p.slug}.pdf`); toast('PDF consolidado descargado.');
};

/* ---------- Datos para informes ---------- */
function filasInforme(f){
  const ord = t => t ? TURNOS.indexOf(t) : 99;
  return rep(f).filas.filter(x => x.pid).map(x => ({ nombre:nombre(x.pid), turno:x.turno||'Sin turno', cierres:(x.nov&&x.nov!=='Sin novedad')?0:n(x.cierres), log:x.log?'Sí':'No', entregas:x.log?n(x.entregas):null, nov:x.nov||'Sin novedad' }))
    .sort((a,b) => ord(a.turno==='Sin turno'?'':a.turno) - ord(b.turno==='Sin turno'?'':b.turno) || a.nombre.localeCompare(b.nombre));
}
function revisar(f, go){
  const r = rep(f); if(!r.filas.some(x => x.pid)){ toast('Este día no tiene registros.','warn'); return; }
  const av = [];
  if(String(r.entregados ?? '').trim() === '') av.push('Falta el número de cierres entregados al cliente');
  r.filas.forEach(x => { if(!x.pid) return; const nov = x.nov && x.nov!=='Sin novedad';
    if(!x.turno && !nov) av.push(`${nombre(x.pid)}: falta el turno`);
    if(!nov && String(x.cierres).trim()==='') av.push(`${nombre(x.pid)}: falta el número de cierres`);
    if(x.log && String(x.entregas??'').trim()==='') av.push(`${nombre(x.pid)}: hizo logística pero falta el número de entregas`); });
  if(!av.length) go(); else ask('Revise antes de enviar:\n\n• ' + av.join('\n• ') + '\n\n¿Descargar de todas formas?', 'Descargar igual', go);
}
const base = f => `Informe_Cierres_InHouse_Haceb_${f}`;

/* ---------- PDF ---------- */
function pdf(f){
  if(!window.jspdf){ toast('Se necesita conexión a internet para generar el PDF.','warn'); return; }
  revisar(f, () => pdfGo(f));
}
function pdfGo(f){
  if(!window.jspdf) throw new Error('sin conexión');
  const { jsPDF } = window.jspdf; const d = new jsPDF({ unit:'mm', format:'a4', compress:true });
  const W = 210, M = 14, SL=[60,74,78], SL2=[90,114,117], TL=[168,213,216], BG=[245,251,251], BG1=[231,244,252];
  const r = rep(f), c = calc(r), filas = filasInforme(f);
  d.setFillColor(...BG); d.rect(0,0,W,34,'F'); d.setFillColor(...TL); d.circle(W-6,-8,28,'F'); d.setFillColor(...BG1); d.circle(W-44,6,10,'F');
  d.addImage(LOGO,'PNG',M,9,42,42*283/761);
  d.setFont('helvetica','bold'); d.setFontSize(14); d.setTextColor(...SL); d.text('Registro diario · Cierres magnéticos', 62, 15);
  d.setFont('helvetica','normal'); d.setFontSize(9.5); d.setTextColor(...SL2);
  d.text('In-house Haceb  ·  ' + larga(f), 62, 21); d.text('Responsable: ' + (r.responsable || '—'), 62, 26.5);
  // KPIs
  const ent = String(r.entregados??'').trim()===''?'—':fmt(n(r.entregados));
  const k = [['Cierres producidos', fmt(c.total)], ['Entregados al cliente', ent], ['Hicieron logística', String(c.log)], ['Entregas realizadas', fmt(c.entregas)], ['Novedades', String(c.nov)], ...TURNOS.map(t => ['Producido ' + t, fmt(c.turnos[t])])];
  const per = 5, kw = (W-2*M-(per-1)*3)/per; let y = 40;
  k.forEach((x,i) => { const X = M + (i%per)*(kw+3), Y = y + Math.floor(i/per)*18; d.setFillColor(...(i?BG1:SL)); d.roundedRect(X,Y,kw,15,2.5,2.5,'F');
    d.setFont('helvetica','bold'); d.setFontSize(12.5); d.setTextColor(...(i?SL:[255,255,255])); d.text(x[1], X+3, Y+7);
    d.setFont('helvetica','normal'); d.setFontSize(7.5); d.setTextColor(...(i?SL2:TL)); d.text(x[0], X+3, Y+12); });
  y += Math.ceil(k.length/per)*18 + 5;
  d.autoTable({ startY:y, margin:{left:M,right:M}, theme:'grid',
    head:[['#','Persona','Turno','Cierres','Logística','Entregas','Novedad']],
    body: filas.map((x,i) => [i+1, x.nombre, x.turno, x.nov==='Sin novedad'?fmt(x.cierres):'—', x.log, x.entregas==null?'—':fmt(x.entregas), x.nov]),
    foot:[['','TOTAL','',fmt(c.total),String(c.log),fmt(c.entregas),String(c.nov)+' novedad(es)']],
    styles:{fontSize:9.5, cellPadding:2.2, textColor:SL, lineColor:[220,233,234], lineWidth:.2},
    headStyles:{fillColor:SL, textColor:255}, footStyles:{fillColor:TL, textColor:SL, fontStyle:'bold'}, alternateRowStyles:{fillColor:BG},
    columnStyles:{0:{cellWidth:9,halign:'center'},1:{fontStyle:'bold'},2:{cellWidth:24},3:{cellWidth:22,halign:'right'},4:{cellWidth:20,halign:'center'},5:{cellWidth:20,halign:'right'},6:{cellWidth:38}},
    didParseCell: e => { if(e.section==='body' && e.column.index===6 && e.cell.raw!=='Sin novedad'){ e.cell.styles.textColor=[183,121,31]; e.cell.styles.fontStyle='bold'; } } });
  y = d.lastAutoTable.finalY + 22; if(y > 270){ d.addPage(); y = 30; }
  d.setDrawColor(...SL2); d.line(M,y,M+70,y); d.setFontSize(9); d.setTextColor(...SL2); d.text('Firma responsable: ' + (r.responsable||''), M, y+5);
  const np = d.getNumberOfPages();
  for(let i=1;i<=np;i++){ d.setPage(i); d.setFillColor(...SL); d.rect(0,290,W,7,'F'); d.setFontSize(7.5); d.setTextColor(255,255,255);
    d.text('INTRAPLAS S.A.S.  ·  www.intraplas.com', M, 294.5); d.text(`Página ${i} de ${np}`, W-M, 294.5, {align:'right'}); }
  d.save(base(f)+'.pdf'); toast('PDF descargado.');
}

/* ---------- Excel ---------- */
function xls(f){ revisar(f, () => xlsGo(f)); }
async function xlsGo(f){
  const r = rep(f), c = calc(r), filas = filasInforme(f);
  if(!window.ExcelJS){
    const csv = [['Fecha','Persona','Turno','Cierres','Logística','Novedad'], ...filas.map(x => [f,x.nombre,x.turno,x.cierres,x.log,x.nov])].map(l => l.map(v => `"${String(v).replace(/"/g,'""')}"`).join(';')).join('\r\n');
    download(new Blob(['\ufeff'+csv],{type:'text/csv'}), base(f)+'.csv'); toast('Sin internet: se descargó en CSV (abre en Excel).','warn'); return;
  }
  const wb = new ExcelJS.Workbook(); wb.creator = 'INTRAPLAS S.A.S.';
  const ws = wb.addWorksheet('Registro', { views:[{state:'frozen', ySplit:5}] });
  const bd = { style:'thin', color:{argb:'FFDCE9EA'} }, B = { top:bd, left:bd, bottom:bd, right:bd };
  const fill = a => ({ type:'pattern', pattern:'solid', fgColor:{argb:a} });
  [6,34,14,12,12,12,22].forEach((w,i) => ws.getColumn(i+1).width = w);
  for(let i=1;i<=4;i++) for(let j=1;j<=6;j++) ws.getCell(i,j).fill = fill('FFF5FBFB');
  ws.addImage(wb.addImage({ base64:LOGO, extension:'png' }), { tl:{col:0.2,row:0.3}, ext:{width:160,height:59} });
  ws.getCell('C1').value = 'Registro diario · Cierres magnéticos'; ws.getCell('C1').font = { bold:true, size:14, color:{argb:'FF3C4A4E'} };
  ws.getCell('C2').value = 'In-house Haceb · ' + larga(f); ws.getCell('C2').font = { color:{argb:'FF5A7275'} };
  ws.getCell('C3').value = 'Responsable: ' + (r.responsable || '—'); ws.getCell('C3').font = { color:{argb:'FF5A7275'} };
  const H = ['#','Persona','Turno','Cierres','Logística','Entregas','Novedad'];
  H.forEach((h,i) => { const x = ws.getCell(5,i+1); x.value = h; x.font = { bold:true, color:{argb:'FFFFFFFF'} }; x.fill = fill('FF3C4A4E'); x.border = B; x.alignment = { horizontal:'center' }; });
  filas.forEach((x,i) => { const row = ws.getRow(6+i);
    [i+1, x.nombre, x.turno, x.nov==='Sin novedad'?x.cierres:null, x.log, x.entregas, x.nov].forEach((v,j) => { const cl = row.getCell(j+1); cl.value = v; cl.border = B;
      if(i%2) cl.fill = fill('FFF5FBFB'); if(j===3||j===5) cl.numFmt = '#,##0'; if(j===0||j===4) cl.alignment = { horizontal:'center' };
      if(j===6 && v!=='Sin novedad') cl.font = { bold:true, color:{argb:'FFB7791F'} }; }); });
  const tr = ws.getRow(6+filas.length);
  ['','TOTAL','',c.total,c.log+' Sí',c.entregas,c.nov+' novedad(es)'].forEach((v,j) => { const cl = tr.getCell(j+1); cl.value = v; cl.border = B; cl.fill = fill('FFA8D5D8'); cl.font = { bold:true, color:{argb:'FF3C4A4E'} }; if(j===3||j===5) cl.numFmt = '#,##0'; });
  ws.autoFilter = { from:'A5', to:{ row:5+filas.length, column:7 } };
  // resumen por turno
  let y = 8 + filas.length;
  ['Turno','Cierres','Personas'].forEach((h,i) => { const cl = ws.getCell(y, i+2); cl.value = h; cl.font = { bold:true, color:{argb:'FFFFFFFF'} }; cl.fill = fill('FF5A7275'); cl.border = B; });
  TURNOS.forEach((t,i) => { const per = new Set(r.filas.filter(x => x.pid && x.turno===t).map(x=>x.pid)).size;
    [t, c.turnos[t], per].forEach((v,j) => { const cl = ws.getCell(y+1+i, j+2); cl.value = v; cl.border = B; if(j===1) cl.numFmt = '#,##0'; }); });
  const ye = y + TURNOS.length + 2;
  [['Total producido', c.total], ['Cierres entregados al cliente', String(r.entregados??'').trim()===''?null:n(r.entregados)]].forEach((x,i) => {
    const a = ws.getCell(ye+i, 2), b2 = ws.getCell(ye+i, 3); a.value = x[0]; b2.value = x[1]; b2.numFmt = '#,##0';
    [a,b2].forEach(cl => { cl.border = B; cl.font = { bold:true, color:{argb:'FF3C4A4E'} }; cl.fill = fill(i ? 'FFA8D5D8' : 'FFE7F4FC'); }); });
  const buf = await wb.xlsx.writeBuffer();
  download(new Blob([buf],{type:'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'}), base(f)+'.xlsx'); toast('Excel descargado.');
}
const safePdf = f => { try{ pdfGo(f); }catch(e){ toast('Se necesita conexión a internet para generar el PDF.','warn'); } };
$('#pdf').onclick = () => safePdf(FECHA);
$('#cerrar').onclick = () => {
  const f = FECHA;
  revisar(f, () => ask(`¿Cerrar el registro del ${larga(f)}?\n\nSe guardará en el histórico y se descargarán el PDF y el Excel. Después solo se podrá modificar reabriéndolo.`, 'Cerrar y descargar', async () => {
    const r = rep(f); r.cerrado = new Date().toISOString(); save(); renderReg();
    try{ pdfGo(f); await new Promise(res => setTimeout(res, 700)); await xlsGo(f); toast('Registro cerrado. Se descargaron el PDF y el Excel.'); }
    catch(e){ toast('El día quedó cerrado, pero no se pudieron generar los archivos. Revise la conexión y use los botones PDF / Excel.','warn'); }
  }));
};
$('#reabrir').onclick = () => ask(`¿Reabrir el registro del ${larga(FECHA)} para corregirlo?\n\nSaldrá del histórico hasta que se vuelva a cerrar.`, 'Reabrir', () => { delete rep(FECHA).cerrado; save(); renderReg(); toast('Registro reabierto.'); });
$('#xls').onclick = () => xlsGo(FECHA);

renderReg();
</script>
</body>
</html>
