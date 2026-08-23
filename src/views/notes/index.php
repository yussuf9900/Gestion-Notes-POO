<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Saisie des notes — Groupe Scolaire Al Amal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#F7F7F4;
    --card:#FFFFFF;
    --border:#E6E6E1;
    --border-soft:#EDEDE9;
    --ink:#151915;
    --ink-soft:#5B6560;
    --grey:#8A8F8A;
    --green:#2E6B4E;
    --green-dark:#20503A;
    --green-bg:#E7F3EB;
    --green-bg-strong:#DCEEE3;
    --amber:#B8860B;
    --shadow: 0 1px 2px rgba(20,25,20,0.04), 0 8px 24px -12px rgba(20,25,20,0.10);
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    background:var(--bg);
    color:var(--ink);
    font-family:'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    -webkit-font-smoothing:antialiased;
    min-height:100vh;
  }
  .page{max-width:1360px;margin:0 auto;padding:0 40px 64px;}

  header.topbar{
    display:flex;align-items:center;justify-content:space-between;
    padding:22px 40px;
    border-bottom:1px solid var(--border);
    background:var(--bg);
  }
  .top-left{
    display:flex;align-items:center;gap:16px;
  }
  .hamburger-btn{
    display:inline-flex;align-items:center;justify-content:center;
    width:40px;height:40px;border-radius:10px;
    background:var(--card);border:1px solid var(--border);
    color:var(--ink);cursor:pointer;
    transition:background .15s ease, border-color .15s ease;
  }
  .hamburger-btn:hover{
    background:var(--green-bg);border-color:#BFE0CC;color:var(--green-dark);
  }
  .brand{
    font-size:13px;font-weight:800;letter-spacing:.09em;color:var(--ink-soft);
  }
  .top-right{display:flex;align-items:center;gap:18px;}
  .year-pill{
    display:flex;align-items:center;gap:7px;
    padding:7px 14px;border-radius:999px;background:var(--card);
    border:1px solid var(--border);font-size:13px;font-weight:600;color:var(--ink);
  }
  .dot{width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block;}
  .user{display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;}
  .avatar-user{
    width:38px;height:38px;border-radius:50%;background:var(--green-bg);
    color:var(--green-dark);font-weight:800;font-size:13px;
    display:flex;align-items:center;justify-content:center;
  }
  .user-meta{line-height:1.25;}
  .user-name{font-size:13.5px;font-weight:700;color:var(--ink);}
  .user-role{font-size:12px;color:var(--grey);}
  .btn-logout{
    display:inline-flex;align-items:center;gap:6px;
    font-size:12.5px;font-weight:700;color:#A83232;background:#FBECEC;
    padding:8px 14px;border-radius:10px;text-decoration:none;
    transition:background .15s ease;
  }
  .btn-logout:hover{background:#F7D5D5;}

  .flash-banner {
    margin-bottom: 24px;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 14.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .flash-success {
    background: var(--green-bg);
    border: 1px solid #BFE0CC;
    color: var(--green-dark);
  }
  .flash-error {
    background: #FDEDED;
    border: 1px solid #F5C2C2;
    color: #9E2A2A;
  }

  .hero{display:flex;align-items:flex-start;justify-content:space-between;padding:44px 0 30px;flex-wrap:wrap;gap:20px;}
  .eyebrow{
    font-size:12.5px;font-weight:800;letter-spacing:.14em;color:var(--green);
    margin-bottom:10px;
  }
  h1.title{
    font-family:'Baloo 2', 'Plus Jakarta Sans', sans-serif;
    font-size:46px;line-height:1;font-weight:800;margin:0 0 12px;color:var(--ink);
    letter-spacing:-0.01em;
  }
  .subtitle{font-size:15.5px;color:var(--ink-soft);max-width:520px;line-height:1.5;}
  .hero-actions{display:flex;gap:12px;flex-shrink:0;padding-top:6px;}
  .btn{
    display:flex;align-items:center;gap:8px;
    font-family:inherit;font-size:14px;font-weight:700;
    padding:13px 20px;border-radius:12px;cursor:pointer;
    border:1px solid transparent;transition:transform .12s ease, box-shadow .12s ease, background .15s ease;
    white-space:nowrap;text-decoration:none;
  }
  .btn:active{transform:translateY(1px) scale(.99);}
  .btn svg{width:16px;height:16px;flex-shrink:0;}
  .btn-primary{background:var(--green-dark);color:#fff;box-shadow:var(--shadow);}
  .btn-primary:hover{background:#173D2B;}
  .btn-validate{
    background:var(--green);color:#fff;
  }
  .btn-validate:hover{background:var(--green-dark);}

  form.filters-card{
    background:var(--card);border:1px solid var(--border);border-radius:18px;
    box-shadow:var(--shadow);
    padding:26px 28px;
    display:flex;align-items:flex-end;gap:22px;flex-wrap:wrap;
    transition:box-shadow .3s ease, border-color .3s ease;
  }
  .field{display:flex;flex-direction:column;gap:9px;min-width:180px;flex:1 1 180px;}
  .field label{font-size:13.5px;font-weight:700;color:var(--ink);}
  .select-wrap{position:relative;}
  .select-wrap svg{
    position:absolute;right:14px;top:50%;transform:translateY(-50%);
    width:15px;height:15px;color:var(--grey);pointer-events:none;
  }
  select{
    appearance:none;-webkit-appearance:none;
    width:100%;font-family:inherit;font-size:15px;font-weight:600;color:var(--ink);
    background:var(--card);border:1px solid var(--border);border-radius:12px;
    padding:13px 38px 13px 15px;cursor:pointer;
  }
  select:focus-visible, .btn:focus-visible, input:focus-visible{
    outline:2px solid var(--green);outline-offset:2px;
  }

  .validate-field{flex:0 0 auto;min-width:150px;}
  .validate-field label{visibility:hidden;}
  .btn-validate{
    width:100%;justify-content:center;padding:13px 18px;border-radius:12px;font-size:14px;
  }

  .divider{width:1px;align-self:stretch;background:var(--border);margin:0 2px;}
  .stat{display:flex;flex-direction:column;gap:6px;padding-bottom:2px;}
  .stat-label{font-size:13px;color:var(--ink-soft);font-weight:600;}
  .stat-value{font-size:30px;font-weight:800;color:var(--green);}
  .stat-value span{font-size:15px;font-weight:700;color:var(--grey);}

  .table-card{
    margin-top:26px;background:var(--card);border:1px solid var(--border);
    border-radius:18px;box-shadow:var(--shadow);overflow:hidden;
  }
  table{width:100%;border-collapse:collapse;}
  thead th{
    text-align:left;font-size:11.5px;font-weight:800;letter-spacing:.08em;
    color:var(--grey);text-transform:uppercase;
    padding:18px 22px;border-bottom:1px solid var(--border);background:#FCFCFB;
  }
  thead th.num{text-align:left;}
  tbody td{padding:14px 22px;border-bottom:1px solid var(--border-soft);vertical-align:middle;}
  tbody tr:last-child td{border-bottom:none;}
  tbody tr{transition:background .15s ease;}
  tbody tr:hover{background:#FBFCFA;}

  .idx{color:var(--grey);font-weight:600;font-size:14px;width:26px;}
  .eleve-cell{display:flex;align-items:center;gap:12px;}
  .avatar{
    width:38px;height:38px;border-radius:50%;background:var(--green-bg);
    color:var(--green-dark);font-weight:800;font-size:12.5px;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;
  }
  .eleve-name{font-weight:700;font-size:14.5px;color:var(--ink);}
  .eleve-id{font-size:12.5px;color:var(--grey);margin-top:1px;}

  .grade-input{
    width:70px;text-align:center;font-family:inherit;font-weight:700;font-size:14.5px;color:var(--ink);
    background:var(--card);border:1px solid var(--border);border-radius:10px;padding:9px 6px;
  }
  .grade-input.comp{background:var(--green-bg);border-color:#CFE7DA;}
  .grade-input:focus-visible{outline:2px solid var(--green);outline-offset:1px;}

  .moyenne-val{font-weight:800;font-size:16px;color:var(--green);}

  .pill{
    display:inline-flex;align-items:center;gap:7px;
    background:var(--green-bg);color:var(--green-dark);
    font-size:13px;font-weight:700;padding:7px 13px;border-radius:999px;
  }
  .pill .pdot{width:6px;height:6px;border-radius:50%;background:var(--green);}
  .pill.low{background:#FBECEC;color:#A83232;}
  .pill.low .pdot{background:#C24444;}
  .pill.mid{background:#FBF3E4;color:#946A0E;}
  .pill.mid .pdot{background:#C7940E;}

  tfoot td{
    padding:16px 22px;font-size:13px;color:var(--grey);
  }

  .sidebar-toggle-input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }
  .sidebar-drawer-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 999;
    visibility: hidden;
    opacity: 0;
    transition: opacity 0.25s ease, visibility 0.25s ease;
    display: flex;
  }
  .sidebar-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(14, 36, 25, 0.45);
    backdrop-filter: blur(2px);
    cursor: pointer;
  }
  .sidebar-drawer {
    position: relative;
    width: 290px;
    max-width: 85vw;
    height: 100%;
    background: #ffffff;
    box-shadow: 4px 0 24px rgba(0, 0, 0, 0.12);
    display: flex;
    flex-direction: column;
    transform: translateX(-100%);
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1000;
    padding: 24px 20px;
  }
  .sidebar-toggle-input:checked ~ .sidebar-drawer-overlay {
    visibility: visible;
    opacity: 1;
  }
  .sidebar-toggle-input:checked ~ .sidebar-drawer-overlay .sidebar-drawer {
    transform: translateX(0);
  }
  .sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 20px;
    border-bottom: 1px solid #eef2ef;
    margin-bottom: 20px;
  }
  .sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .sidebar-brand-name {
    font-size: 14px;
    font-weight: 800;
    color: #12211a;
  }
  .sidebar-brand-sub {
    font-size: 11px;
    color: #717d75;
  }
  .sidebar-close-btn {
    font-size: 18px;
    font-weight: 700;
    color: #717d75;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 8px;
  }
  .sidebar-close-btn:hover {
    background: #f4f6f4;
    color: #12211a;
  }
  .sidebar-year-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 999px;
    background: var(--green-bg);
    color: var(--green-dark);
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 24px;
    width: fit-content;
  }
  .sidebar-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--green);
  }
  .sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
  }
  .sidebar-nav-title {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #8a958d;
    margin-bottom: 4px;
    text-transform: uppercase;
  }
  .sidebar-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    color: #3b453e;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s ease, color 0.15s ease;
  }
  .sidebar-nav-item:hover {
    background: #f4f6f4;
    color: #12211a;
  }
  .sidebar-nav-item.active {
    background: var(--green-bg);
    color: var(--green-dark);
    font-weight: 700;
  }
  .sidebar-footer {
    padding-top: 20px;
    border-top: 1px solid #eef2ef;
    display: flex;
    flex-direction: column;
    gap: 16px;
  }
  .sidebar-user {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .sidebar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--green-bg);
    color: var(--green-dark);
    font-weight: 800;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .sidebar-user-meta {
    line-height: 1.25;
  }
  .sidebar-user-name {
    font-size: 13.5px;
    font-weight: 700;
    color: #12211a;
  }
  .sidebar-user-role {
    font-size: 12px;
    color: #717d75;
  }
  .sidebar-logout-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 10px;
    background: #FBECEC;
    color: #A83232;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.15s ease;
  }
  .sidebar-logout-btn:hover {
    background: #F7D5D5;
  }

  @media (max-width:900px){
    .page{padding:0 18px 48px;}
    header.topbar{padding:18px;}
    h1.title{font-size:34px;}
    .hero{padding:30px 0 22px;}
    .filters-card{padding:20px;}
    .divider{display:none;}
    .stat{flex:1 1 100%;}
    thead{display:none;}
    table, tbody, tr, td{display:block;width:100%;}
    tbody tr{padding:16px 20px;border-bottom:1px solid var(--border);}
    tbody td{padding:6px 0;border:none;}
    .eleve-cell{margin-bottom:8px;}
    .grade-input{width:80px;}
  }
