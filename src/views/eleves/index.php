<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Élèves & inscriptions - École Primaire Al Amal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#0d5c3a',
                            950: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .target-modal {
            display: none;
        }
        .target-modal:target {
            display: flex;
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
            background: #e7f3eb;
            color: #20503a;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 24px;
            width: fit-content;
        }
        .sidebar-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #2e6b4e;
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
            background: #e7f3eb;
            color: #20503a;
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
            background: #e7f3eb;
            color: #20503a;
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
    </style>
</head>
<body class="min-h-full flex flex-col antialiased selection:bg-brand-900 selection:text-white">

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
                <a href="/eleves" class="sidebar-nav-item active">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Gestion des Inscriptions</span>
                </a>

                <a href="/notes" class="sidebar-nav-item">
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

    <header class="bg-white border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <label for="sidebar-toggle" class="cursor-pointer p-2 text-gray-700 hover:text-emerald-800 rounded-lg border border-gray-200/80 hover:bg-gray-50 transition-colors flex items-center justify-center" title="Menu principal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </label>
                <span class="font-bold text-xs md:text-sm text-gray-800 tracking-wider uppercase">
                    ÉCOLE PRIMAIRE AL AMAL
                </span>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50/80 border border-emerald-200/60 text-brand-900 text-xs font-semibold shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span><?= htmlspecialchars($data->anneeActiveNom) ?></span>
                </div>

                <div class="flex items-center gap-2.5 pl-2 border-l border-gray-100">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-brand-900 font-bold text-xs flex items-center justify-center border border-emerald-200/60 shadow-2xs">
                        <?= htmlspecialchars($data->userInitiales) ?>
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-bold text-gray-900 leading-tight"><?= htmlspecialchars($data->userNomComplet) ?></div>
                        <div class="text-[10px] text-gray-400 font-medium"><?= htmlspecialchars($data->userRole) ?></div>
                    </div>
                </div>

                <a href="/logout" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 font-semibold text-xs transition-colors" title="Déconnexion">
                    <span>Déconnexion</span>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <?= $data->flashSuccessHtml ?>
        <?= $data->flashErrorHtml ?>

        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
            <div>
                <span class="text-[11px] font-extrabold text-brand-900 tracking-widest uppercase block mb-1">
                    SCOLARITÉ
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Élèves & inscriptions
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 font-medium mt-1">
                    Gérez le dossier de l'élève de son admission jusqu'à sa sortie de l'établissement.
                </p>
            </div>

            <a href="/inscription?step=1" class="inline-flex items-center justify-center gap-2 bg-brand-950 hover:bg-brand-900 text-white font-semibold text-xs px-4 py-2.5 rounded-lg shadow-sm hover:shadow transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Inscrire un élève</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <a href="/inscription?step=1" class="bg-white p-4 rounded-xl border border-gray-100 shadow-2xs hover:shadow-md transition-all duration-200 cursor-pointer group flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900 group-hover:text-brand-900 transition-colors">Inscription</h3>
                        <p class="text-[11px] text-gray-400 font-medium">Créer un nouveau dossier</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-brand-900 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-2xs hover:shadow-md transition-all duration-200 group flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900 group-hover:text-purple-700 transition-colors">Réinscription</h3>
                        <p class="text-[11px] text-gray-400 font-medium">Passage à la nouvelle année</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-purple-700 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-2xs hover:shadow-md transition-all duration-200 group flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900 group-hover:text-sky-700 transition-colors">Transfert entrant</h3>
                        <p class="text-[11px] text-gray-400 font-medium">Élève venant d'une autre école</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-sky-700 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-2xs hover:shadow-md transition-all duration-200 group flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900 group-hover:text-amber-700 transition-colors">Transfert sortant</h3>
                        <p class="text-[11px] text-gray-400 font-medium">Archiver un départ</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-amber-700 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </div>
        </div>

        <form method="GET" action="/" class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 mb-5">
            <?= $data->hiddenFiltersHtml ?>

            <div class="relative w-full lg:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" value="<?= htmlspecialchars($data->search) ?>" placeholder="Nom, matricule ou responsable..." class="w-full bg-white border border-gray-200/90 rounded-xl py-2.5 pl-9 pr-4 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all shadow-2xs">
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="w-full sm:w-auto">
                    <select name="classe" class="w-full sm:w-auto bg-white border border-gray-200/90 rounded-xl px-3 py-2.5 text-xs font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-2xs cursor-pointer">
                        <?php foreach ($data->classeOptions as $opt): ?>
                            <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                                <?= htmlspecialchars($opt->label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="w-full sm:w-auto">
                    <select name="statut" class="w-full sm:w-auto bg-white border border-gray-200/90 rounded-xl px-3 py-2.5 text-xs font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-2xs cursor-pointer">
                        <?php foreach ($data->statutOptions as $opt): ?>
                            <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                                <?= htmlspecialchars($opt->label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-brand-950 hover:bg-brand-900 text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-2xs transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span>Filtrer</span>
                </button>

                <?= $data->resetButtonHtml ?>

                <span class="text-xs font-semibold text-gray-500 pl-1 whitespace-nowrap">
                    <?= $data->totalItems ?> élève(s)
                </span>
            </div>
        </form>

        <div class="bg-white border border-gray-100 rounded-xl shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-100">
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">ÉLÈVE</th>
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">MATRICULE</th>
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">CLASSE</th>
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">ÉTABLISSEMENT</th>
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">RESPONSABLE</th>
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">STATUT</th>
                            <th scope="col" class="py-3 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider text-right">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100/80">
                        <?= $data->emptyStateHtml ?>
                        <?php foreach ($data->inscriptions as $inscription): ?>
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-brand-900 font-bold text-xs flex items-center justify-center border border-emerald-100/60 shadow-2xs">
                                            <?= htmlspecialchars($inscription->initiales) ?>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-gray-900"><?= htmlspecialchars($inscription->nomComplet) ?></div>
                                            <div class="text-[11px] text-gray-400 font-normal">Né(e) le <?= htmlspecialchars($inscription->dateNaissanceFormatted) ?></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="text-xs font-semibold text-gray-600 tracking-wide">
                                        <?= htmlspecialchars($inscription->matricule) ?>
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900"><?= htmlspecialchars($inscription->classeNom) ?></div>
                                        <div class="text-[11px] text-gray-400 font-normal"><?= htmlspecialchars($inscription->classeNiveau) ?></div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="text-xs text-gray-600 font-medium">
                                        <?= htmlspecialchars($inscription->etablissementNom) ?>
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-xs font-bold text-gray-900"><?= htmlspecialchars($inscription->responsableNom) ?></div>
                                        <div class="text-[11px] text-gray-400 font-normal"><?= htmlspecialchars($inscription->responsableTelephone) ?></div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full <?= $inscription->badgeClass ?> text-xs font-semibold border">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $inscription->dotClass ?>"></span>
                                        <?= htmlspecialchars($inscription->statutLabel) ?>
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                    <a href="#detail-<?= $inscription->id ?>" class="inline-block p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg border border-gray-200/80 transition-colors cursor-pointer" title="Consulter le dossier">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <div id="detail-<?= $inscription->id ?>" class="target-modal fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 items-center justify-center p-4">
                                        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-100 text-left">
                                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                                <h3 class="text-base font-bold text-gray-900">Dossier Élève : <?= htmlspecialchars($inscription->nomComplet) ?></h3>
                                                <a href="#" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </a>
                                            </div>
                                            <div class="mt-4 space-y-2.5 text-xs text-gray-700">
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Matricule :</span>
                                                    <span class="font-bold text-gray-800"><?= htmlspecialchars($inscription->matricule) ?></span>
                                                </div>
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Date de naissance :</span>
                                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($inscription->dateNaissanceDetail) ?></span>
                                                </div>
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Classe :</span>
                                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($inscription->classeNom) ?> (<?= htmlspecialchars($inscription->classeNiveau) ?>)</span>
                                                </div>
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Établissement :</span>
                                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($inscription->etablissementNom) ?></span>
                                                </div>
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Responsable légal :</span>
                                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($inscription->responsableNom) ?></span>
                                                </div>
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Téléphone :</span>
                                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($inscription->responsableTelephone) ?></span>
                                                </div>
                                                <?= $inscription->emailRowHtml ?>
                                                <?= $inscription->bourseRowHtml ?>
                                                <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                    <span class="text-gray-400 font-medium">Statut :</span>
                                                    <span class="font-bold text-gray-800"><?= htmlspecialchars($inscription->statutLabel) ?></span>
                                                </div>
                                            </div>
                                            <div class="mt-6 flex justify-end">
                                                <a href="#" class="px-4 py-2 text-xs font-semibold text-white bg-brand-950 hover:bg-brand-900 rounded-lg transition-colors">
                                                    Fermer
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?= $data->paginationHtml ?>

    </main>
</body>
</html>
