<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contabilidad Cuesta</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
/* ── Reset & Variables ──────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --primary:   #1a56db;
  --primary-d: #1e429f;
  --success:   #057a55;
  --danger:    #c81e1e;
  --warning:   #b43403;
  --info:      #1c64f2;
  --bg:        #f3f4f6;
  --sidebar:   #111827;
  --card:      #ffffff;
  --border:    #e5e7eb;
  --text:      #111827;
  --text-m:    #6b7280;
  --radius:    10px;
  --shadow:    0 1px 4px rgba(0,0,0,.08);
}
body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); }

/* ── Layout ─────────────────────────────────────────── */
.app { display: flex; min-height: 100vh; }
.sidebar {
  width: 230px; background: var(--sidebar); color: #fff;
  display: flex; flex-direction: column; flex-shrink: 0;
  position: fixed; top: 0; left: 0; height: 100vh; z-index: 100;
}
.sidebar-brand {
  padding: 22px 20px 18px; border-bottom: 1px solid #374151;
  font-size: 1.1rem; font-weight: 700; letter-spacing: .3px;
  display: flex; align-items: center; gap: 10px;
}
.sidebar-brand svg { flex-shrink: 0; }
.sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }
.nav-item {
  display: flex; align-items: center; gap: 10px;
  padding: 11px 20px; cursor: pointer; font-size: .92rem;
  border-left: 3px solid transparent; transition: all .18s;
  color: #d1d5db;
}
.nav-item:hover { background: #1f2937; color: #fff; }
.nav-item.active { background: #1f2937; color: #fff; border-left-color: var(--primary); }
.sidebar-footer { padding: 16px 20px; border-top: 1px solid #374151; font-size: .78rem; color: #6b7280; }

.main { margin-left: 230px; flex: 1; display: flex; flex-direction: column; }
.topbar {
  background: var(--card); border-bottom: 1px solid var(--border);
  padding: 14px 28px; display: flex; align-items: center; justify-content: space-between;
  position: sticky; top: 0; z-index: 50;
}
.topbar h1 { font-size: 1.15rem; font-weight: 700; }
.page { display: none; padding: 28px; }
.page.active { display: block; }

/* ── Cards ──────────────────────────────────────────── */
.card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 22px; }
.card-title { font-size: .85rem; font-weight: 600; color: var(--text-m); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; }
.card-value { font-size: 2rem; font-weight: 800; line-height: 1.1; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px; margin-bottom: 28px; }
.stat-card { border-radius: var(--radius); padding: 20px; color: #fff; }
.stat-card.blue   { background: linear-gradient(135deg,#1a56db,#3f83f8); }
.stat-card.green  { background: linear-gradient(135deg,#057a55,#31c48d); }
.stat-card.red    { background: linear-gradient(135deg,#c81e1e,#f05252); }
.stat-card.orange { background: linear-gradient(135deg,#b43403,#ff8a4c); }
.stat-card.purple { background: linear-gradient(135deg,#6c2bd9,#a4cafe); }
.stat-card.teal   { background: linear-gradient(135deg,#036672,#16bdca); }
.stat-icon { font-size: 1.8rem; margin-bottom: 8px; }
.stat-label { font-size: .8rem; opacity: .85; margin-bottom: 4px; }
.stat-value { font-size: 1.8rem; font-weight: 800; }

/* ── Charts ─────────────────────────────────────────── */
.charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px; }
.chart-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 22px; }
.chart-title { font-weight: 700; font-size: 1rem; margin-bottom: 16px; color: var(--text); }
.chart-wrap { position: relative; height: 260px; }
@media(max-width: 900px) { .charts-grid { grid-template-columns: 1fr; } }

/* ── Tabla ──────────────────────────────────────────── */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: .9rem; }
th { background: #f9fafb; padding: 11px 14px; text-align: left; font-weight: 600; font-size: .8rem; color: var(--text-m); border-bottom: 1px solid var(--border); white-space: nowrap; }
td { padding: 11px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #f9fafb; }

/* ── Badges ─────────────────────────────────────────── */
.badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 9999px; font-size: .75rem; font-weight: 600; }
.badge-green  { background: #d1fae5; color: #065f46; }
.badge-red    { background: #fee2e2; color: #991b1b; }
.badge-yellow { background: #fef3c7; color: #92400e; }
.badge-blue   { background: #dbeafe; color: #1e40af; }
.badge-gray   { background: #f3f4f6; color: #374151; }

/* ── Forms ──────────────────────────────────────────── */
.form-group { margin-bottom: 16px; }
.form-group label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: 6px; }
.form-control {
  width: 100%; padding: 9px 12px; border: 1px solid var(--border);
  border-radius: 7px; font-size: .9rem; color: var(--text);
  transition: border .18s; background: #fff;
}
.form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,86,219,.12); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 9px 18px; border-radius: 7px; font-size: .88rem; font-weight: 600;
  cursor: pointer; border: none; transition: all .18s;
}
.btn-primary { background: var(--primary); color: #fff; }
.btn-primary:hover { background: var(--primary-d); }
.btn-success { background: var(--success); color: #fff; }
.btn-danger  { background: var(--danger);  color: #fff; }
.btn-outline { background: #fff; color: var(--text); border: 1px solid var(--border); }
.btn-outline:hover { background: var(--bg); }
.btn-sm { padding: 5px 12px; font-size: .8rem; }

/* ── Modal ──────────────────────────────────────────── */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,.45);
  display: flex; align-items: center; justify-content: center;
  z-index: 999; opacity: 0; pointer-events: none; transition: opacity .2s;
}
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal { background: #fff; border-radius: var(--radius); padding: 28px; width: 100%; max-width: 480px; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
.modal-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; }
.modal-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }

/* ── Toolbar ────────────────────────────────────────── */
.toolbar { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
.toolbar-left { display: flex; align-items: center; gap: 10px; flex: 1; }
.search-box { position: relative; }
.search-box input { padding-left: 34px; min-width: 220px; }
.search-box svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-m); }

/* ── Alerts ─────────────────────────────────────────── */
.alert { padding: 12px 16px; border-radius: 8px; font-size: .88rem; font-weight: 500; margin-bottom: 16px; }
.alert-success { background: #d1fae5; color: #065f46; }
.alert-error   { background: #fee2e2; color: #991b1b; }

/* ── Year selector ──────────────────────────────────── */
.year-btn {
  padding: 7px 14px; border: 1px solid var(--border); border-radius: 7px;
  background: #fff; font-weight: 600; cursor: pointer; font-size: .88rem;
  transition: all .18s;
}
.year-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }

/* ── Progress bar ───────────────────────────────────── */
.progress { background: #e5e7eb; border-radius: 9999px; height: 6px; overflow: hidden; min-width: 80px; }
.progress-bar { height: 100%; border-radius: 9999px; transition: width .3s; }

/* ── Toast ──────────────────────────────────────────── */
#toast {
  position: fixed; bottom: 24px; right: 24px; z-index: 9999;
  padding: 12px 20px; border-radius: 9px; color: #fff; font-weight: 600;
  font-size: .9rem; opacity: 0; transition: opacity .3s; pointer-events: none;
  box-shadow: 0 4px 20px rgba(0,0,0,.25);
}
#toast.show { opacity: 1; }
#toast.success-t { background: var(--success); }
#toast.error-t   { background: var(--danger); }

/* ── Loading ────────────────────────────────────────── */
.spinner { display: inline-block; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.loading-row td { text-align: center; color: var(--text-m); padding: 40px; }

/* ── Responsive ─────────────────────────────────────── */
@media(max-width: 768px) {
  .sidebar { width: 60px; }
  .sidebar-brand span, .nav-item span { display: none; }
  .main { margin-left: 60px; }
  .form-row { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: repeat(2,1fr); }
}
</style>
</head>
<body>
<div class="app">

<!-- ── Sidebar ── -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
    <span>Contabilidad<br><small style="font-weight:400;font-size:.75rem;opacity:.7">Cuesta</small></span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-item active" onclick="navigate('dashboard')">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      <span>Dashboard</span>
    </div>
    <div class="nav-item" onclick="navigate('pagos')">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M12 6v6l4 2"/></svg>
      <span>Pagos / Cuotas</span>
    </div>
    <div class="nav-item" onclick="navigate('movimientos')">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3h18v4H3zM3 10h18v4H3zM3 17h18v4H3z"/></svg>
      <span>Movimientos</span>
    </div>
    <div class="nav-item" onclick="navigate('graficas')">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
      <span>Gráficas</span>
    </div>
    <div class="nav-item" onclick="navigate('config')">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
      <span>Configuración</span>
    </div>
  </nav>
  <div class="sidebar-footer">v1.0 © <?= date('Y') ?></div>
</aside>

<!-- ── Main ── -->
<div class="main">
  <div class="topbar">
    <h1 id="pageTitle">Dashboard</h1>
    <div style="display:flex;gap:10px;align-items:center;">
      <span id="yearDisplay" style="font-size:.85rem;color:var(--text-m)"></span>
      <button class="btn btn-primary btn-sm" id="topAddBtn" onclick="openQuickAdd()" style="display:none">
        ＋ Agregar
      </button>
    </div>
  </div>

  <!-- ── Dashboard ── -->
  <div class="page active" id="page-dashboard">
    <div class="toolbar" style="margin-bottom:20px;">
      <div id="yearSelector" style="display:flex;gap:8px;flex-wrap:wrap;"></div>
    </div>
    <div class="stats-grid" id="statsGrid"></div>
    <div class="charts-grid">
      <div class="chart-card">
        <div class="chart-title">📊 Estado de Pagos</div>
        <div class="chart-wrap"><canvas id="chartDonut"></canvas></div>
      </div>
      <div class="chart-card">
        <div class="chart-title">💰 Comparativa por Año</div>
        <div class="chart-wrap"><canvas id="chartBar"></canvas></div>
      </div>
    </div>
    <div class="card">
      <div class="chart-title" style="margin-bottom:12px;">📋 Resumen de Caja</div>
      <div id="cajaResumen"></div>
    </div>
  </div>

  <!-- ── Pagos ── -->
  <div class="page" id="page-pagos">
    <div class="toolbar">
      <div class="toolbar-left">
        <div class="search-box">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          <input class="form-control search-box" id="searchPagos" placeholder="Buscar domicilio..." oninput="filterPagos()">
        </div>
        <div id="yearSelectorPagos" style="display:flex;gap:8px;flex-wrap:wrap;"></div>
      </div>
      <button class="btn btn-primary" onclick="openPagoModal()">＋ Registrar Pago</button>
    </div>
    <div class="card">
      <div class="table-wrap">
        <table id="tablePagos">
          <thead><tr>
            <th>#</th><th>Domicilio</th><th>Monto Recibido</th><th>Monto Anual</th>
            <th>Falta por Pagar</th><th>Estado</th><th>Observaciones</th><th>Actualizado</th><th>Acción</th>
          </tr></thead>
          <tbody id="tbodyPagos"><tr class="loading-row"><td colspan="9">Cargando...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ── Movimientos ── -->
  <div class="page" id="page-movimientos">
    <div class="toolbar">
      <div class="toolbar-left">
        <strong style="font-size:1rem;">Movimientos Contables</strong>
      </div>
      <button class="btn btn-primary" onclick="openMovModal()">＋ Nuevo Movimiento</button>
    </div>
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;" id="movStats"></div>
    <div class="card">
      <div class="table-wrap">
        <table id="tableMov">
          <thead><tr>
            <th>Fecha</th><th>Concepto</th><th>Tipo</th><th>Monto</th><th>Acciones</th>
          </tr></thead>
          <tbody id="tbodyMov"><tr class="loading-row"><td colspan="5">Cargando...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ── Gráficas ── -->
  <div class="page" id="page-graficas">
    <div class="charts-grid" style="grid-template-columns:1fr 1fr;">
      <div class="chart-card">
        <div class="chart-title">🏠 Distribución por Estado (Año Actual)</div>
        <div id="yearSelectorGraf" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;"></div>
        <div class="chart-wrap"><canvas id="chartPie"></canvas></div>
      </div>
      <div class="chart-card">
        <div class="chart-title">📈 Recaudación vs Esperada por Año</div>
        <div class="chart-wrap"><canvas id="chartLine"></canvas></div>
      </div>
    </div>
    <div class="charts-grid" style="grid-template-columns:1fr;">
      <div class="chart-card">
        <div class="chart-title">🏘 Monto Recibido por Domicilio</div>
        <div id="yearSelectorGraf2" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;"></div>
        <div style="position:relative;height:320px;"><canvas id="chartDomicilio"></canvas></div>
      </div>
    </div>
  </div>

  <!-- ── Config ── -->
  <div class="page" id="page-config">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
      <div class="card">
        <div class="chart-title" style="margin-bottom:14px;">Configurar Año / Cuota</div>
        <div class="form-group"><label>Año</label><input class="form-control" type="number" id="cfgAnio" value="<?= date('Y') ?>" min="2020" max="2099"></div>
        <div class="form-group"><label>Monto Anual ($)</label><input class="form-control" type="number" id="cfgMonto" value="180" step="0.01"></div>
        <button class="btn btn-primary" onclick="saveAnio()">Guardar Año</button>
      </div>
      <div class="card">
        <div class="chart-title" style="margin-bottom:14px;">Agregar Casa / Domicilio</div>
        <div class="form-group"><label>Número de Domicilio</label><input class="form-control" type="number" id="cfgDomicilio" placeholder="Ej. 163"></div>
        <button class="btn btn-primary" onclick="saveCasa()">Agregar Casa</button>
      </div>
    </div>
    <div class="card">
      <div class="chart-title" style="margin-bottom:14px;">Años Configurados</div>
      <div class="table-wrap">
        <table id="tableAnios">
          <thead><tr><th>Año</th><th>Monto Anual</th></tr></thead>
          <tbody id="tbodyAnios"></tbody>
        </table>
      </div>
    </div>
    <div class="card" style="margin-top:20px;">
      <div class="chart-title" style="margin-bottom:14px;">🗄 Script SQL de Instalación</div>
      <p style="font-size:.85rem;color:var(--text-m);margin-bottom:10px;">Ejecuta este SQL en tu PostgreSQL para crear la base de datos:</p>
      <code style="display:block;background:#1f2937;color:#a5f3fc;padding:14px;border-radius:8px;font-size:.8rem;white-space:pre-wrap;">psql -U postgres -c "CREATE DATABASE contabilidad_cuesta;"
psql -U postgres -d contabilidad_cuesta -f schema.sql</code>
    </div>
  </div>
</div>
</div>

<!-- ── Modales ── -->
<div class="modal-overlay" id="modalPago">
  <div class="modal">
    <div class="modal-title">💰 Registrar / Actualizar Pago</div>
    <div id="alertPago"></div>
    <div class="form-row">
      <div class="form-group"><label>Domicilio</label>
        <select class="form-control" id="pDomicilio"></select>
      </div>
      <div class="form-group"><label>Año</label>
        <select class="form-control" id="pAnio"></select>
      </div>
    </div>
    <div class="form-group"><label>Monto Recibido ($)</label>
      <input class="form-control" type="number" id="pMonto" step="0.01" min="0" placeholder="0.00">
    </div>
    <div class="form-group"><label>Observaciones</label>
      <input class="form-control" id="pObs" placeholder="Ej. Pago anual cubierto">
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modalPago')">Cancelar</button>
      <button class="btn btn-primary" onclick="savePago()">Guardar</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modalMov">
  <div class="modal">
    <div class="modal-title">📝 Nuevo Movimiento</div>
    <div id="alertMov"></div>
    <div class="form-row">
      <div class="form-group"><label>Fecha</label>
        <input class="form-control" type="date" id="mFecha">
      </div>
      <div class="form-group"><label>Tipo</label>
        <select class="form-control" id="mTipo">
          <option value="ingreso">💚 Ingreso</option>
          <option value="egreso">🔴 Egreso</option>
        </select>
      </div>
    </div>
    <div class="form-group"><label>Concepto</label>
      <input class="form-control" id="mConcepto" placeholder="Descripción del movimiento">
    </div>
    <div class="form-group"><label>Monto ($)</label>
      <input class="form-control" type="number" id="mMonto" step="0.01" min="0.01">
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modalMov')">Cancelar</button>
      <button class="btn btn-primary" onclick="saveMov()">Guardar</button>
    </div>
  </div>
</div>

<div id="toast"></div>

<script>
// ─────────────────────────────────────────────────────────────
// Estado global
// ─────────────────────────────────────────────────────────────
const API = 'api.php';
let state = {
  anio: new Date().getFullYear(),
  anios: [],
  casas: [],
  pagosData: [],
  charts: {}
};

// ─────────────────────────────────────────────────────────────
// Utilidades
// ─────────────────────────────────────────────────────────────
const $ = id => document.getElementById(id);
const fmt = n => '$' + parseFloat(n||0).toLocaleString('es-MX', {minimumFractionDigits:2,maximumFractionDigits:2});

async function api(action, params = {}) {
  const qs = new URLSearchParams({action, ...params});
  const r = await fetch(`${API}?${qs}`);
  return r.json();
}
async function apiPost(action, body) {
  const r = await fetch(`${API}?action=${action}`, {
    method: 'POST', headers: {'Content-Type':'application/json'},
    body: JSON.stringify(body)
  });
  return r.json();
}
async function apiDelete(action, id) {
  return fetch(`${API}?action=${action}&id=${id}`, {method:'DELETE'}).then(r=>r.json());
}

function toast(msg, type='success') {
  const t = $('toast');
  t.textContent = msg;
  t.className = `show ${type}-t`;
  setTimeout(() => t.className = '', 2800);
}
function openModal(id)  { $(id).classList.add('open'); }
function closeModal(id) { $(id).classList.remove('open'); }

function getStatusBadge(recibido, anual) {
  const r = parseFloat(recibido), a = parseFloat(anual);
  if (r >= a)       return `<span class="badge badge-green">✓ Cubierto</span>`;
  if (r > a)        return `<span class="badge badge-blue">↑ Saldo Favor</span>`;
  if (r > 0)        return `<span class="badge badge-yellow">⚠ Parcial</span>`;
  return `<span class="badge badge-red">✗ Pendiente</span>`;
}

// ─────────────────────────────────────────────────────────────
// Navegación
// ─────────────────────────────────────────────────────────────
const pageTitles = {
  dashboard: 'Dashboard', pagos: 'Pagos / Cuotas',
  movimientos: 'Movimientos Contables', graficas: 'Gráficas', config: 'Configuración'
};
function navigate(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  $(`page-${page}`).classList.add('active');
  document.querySelector(`[onclick="navigate('${page}')"]`).classList.add('active');
  $('pageTitle').textContent = pageTitles[page];
  $('topAddBtn').style.display = 'none';

  if (page === 'dashboard')    loadDashboard();
  if (page === 'pagos')        { loadPagos(); $('topAddBtn').style.display='flex'; $('topAddBtn').onclick = openPagoModal; }
  if (page === 'movimientos')  { loadMovimientos(); $('topAddBtn').style.display='flex'; $('topAddBtn').onclick = openMovModal; }
  if (page === 'graficas')     loadGraficas();
  if (page === 'config')       loadConfig();
}

// ─────────────────────────────────────────────────────────────
// Selector de año
// ─────────────────────────────────────────────────────────────
function renderYearSelector(containerId, callback) {
  const c = $(containerId);
  if (!c) return;
  c.innerHTML = state.anios.map(a =>
    `<button class="year-btn ${a.anio==state.anio?'active':''}" onclick="${callback}(${a.anio})">${a.anio}</button>`
  ).join('');
}
function setAnio(anio) {
  state.anio = anio;
  loadDashboard();
}
function setAnioPagos(anio) {
  state.anio = anio;
  loadPagos();
}
function setAnioGraf(anio) {
  state.anio = anio;
  renderGrafDistribucion();
  renderGrafDomicilio();
  renderYearSelector('yearSelectorGraf', 'setAnioGraf');
  renderYearSelector('yearSelectorGraf2', 'setAnioGraf');
}

// ─────────────────────────────────────────────────────────────
// Dashboard
// ─────────────────────────────────────────────────────────────
async function loadDashboard() {
  renderYearSelector('yearSelector', 'setAnio');
  $('yearDisplay').textContent = `Año: ${state.anio}`;

  const d = await api('dashboard', {anio: state.anio});
  const pct = d.total_casas > 0 ? Math.round((d.pagadas/d.total_casas)*100) : 0;

  $('statsGrid').innerHTML = `
    <div class="stat-card blue">
      <div class="stat-icon">🏘</div>
      <div class="stat-label">Total Casas</div>
      <div class="stat-value">${d.total_casas}</div>
    </div>
    <div class="stat-card green">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Pagos Cubiertos</div>
      <div class="stat-value">${d.pagadas} <small style="font-size:.9rem">(${pct}%)</small></div>
    </div>
    <div class="stat-card orange">
      <div class="stat-icon">⚠</div>
      <div class="stat-label">Pago Parcial</div>
      <div class="stat-value">${d.parciales}</div>
    </div>
    <div class="stat-card red">
      <div class="stat-icon">❌</div>
      <div class="stat-label">Sin Pago</div>
      <div class="stat-value">${d.sin_pago}</div>
    </div>
    <div class="stat-card purple">
      <div class="stat-icon">↑</div>
      <div class="stat-label">Saldo a Favor</div>
      <div class="stat-value">${d.saldo_favor}</div>
    </div>
    <div class="stat-card teal">
      <div class="stat-icon">💵</div>
      <div class="stat-label">Total Recibido</div>
      <div class="stat-value">${fmt(d.total_recibido)}</div>
    </div>
  `;

  $('cajaResumen').innerHTML = `
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
      <div style="text-align:center;padding:16px;background:#f0fdf4;border-radius:8px;">
        <div style="font-size:.8rem;color:var(--text-m);margin-bottom:4px;">Ingresos Totales</div>
        <div style="font-size:1.4rem;font-weight:800;color:var(--success)">${fmt(d.ingresos_caja)}</div>
      </div>
      <div style="text-align:center;padding:16px;background:#fef2f2;border-radius:8px;">
        <div style="font-size:.8rem;color:var(--text-m);margin-bottom:4px;">Egresos Totales</div>
        <div style="font-size:1.4rem;font-weight:800;color:var(--danger)">${fmt(d.egresos_caja)}</div>
      </div>
      <div style="text-align:center;padding:16px;background:#eff6ff;border-radius:8px;">
        <div style="font-size:.8rem;color:var(--text-m);margin-bottom:4px;">Saldo en Caja</div>
        <div style="font-size:1.4rem;font-weight:800;color:var(--primary)">${fmt(d.saldo_caja)}</div>
      </div>
    </div>
  `;

  // Donut
  destroyChart('chartDonut');
  state.charts.chartDonut = new Chart($('chartDonut'), {
    type: 'doughnut',
    data: {
      labels: ['Cubiertos','Parciales','Sin Pago','Saldo Favor'],
      datasets:[{
        data: [d.pagadas, d.parciales, d.sin_pago, d.saldo_favor],
        backgroundColor: ['#057a55','#b43403','#c81e1e','#1a56db'],
        borderWidth: 2
      }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}} }
  });

  // Bar comparativa
  const comp = await api('comparativa');
  destroyChart('chartBar');
  state.charts.chartBar = new Chart($('chartBar'), {
    type: 'bar',
    data: {
      labels: comp.map(c=>c.anio),
      datasets:[
        { label:'Recibido', data: comp.map(c=>parseFloat(c.total_recibido)), backgroundColor:'#1a56db', borderRadius:5 },
        { label:'Esperado', data: comp.map(c=>parseFloat(c.total_esperado)), backgroundColor:'#d1d5db', borderRadius:5 }
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      scales: { y: { beginAtZero:true, ticks:{ callback: v=>'$'+v.toLocaleString() } } },
      plugins: { legend:{position:'bottom'} }
    }
  });
}

// ─────────────────────────────────────────────────────────────
// Pagos
// ─────────────────────────────────────────────────────────────
async function loadPagos() {
  renderYearSelector('yearSelectorPagos', 'setAnioPagos');
  const data = await api('pagos', {anio: state.anio});
  state.pagosData = data;
  renderPagosTable(data);
}
function renderPagosTable(data) {
  const tb = $('tbodyPagos');
  if (!data.length) { tb.innerHTML = '<tr class="loading-row"><td colspan="9">Sin datos para este año.</td></tr>'; return; }
  tb.innerHTML = data.map((r,i) => {
    const pct = Math.min(100, Math.round((r.monto_recibido/r.monto_anual)*100));
    const fecha = r.updated_at ? new Date(r.updated_at).toLocaleDateString('es-MX') : '-';
    return `<tr>
      <td>${i+1}</td>
      <td><strong>${r.domicilio}</strong></td>
      <td>${fmt(r.monto_recibido)}</td>
      <td>${fmt(r.monto_anual)}</td>
      <td>
        ${fmt(r.falta_por_pagar)}
        <div class="progress" style="margin-top:4px;">
          <div class="progress-bar" style="width:${pct}%;background:${pct>=100?'#057a55':pct>0?'#b43403':'#c81e1e'}"></div>
        </div>
      </td>
      <td>${getStatusBadge(r.monto_recibido, r.monto_anual)}</td>
      <td style="font-size:.82rem;color:var(--text-m)">${r.observaciones||'-'}</td>
      <td style="font-size:.8rem;color:var(--text-m)">${fecha}</td>
      <td><button class="btn btn-outline btn-sm" onclick='editPago(${JSON.stringify(r)})'>Editar</button></td>
    </tr>`;
  }).join('');
}
function filterPagos() {
  const q = $('searchPagos').value.trim();
  if (!q) { renderPagosTable(state.pagosData); return; }
  renderPagosTable(state.pagosData.filter(r => String(r.domicilio).includes(q)));
}
function openPagoModal() {
  $('pDomicilio').innerHTML = state.casas.map(c=>`<option value="${c.domicilio}">${c.domicilio}</option>`).join('');
  $('pAnio').innerHTML = state.anios.map(a=>`<option value="${a.anio}" ${a.anio==state.anio?'selected':''}>${a.anio}</option>`).join('');
  $('pMonto').value = '';
  $('pObs').value = '';
  $('alertPago').innerHTML = '';
  openModal('modalPago');
}
function editPago(r) {
  $('pDomicilio').innerHTML = `<option value="${r.domicilio}">${r.domicilio}</option>`;
  $('pAnio').innerHTML = `<option value="${r.anio}">${r.anio}</option>`;
  $('pMonto').value = r.monto_recibido;
  $('pObs').value = r.observaciones || '';
  $('alertPago').innerHTML = '';
  openModal('modalPago');
}
async function savePago() {
  const body = {
    domicilio: parseInt($('pDomicilio').value),
    anio: parseInt($('pAnio').value),
    monto_recibido: parseFloat($('pMonto').value||0),
    observaciones: $('pObs').value
  };
  const res = await apiPost('save_pago', body);
  if (res.success) { closeModal('modalPago'); toast('Pago guardado ✓'); loadPagos(); loadDashboard(); }
  else $('alertPago').innerHTML = `<div class="alert alert-error">${res.error}</div>`;
}
function openQuickAdd() { openPagoModal(); }

// ─────────────────────────────────────────────────────────────
// Movimientos
// ─────────────────────────────────────────────────────────────
async function loadMovimientos() {
  const data = await api('movimientos', {limit:200});
  const ingresos = data.filter(m=>m.tipo==='ingreso').reduce((s,m)=>s+parseFloat(m.monto),0);
  const egresos  = data.filter(m=>m.tipo==='egreso').reduce((s,m)=>s+parseFloat(m.monto),0);
  $('movStats').innerHTML = `
    <div class="stat-card green"><div class="stat-icon">💚</div><div class="stat-label">Ingresos</div><div class="stat-value">${fmt(ingresos)}</div></div>
    <div class="stat-card red"><div class="stat-icon">🔴</div><div class="stat-label">Egresos</div><div class="stat-value">${fmt(egresos)}</div></div>
    <div class="stat-card blue"><div class="stat-icon">💰</div><div class="stat-label">Saldo</div><div class="stat-value">${fmt(ingresos-egresos)}</div></div>
  `;
  const tb = $('tbodyMov');
  if (!data.length) { tb.innerHTML='<tr class="loading-row"><td colspan="5">Sin movimientos.</td></tr>'; return; }
  tb.innerHTML = data.map(m=>`<tr>
    <td>${new Date(m.fecha+'T12:00:00').toLocaleDateString('es-MX')}</td>
    <td>${m.concepto}</td>
    <td><span class="badge ${m.tipo==='ingreso'?'badge-green':'badge-red'}">${m.tipo==='ingreso'?'↑ Ingreso':'↓ Egreso'}</span></td>
    <td style="font-weight:700;color:${m.tipo==='ingreso'?'var(--success)':'var(--danger)'}">${fmt(m.monto)}</td>
    <td><button class="btn btn-danger btn-sm" onclick="deleteMov(${m.id})">Eliminar</button></td>
  </tr>`).join('');
}
function openMovModal() {
  $('mFecha').value = new Date().toISOString().split('T')[0];
  $('mConcepto').value = ''; $('mMonto').value = ''; $('mTipo').value = 'ingreso';
  $('alertMov').innerHTML = '';
  openModal('modalMov');
}
async function saveMov() {
  const body = { fecha:$('mFecha').value, concepto:$('mConcepto').value, monto:parseFloat($('mMonto').value), tipo:$('mTipo').value };
  const res = await apiPost('save_movimiento', body);
  if (res.success) { closeModal('modalMov'); toast('Movimiento registrado ✓'); loadMovimientos(); }
  else $('alertMov').innerHTML = `<div class="alert alert-error">${res.error}</div>`;
}
async function deleteMov(id) {
  if (!confirm('¿Eliminar este movimiento?')) return;
  const res = await apiDelete('delete_movimiento', id);
  if (res.success) { toast('Eliminado'); loadMovimientos(); }
  else toast('Error al eliminar', 'error');
}

// ─────────────────────────────────────────────────────────────
// Gráficas
// ─────────────────────────────────────────────────────────────
async function loadGraficas() {
  renderYearSelector('yearSelectorGraf', 'setAnioGraf');
  renderYearSelector('yearSelectorGraf2', 'setAnioGraf');
  await renderGrafDistribucion();
  await renderGrafLinea();
  await renderGrafDomicilio();
}
async function renderGrafDistribucion() {
  const d = await api('distribucion', {anio: state.anio});
  destroyChart('chartPie');
  state.charts.chartPie = new Chart($('chartPie'), {
    type: 'pie',
    data: {
      labels:['Cubiertas','Parciales','Pendientes','Saldo Favor'],
      datasets:[{
        data:[d.cubiertas,d.parciales,d.pendientes,d.saldo_favor],
        backgroundColor:['#057a55','#f59e0b','#c81e1e','#1a56db'],
        borderWidth:2
      }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}} }
  });
}
async function renderGrafLinea() {
  const comp = await api('comparativa');
  destroyChart('chartLine');
  state.charts.chartLine = new Chart($('chartLine'), {
    type: 'line',
    data: {
      labels: comp.map(c=>c.anio),
      datasets:[
        { label:'Recaudado', data:comp.map(c=>parseFloat(c.total_recibido)), borderColor:'#1a56db', backgroundColor:'rgba(26,86,219,.1)', fill:true, tension:.4, pointRadius:6 },
        { label:'Esperado',  data:comp.map(c=>parseFloat(c.total_esperado)),  borderColor:'#9ca3af', borderDash:[5,5], tension:.4, pointRadius:4 }
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      scales:{ y:{ beginAtZero:true, ticks:{ callback:v=>'$'+v.toLocaleString() } } },
      plugins:{ legend:{position:'bottom'} }
    }
  });
}
async function renderGrafDomicilio() {
  const data = await api('pagos', {anio: state.anio});
  const labels = data.map(r=>r.domicilio);
  const recibido = data.map(r=>parseFloat(r.monto_recibido));
  const falta    = data.map(r=>Math.max(0,parseFloat(r.falta_por_pagar)));
  destroyChart('chartDomicilio');
  state.charts.chartDomicilio = new Chart($('chartDomicilio'), {
    type: 'bar',
    data: {
      labels,
      datasets:[
        { label:'Recibido', data:recibido, backgroundColor:'#1a56db', borderRadius:3, stack:'s' },
        { label:'Falta',    data:falta,    backgroundColor:'#fca5a5', borderRadius:3, stack:'s' }
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      scales:{ x:{ stacked:true, ticks:{font:{size:9}} }, y:{ stacked:true, beginAtZero:true } },
      plugins:{ legend:{position:'bottom'} }
    }
  });
}
function destroyChart(id) {
  if (state.charts[id]) { state.charts[id].destroy(); delete state.charts[id]; }
}

// ─────────────────────────────────────────────────────────────
// Config
// ─────────────────────────────────────────────────────────────
async function loadConfig() {
  const anios = await api('anios');
  $('tbodyAnios').innerHTML = anios.map(a=>`<tr>
    <td><strong>${a.anio}</strong></td>
    <td>${fmt(a.monto_anual)}</td>
  </tr>`).join('');
}
async function saveAnio() {
  const res = await apiPost('save_anio', { anio: parseInt($('cfgAnio').value), monto_anual: parseFloat($('cfgMonto').value) });
  if (res.success) { toast(res.message); await init(); loadConfig(); }
  else toast(res.error, 'error');
}
async function saveCasa() {
  const res = await apiPost('save_casa', { domicilio: parseInt($('cfgDomicilio').value) });
  if (res.success) { toast('Casa agregada ✓'); await init(); $('cfgDomicilio').value = ''; }
  else toast(res.error, 'error');
}

// ─────────────────────────────────────────────────────────────
// Init
// ─────────────────────────────────────────────────────────────
async function init() {
  const [anios, casas] = await Promise.all([api('anios'), api('casas')]);
  state.anios = anios;
  state.casas = casas;
  if (!state.anios.find(a=>a.anio===state.anio) && state.anios.length)
    state.anio = parseInt(state.anios[0].anio);
}

(async () => {
  await init();
  loadDashboard();
})();

// Cerrar modales al hacer click fuera
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if(e.target===o) o.classList.remove('open'); });
});
</script>
</body>
</html>