</style>
</head>
<body>

<input type="checkbox" id="sidebar-toggle" class="sidebar-toggle-input" hidden>

<div class="sidebar-drawer-overlay">
  <label for="sidebar-toggle" class="sidebar-backdrop" title="Fermer le menu"></label>
  <aside class="sidebar-drawer">
    <div class="sidebar-header">
      <div class="sidebar-brand">
        <div>
          <div class="sidebar-brand-name">GROUPE AL AMAL</div>
          <div class="sidebar-brand-sub">Portail de gestion scolaire</div>
        </div>
      </div>
      <label for="sidebar-toggle" class="sidebar-close-btn" title="Fermer le menu">✕</label>
    </div>

    <div class="sidebar-year-pill">
      <span class="sidebar-dot"></span>
      <span><?= htmlspecialchars($data->anneeActiveNom) ?></span>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-nav-title">NAVIGATION</div>
      <a href="/eleves" class="sidebar-nav-item">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span>Gestion des Inscriptions</span>
      </a>

      <a href="/notes" class="sidebar-nav-item active">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <span>Saisie des Notes</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar"><?= htmlspecialchars($data->userInitiales) ?></div>
        <div class="sidebar-user-meta">
          <div class="sidebar-user-name"><?= htmlspecialchars($data->userNomComplet) ?></div>
          <div class="sidebar-user-role"><?= htmlspecialchars($data->userRole) ?></div>
        </div>
      </div>
      <a href="/logout" class="sidebar-logout-btn" title="Se déconnecter">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        <span>Déconnexion</span>
      </a>
    </div>
  </aside>
