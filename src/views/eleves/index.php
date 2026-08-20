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
    </style>
</head>
<body class="min-h-full flex flex-col antialiased selection:bg-brand-900 selection:text-white">

    
    <?php
    $buildPageUrl = fn(int $pageNum): string => $filter->buildQueryString(['page' => $pageNum]);
    ?>

    
    <header class="bg-white border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <div class="flex items-center gap-3">
                <span class="font-bold text-xs md:text-sm text-gray-800 tracking-wider uppercase">
                    ÉCOLE PRIMAIRE AL AMAL
                </span>
            </div>

            
            <div class="flex items-center gap-3 sm:gap-4">
                
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50/80 border border-emerald-200/60 text-brand-900 text-xs font-semibold shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span><?= htmlspecialchars($anneeActive ? $anneeActive->getAnnee() : '2026-2027') ?></span>
                </div>

                
                <button type="button" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg border border-gray-200/80 hover:bg-gray-50 transition-colors" title="Notifications">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>

                
                <div class="flex items-center gap-2.5 pl-2 border-l border-gray-100">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-brand-900 font-bold text-xs flex items-center justify-center border border-emerald-200/60 shadow-2xs">
                        MF
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-bold text-gray-900 leading-tight">Mariama Faye</div>
                        <div class="text-[10px] text-gray-400 font-medium">Administrateur d'établissement</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        
        <?php if (!empty($flashSuccess)): ?>
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-brand-900 rounded-2xl p-4 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold"><?= htmlspecialchars($flashSuccess) ?></span>
                </div>
                <a href="/" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold px-2 py-1">✕</a>
            </div>
        <?php endif; ?>

        
        <?php if (!empty($flashError)): ?>
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl p-4 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold"><?= htmlspecialchars($flashError) ?></span>
                </div>
                <a href="/" class="text-rose-700 hover:text-rose-900 text-xs font-bold px-2 py-1">✕</a>
            </div>
        <?php endif; ?>
        
        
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
            <?php if (!empty($idAnnee)): ?>
                <input type="hidden" name="annee" value="<?= htmlspecialchars((string)$idAnnee) ?>">
            <?php endif; ?>
            <?php if (!empty($perPage)): ?>
                <input type="hidden" name="perPage" value="<?= htmlspecialchars((string)$perPage) ?>">
            <?php endif; ?>

            
            <div class="relative w-full lg:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Nom, matricule ou responsable..." class="w-full bg-white border border-gray-200/90 rounded-xl py-2.5 pl-9 pr-4 text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all shadow-2xs">
            </div>

            
            <div class="flex flex-wrap items-center gap-2.5">
                
                
                <div class="w-full sm:w-auto">
                    <select name="classe" class="w-full sm:w-auto bg-white border border-gray-200/90 rounded-xl px-3 py-2.5 text-xs font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-2xs cursor-pointer">
                        <option value="">Toutes les classes</option>
                        <?php foreach ($classes as $cls): ?>
                            <?php $clsNom = $cls->getNom(); ?>
                            <option value="<?= htmlspecialchars($clsNom) ?>" <?= ($classe === $clsNom) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($clsNom) ?><?= $cls->getNiveau() ? ' (' . htmlspecialchars($cls->getNiveau()) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                
                <div class="w-full sm:w-auto">
                    <select name="statut" class="w-full sm:w-auto bg-white border border-gray-200/90 rounded-xl px-3 py-2.5 text-xs font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-2xs cursor-pointer">
                        <option value="">Tous les statuts</option>
                        <?php foreach ($statuts as $st): ?>
                            <option value="<?= htmlspecialchars($st) ?>" <?= ($statut === $st) ? 'selected' : '' ?>>
                                <?= htmlspecialchars(ucfirst(strtolower(str_replace('_', ' ', $st)))) ?>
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

                
                <?php if (!empty($search) || !empty($classe) || !empty($statut)): ?>
                    <a href="/" class="inline-flex items-center justify-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs px-3 py-2.5 rounded-xl transition-all cursor-pointer" title="Effacer tous les filtres">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>Réinitialiser</span>
                    </a>
                <?php endif; ?>

                
                <span class="text-xs font-semibold text-gray-500 pl-1 whitespace-nowrap">
                    <?= $totalItems ?> élève(s)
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
                        <?php if (empty($inscriptions)): ?>
                            <tr>
                                <td colspan="7" class="py-8 text-center text-xs text-gray-400">
                                    Aucun élève ne correspond aux critères de recherche.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($inscriptions as $inscription): ?>
                                <?php 
                                    $eleve = $inscription->getEleve();
                                    $responsable = $eleve->getResponsable();
                                    $classeObj = $inscription->getClasse();
                                    $etablissement = $classeObj->getEtablissement();
                                    $statutEnum = $inscription->getStatut();
                                    $statutVal = $statutEnum->value;

                                    
                                    $mots = explode(' ', trim($eleve->getNomComplet()));
                                    $initiales = '';
                                    foreach ($mots as $m) {
                                        if (!empty($m)) {
                                            $initiales .= mb_substr($m, 0, 1);
                                        }
                                    }
                                    $initiales = mb_substr($initiales, 0, 2);
                                ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    
                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-brand-900 font-bold text-xs flex items-center justify-center border border-emerald-100/60 shadow-2xs">
                                                <?= htmlspecialchars($initiales) ?>
                                            </div>
                                            <div>
                                                <div class="text-xs font-bold text-gray-900"><?= htmlspecialchars($eleve->getNomComplet()) ?></div>
                                                <div class="text-[11px] text-gray-400 font-normal">Né(e) le <?= $eleve->getDateNaissance()->format('Y-m-d') ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-gray-600 tracking-wide">
                                            <?= htmlspecialchars($eleve->getMatricule()) ?>
                                        </span>
                                    </td>

                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-xs font-bold text-gray-900"><?= htmlspecialchars($classeObj->getNom()) ?></div>
                                            <div class="text-[11px] text-gray-400 font-normal"><?= htmlspecialchars($classeObj->getNiveau() ?: 'CI') ?></div>
                                        </div>
                                    </td>

                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-xs text-gray-600 font-medium">
                                            <?= htmlspecialchars($etablissement->getNom()) ?>
                                        </span>
                                    </td>

                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-xs font-bold text-gray-900"><?= htmlspecialchars($responsable->getNomComplet()) ?></div>
                                            <div class="text-[11px] text-gray-400 font-normal"><?= htmlspecialchars($responsable->getTelephone()) ?></div>
                                        </div>
                                    </td>

                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full <?= $statutEnum->getBadgeClasses() ?> text-xs font-semibold border">
                                            <span class="w-1.5 h-1.5 rounded-full <?= $statutEnum->getDotClasses() ?>"></span>
                                            <?= htmlspecialchars($statutEnum->getLabel()) ?>
                                        </span>
                                    </td>

                                    
                                    <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                        <a href="#detail-<?= $inscription->getId() ?>" class="inline-block p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg border border-gray-200/80 transition-colors cursor-pointer" title="Consulter le dossier">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        
                                        <div id="detail-<?= $inscription->getId() ?>" class="target-modal fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 items-center justify-center p-4">
                                            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-100 text-left">
                                                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                                    <h3 class="text-base font-bold text-gray-900">Dossier Élève : <?= htmlspecialchars($eleve->getNomComplet()) ?></h3>
                                                    <a href="#" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                                <div class="mt-4 space-y-2.5 text-xs text-gray-700">
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Matricule :</span>
                                                        <span class="font-bold text-gray-800"><?= htmlspecialchars($eleve->getMatricule()) ?></span>
                                                    </div>
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Date de naissance :</span>
                                                        <span class="font-semibold text-gray-800"><?= $eleve->getDateNaissance()->format('d/m/Y') ?><?= $eleve->getLieuNaissance() ? ' (' . htmlspecialchars($eleve->getLieuNaissance()) . ')' : '' ?></span>
                                                    </div>
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Classe :</span>
                                                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($classeObj->getNom()) ?> (<?= htmlspecialchars($classeObj->getNiveau() ?: 'CI') ?>)</span>
                                                    </div>
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Établissement :</span>
                                                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($etablissement->getNom()) ?></span>
                                                    </div>
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Responsable légal :</span>
                                                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($responsable->getNomComplet()) ?></span>
                                                    </div>
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Téléphone :</span>
                                                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($responsable->getTelephone()) ?></span>
                                                    </div>
                                                    <?php if ($responsable->getEmail()): ?>
                                                        <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                            <span class="text-gray-400 font-medium">Email :</span>
                                                            <span class="font-semibold text-gray-800"><?= htmlspecialchars($responsable->getEmail()) ?></span>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($responsable->getBourse() && $responsable->getBourse() !== 'Aucune'): ?>
                                                        <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                            <span class="text-gray-400 font-medium">Bourse :</span>
                                                            <span class="font-semibold text-gray-800"><?= htmlspecialchars($responsable->getBourse()) ?></span>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                                                        <span class="text-gray-400 font-medium">Statut :</span>
                                                        <span class="font-bold text-gray-800"><?= htmlspecialchars($statutVal) ?></span>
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
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="flex flex-col sm:flex-row items-center justify-between py-4 text-xs text-gray-500 border-t border-gray-100 mt-4 gap-3" <?php if($totalItems==0)echo 'style="display:none;"'?>>
            
            
            <form method="GET" action="/" class="flex items-center gap-2 m-0">
                <?php if (!empty($search)): ?>
                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                <?php endif; ?>
                <?php if (!empty($classe)): ?>
                    <input type="hidden" name="classe" value="<?= htmlspecialchars($classe) ?>">
                <?php endif; ?>
                <?php if (!empty($statut)): ?>
                    <input type="hidden" name="statut" value="<?= htmlspecialchars($statut) ?>">
                <?php endif; ?>
                <?php if (!empty($idAnnee)): ?>
                    <input type="hidden" name="annee" value="<?= htmlspecialchars((string)$idAnnee) ?>">
                <?php endif; ?>
                <input type="hidden" name="page" value="1">

                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

                <span class="inline-flex items-center gap-1.5 text-xs text-gray-500">
                    Affichage de <strong class="text-gray-800 font-bold"><?= $startItem ?></strong> à 
                    <select name="perPage" class="bg-white border border-gray-200/90 rounded-lg px-2 py-0.5 text-xs font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-2xs cursor-pointer">
                        <?php foreach ([3, 5, 10] as $option): ?>
                            <option value="<?= $option ?>" <?= ($perPage == $option) ? 'selected' : '' ?>>
                                <?= $option ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="inline-flex items-center justify-center bg-brand-950 hover:bg-brand-900 text-white font-bold text-[10px] px-2 py-0.5 rounded-md shadow-2xs transition-colors cursor-pointer" title="Appliquer le nombre d'éléments par page">
                        OK
                    </button>
                    sur <strong class="text-gray-800 font-bold"><?= $totalItems ?></strong> élève(s)
                </span>
            </form>

            
            <?php if ($totalPages > 1): ?>
                <div class="flex items-center gap-1.5">
                    
                    
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $buildPageUrl($currentPage - 1) ?>" class="px-2.5 py-1.5 rounded-lg bg-white border border-gray-200/80 text-gray-700 hover:bg-gray-50 font-semibold text-xs shadow-2xs transition-colors flex items-center gap-1" title="Page précédente">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Précédent</span>
                        </a>
                    <?php else: ?>
                        <span class="px-2.5 py-1.5 rounded-lg bg-gray-50 border border-gray-100 text-gray-300 font-semibold text-xs cursor-not-allowed flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Précédent</span>
                        </span>
                    <?php endif; ?>

                    
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p === $currentPage): ?>
                            <span class="w-7 h-7 rounded-lg bg-brand-950 text-white font-bold text-xs flex items-center justify-center shadow-2xs">
                                <?= $p ?>
                            </span>
                        <?php else: ?>
                            <a href="<?= $buildPageUrl($p) ?>" class="w-7 h-7 rounded-lg bg-white border border-gray-200/80 hover:bg-gray-50 text-gray-700 font-semibold text-xs flex items-center justify-center shadow-2xs transition-colors">
                                <?= $p ?>
                            </a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= $buildPageUrl($currentPage + 1) ?>" class="px-2.5 py-1.5 rounded-lg bg-white border border-gray-200/80 text-gray-700 hover:bg-gray-50 font-semibold text-xs shadow-2xs transition-colors flex items-center gap-1" title="Page suivante">
                            <span>Suivant</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    <?php else: ?>
                        <span class="px-2.5 py-1.5 rounded-lg bg-gray-50 border border-gray-100 text-gray-300 font-semibold text-xs cursor-not-allowed flex items-center gap-1">
                            <span>Suivant</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

        </div>

    </main>
</body>
</html>