</div>

<header class="topbar">
  <div class="top-left">
    <label for="sidebar-toggle" class="hamburger-btn" title="Ouvrir le menu">
      <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </label>
    <div class="brand">GROUPE SCOLAIRE AL AMAL</div>
  </div>
  <div class="top-right">
    <div class="year-pill">
      <span class="dot"></span>
      <?= htmlspecialchars($data->anneeActiveNom) ?>
    </div>
    <div class="user">
      <div class="avatar-user"><?= htmlspecialchars($data->userInitiales) ?></div>
      <div class="user-meta">
        <div class="user-name"><?= htmlspecialchars($data->userNomComplet) ?></div>
        <div class="user-role"><?= htmlspecialchars($data->userRole) ?></div>
      </div>
    </div>
    <a href="/logout" class="btn-logout" title="Déconnexion">
      Déconnexion
    </a>
  </div>
</header>

<div class="page">

  <div class="hero">
    <div>
      <div class="eyebrow">PÉDAGOGIE</div>
      <h1 class="title">Saisie des notes</h1>
      <p class="subtitle">Une grille simple, rapide et contrôlée. Les moyennes sont recalculées instantanément.</p>
    </div>
    <div class="hero-actions">
      <button class="btn btn-primary" type="submit" form="notesForm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Enregistrer les notes
      </button>
    </div>
  </div>

  <?= $data->flashSuccessHtml ?>
  <?= $data->flashErrorHtml ?>

  <form method="GET" action="/notes" class="filters-card" id="filtersCard">
    <div class="field">
      <label for="classe">Classe</label>
      <div class="select-wrap">
        <select id="classe" name="classe_id">
          <?php foreach ($data->classeOptions as $c): ?>
            <option value="<?= htmlspecialchars($c->value) ?>" <?= $c->selectedAttr ?>>
              <?= htmlspecialchars($c->label) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <div class="field">
      <label for="matiere">Matière</label>
      <div class="select-wrap">
        <select id="matiere" name="matiere_id">
          <?php foreach ($data->matiereOptions as $m): ?>
            <option value="<?= htmlspecialchars($m->value) ?>" <?= $m->selectedAttr ?>>
              <?= htmlspecialchars($m->label) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <div class="field">
      <label for="periode">Période</label>
      <div class="select-wrap">
        <select id="periode" name="periode_id">
          <?php foreach ($data->periodeOptions as $p): ?>
            <option value="<?= htmlspecialchars($p->value) ?>" <?= $p->selectedAttr ?>>
              <?= htmlspecialchars($p->label) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <div class="field validate-field">
      <label for="validateBtn">Valider</label>
      <button class="btn btn-validate" id="validateBtn" type="submit">
        Valider
      </button>
    </div>

    <div class="divider"></div>

    <div class="stat">
      <div class="stat-label">Moyenne de classe</div>
      <div class="stat-value" id="classAvg"><?= number_format($data->moyenneClasseMatiere, 2, '.', '') ?><span>/20</span></div>
    </div>
  </form>

  <form method="POST" action="/notes/save" id="notesForm">
    <input type="hidden" name="classe_id" value="<?= $data->selectedClasseId ?>">
    <input type="hidden" name="matiere_id" value="<?= $data->selectedMatiereId ?>">
    <input type="hidden" name="periode_id" value="<?= $data->selectedPeriodeId ?>">

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th class="num">Élève</th>
            <th class="num">Devoir 1 /20</th>
            <th class="num">Devoir 2 /20</th>
            <th class="num">Composition /20</th>
            <th class="num">Moyenne</th>
            <th class="num">Appréciation</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($data->items)): ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:32px; color:var(--grey);">
                Aucun élève inscrit dans cette classe pour cette année.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($data->items as $item): ?>
              <tr>
                <td>
                  <div class="eleve-cell">
                    <div class="idx"><?= $item->index ?></div>
                    <div class="avatar"><?= htmlspecialchars($item->initiales) ?></div>
                    <div>
                      <div class="eleve-name"><?= htmlspecialchars($item->nomComplet) ?></div>
                      <div class="eleve-id"><?= htmlspecialchars($item->matricule) ?></div>
                    </div>
                  </div>
                </td>
                <td>
                  <input class="grade-input" type="number" min="0" max="20" step="0.5" 
                         name="notes[<?= $item->inscriptionId ?>][devoir1]" value="<?= htmlspecialchars((string)$item->devoir1) ?>">
                </td>
                <td>
                  <input class="grade-input" type="number" min="0" max="20" step="0.5" 
                         name="notes[<?= $item->inscriptionId ?>][devoir2]" value="<?= htmlspecialchars((string)$item->devoir2) ?>">
                </td>
                <td>
                  <input class="grade-input comp" type="number" min="0" max="20" step="0.5" 
                         name="notes[<?= $item->inscriptionId ?>][composition]" value="<?= htmlspecialchars((string)$item->composition) ?>">
                </td>
                <td>
                  <span class="moyenne-val"><?= number_format($item->moyenne, 2, '.', '') ?></span>
                </td>
                <td>
                  <span class="pill <?= $item->appreciationClass ?>">
                    <span class="pdot"></span>
                    <span class="app-label"><?= htmlspecialchars($item->appreciationLabel) ?></span>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <tr><td colspan="6">Navigation clavier disponible · valeurs limitées de 0 à 20</td></tr>
        </tfoot>
      </table>
    </div>
  </form>

</div>

</body>
</html>
