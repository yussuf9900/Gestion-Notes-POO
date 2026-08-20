<?php

$prenom = $step1['prenom'] ?? '';
$nom = $step1['nom'] ?? '';
$nomComplet = trim($prenom . ' ' . $nom);
if (empty($nomComplet)) {
    $nomComplet = 'Nouvel élève';
}

$mots = explode(' ', trim($nomComplet));
$initiales = '';
foreach ($mots as $m) {
    if (!empty($m)) {
        $initiales .= mb_substr($m, 0, 1, 'UTF-8');
    }
}
$initiales = mb_strtoupper(mb_substr($initiales, 0, 2, 'UTF-8'), 'UTF-8');

$etablissementNom = $selectedEtablissement ? $selectedEtablissement->getNom() : 'Établissement scolaire';
$niveau = $step1['niveau'] ?? '';
$classeNom = $selectedClasse ? $selectedClasse->getNom() : (!empty($step1['id_classe']) ? 'Classe #' . $step1['id_classe'] : 'Non affecté pour le moment');

$docsKeys = ['extrait_naissance', 'certificat_medical', 'anciens_bulletins', 'photos_identite'];
$docsLabels = [
    'extrait_naissance' => 'Extrait de naissance',
    'certificat_medical' => 'Certificat médical',
    'anciens_bulletins' => 'Anciens bulletins',
    'photos_identite' => 'Photos d\'identité'
];
$fournisList = [];
foreach ($docsKeys as $dk) {
    if (isset($step3Files[$dk])) {
        $fournisList[] = $docsLabels[$dk];
    }
}
$piecesFourniesText = empty($fournisList) 
    ? 'Aucune pour le moment — dossier à compléter plus tard' 
    : implode(', ', $fournisList);
?>
<!DOCTYPE html>
<html lang="fr" class="h-full bg-[#f8fafc]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève</title>
    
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
    </style>
</head>
<body class="min-h-full flex flex-col antialiased selection:bg-brand-900 selection:text-white pb-12">

    
    <header class="bg-[#1b4332] text-white py-6 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-emerald-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-emerald-200/90 tracking-widest uppercase block">
                            SCOLARITÉ • DOSSIER ÉLÈVE
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                            Nouvelle inscription
                        </h1>
                        <p class="text-xs text-emerald-100/80 font-normal mt-0.5">
                            Complétez les informations obligatoires puis validez le dossier.
                        </p>
                    </div>
                </div>

                <a href="/" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Retour aux élèves</span>
                </a>
            </div>
        </div>
    </header>

    
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 -mt-4">
        
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/70 p-6 sm:p-8">

            
            <div class="mb-10">
                <div class="flex items-center justify-between relative max-w-3xl mx-auto">
                    
                    
                    <div class="absolute left-[12%] right-[62%] top-1/2 -translate-y-1/2 h-0.5 <?= ($step >= 2) ? 'bg-[#1b4332]' : 'bg-gray-200' ?> -z-0"></div>
                    
                    <div class="absolute left-[38%] right-[38%] top-1/2 -translate-y-1/2 h-0.5 <?= ($step >= 3) ? 'bg-[#1b4332]' : 'bg-gray-200' ?> -z-0"></div>
                    
                    <div class="absolute left-[62%] right-[12%] top-1/2 -translate-y-1/2 h-0.5 <?= ($step >= 4) ? 'bg-[#1b4332]' : 'bg-gray-200' ?> -z-0"></div>

                    
                    <div class="flex flex-col items-center relative z-10">
                        <?php if ($step > 1): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        <?php elseif ($step === 1): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold ring-4 ring-emerald-100 shadow-xs">
                                1
                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-xs font-semibold">
                                1
                            </div>
                        <?php endif; ?>
                        <span class="text-[11px] font-bold mt-1.5 <?= ($step === 1 || $step > 1) ? 'text-gray-900' : 'text-gray-400' ?>">Élève</span>
                    </div>

                    
                    <div class="flex flex-col items-center relative z-10">
                        <?php if ($step > 2): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        <?php elseif ($step === 2): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold ring-4 ring-emerald-100 shadow-xs">
                                2
                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-xs font-semibold">
                                2
                            </div>
                        <?php endif; ?>
                        <span class="text-[11px] font-bold mt-1.5 <?= ($step === 2) ? 'text-gray-900' : ($step > 2 ? 'text-gray-800' : 'text-gray-400') ?>">Responsable</span>
                    </div>

                    
                    <div class="flex flex-col items-center relative z-10">
                        <?php if ($step > 3): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        <?php elseif ($step === 3): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold ring-4 ring-emerald-100 shadow-xs">
                                3
                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-xs font-semibold">
                                3
                            </div>
                        <?php endif; ?>
                        <span class="text-[11px] font-bold mt-1.5 <?= ($step === 3) ? 'text-gray-900' : ($step > 3 ? 'text-gray-800' : 'text-gray-400') ?>">Justificatifs</span>
                    </div>

                    
                    <div class="flex flex-col items-center relative z-10">
                        <?php if ($step === 4): ?>
                            <div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold ring-4 ring-emerald-100 shadow-xs">
                                4
                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-xs font-semibold">
                                4
                            </div>
                        <?php endif; ?>
                        <span class="text-[11px] font-bold mt-1.5 <?= ($step === 4) ? 'text-gray-900' : 'text-gray-400' ?>">Validation</span>
                    </div>

                </div>
            </div>

            
            <form method="POST" action="/inscription" enctype="multipart/form-data">

                
                
                
                <?php if ($step === 1): ?>
                    
                    
                    <div class="mb-8">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center">1</span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Identité de l'élève</h2>
                                <p class="text-[11px] text-gray-400">Informations d'état civil</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Prénom <span class="text-rose-500">*</span></label>
                                <input type="text" name="prenom" value="<?= htmlspecialchars($step1['prenom'] ?? '') ?>" required placeholder="Ex: Moussa" class="w-full bg-white border <?= isset($errors['prenom']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['prenom'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['prenom']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nom <span class="text-rose-500">*</span></label>
                                <input type="text" name="nom" value="<?= htmlspecialchars($step1['nom'] ?? '') ?>" required placeholder="Ex: Diop" class="w-full bg-white border <?= isset($errors['nom']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['nom'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['nom']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Sexe <span class="text-rose-500">*</span></label>
                                <select name="sexe" required class="w-full bg-white border <?= isset($errors['sexe']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                                    <option value="Féminin" <?= (($step1['sexe'] ?? '') === 'Féminin') ? 'selected' : '' ?>>Féminin</option>
                                    <option value="Masculin" <?= (($step1['sexe'] ?? '') === 'Masculin') ? 'selected' : '' ?>>Masculin</option>
                                </select>
                                <?php if (isset($errors['sexe'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['sexe']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Date de naissance <span class="text-rose-500">*</span></label>
                                <input type="date" name="date_naissance" value="<?= htmlspecialchars($step1['date_naissance'] ?? '') ?>" required class="w-full bg-white border <?= isset($errors['date_naissance']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['date_naissance'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['date_naissance']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Lieu de naissance <span class="text-rose-500">*</span></label>
                                <input type="text" name="lieu_naissance" value="<?= htmlspecialchars($step1['lieu_naissance'] ?? '') ?>" required placeholder="Ex: Dakar, Médina" class="w-full bg-white border <?= isset($errors['lieu_naissance']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['lieu_naissance'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['lieu_naissance']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mb-10 pt-6 border-t border-gray-100">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center">2</span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Affectation scolaire</h2>
                                <p class="text-[11px] text-gray-400">Établissement, niveau et classe</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Établissement <span class="text-rose-500">*</span></label>
                                <select name="id_etablissement" required class="w-full bg-white border <?= isset($errors['id_etablissement']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                                    <?php foreach ($etablissements as $etab): ?>
                                        <option value="<?= $etab->getId() ?>" <?= (($step1['id_etablissement'] ?? '') == $etab->getId()) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($etab->getNom()) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['id_etablissement'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['id_etablissement']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Niveau <span class="text-rose-500">*</span></label>
                                <select name="niveau" required class="w-full bg-white border <?= isset($errors['niveau']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                                    <?php 
                                    $niveauxDispos = ['6ème', '5ème', '4ème', '3ème', 'CI', 'CP', 'CE1', 'CE2', 'CM1', 'CM2', 'Seconde', 'Première', 'Terminale'];
                                    $currentNiveau = $step1['niveau'] ?? '6ème';
                                    ?>
                                    <?php foreach ($niveauxDispos as $niv): ?>
                                        <option value="<?= $niv ?>" <?= ($currentNiveau === $niv) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($niv) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['niveau'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['niveau']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Classe (facultatif)</label>
                                <select name="id_classe" class="w-full bg-white border border-gray-200 rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                                    <option value="">Non affecté pour le moment</option>
                                    <?php foreach ($classes as $cls): ?>
                                        <option value="<?= $cls->getId() ?>" <?= (($step1['id_classe'] ?? '') == $cls->getId()) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cls->getNom()) ?> (<?= htmlspecialchars($cls->getEtablissement()->getNom()) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                        <button type="submit" name="step_action" value="cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                            Annuler
                        </button>
                        <button type="submit" name="step_action" value="next_1" class="inline-flex items-center gap-2 bg-[#1b4332] hover:bg-[#143225] text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                            <span>Continuer</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>

                
                
                
                <?php elseif ($step === 2): ?>

                    <div class="mb-8">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center">2</span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Responsable légal</h2>
                                <p class="text-[11px] text-gray-400">Contact et prise en charge</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nom complet <span class="text-rose-500">*</span></label>
                                <input type="text" name="responsable_nom" value="<?= htmlspecialchars($step2['responsable_nom'] ?? '') ?>" required placeholder="Ex: Marième Fall" class="w-full bg-white border <?= isset($errors['responsable_nom']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['responsable_nom'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['responsable_nom']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Téléphone <span class="text-rose-500">*</span></label>
                                <input type="text" name="responsable_telephone" value="<?= htmlspecialchars($step2['responsable_telephone'] ?? '') ?>" required placeholder="+221 77 000 00 00" class="w-full bg-white border <?= isset($errors['responsable_telephone']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['responsable_telephone'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['responsable_telephone']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Email (facultatif)</label>
                                <input type="email" name="responsable_email" value="<?= htmlspecialchars($step2['responsable_email'] ?? '') ?>" placeholder="parent@domaine.sn" class="w-full bg-white border <?= isset($errors['responsable_email']) ? 'border-rose-400 ring-2 ring-rose-100' : 'border-gray-200' ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                                <?php if (isset($errors['responsable_email'])): ?>
                                    <p class="text-rose-600 text-[11px] font-medium mt-1"><?= htmlspecialchars($errors['responsable_email']) ?></p>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Adresse (facultatif)</label>
                                <input type="text" name="responsable_adresse" value="<?= htmlspecialchars($step2['responsable_adresse'] ?? '') ?>" placeholder="Ex: Mermoz, Dakar" class="w-full bg-white border border-gray-200 rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
                            </div>

                            
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Bourse</label>
                                <select name="bourse" class="w-full bg-white border border-gray-200 rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                                    <?php 
                                    $bourses = ['Aucune', 'Bourse entière (100%)', 'Demi-bourse (50%)', 'Tiers de bourse (33%)'];
                                    $currentBourse = $step2['bourse'] ?? 'Aucune';
                                    ?>
                                    <?php foreach ($bourses as $b): ?>
                                        <option value="<?= $b ?>" <?= ($currentBourse === $b) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($b) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <button type="submit" name="step_action" value="prev_2" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Précédent</span>
                        </button>
                        <div class="flex items-center gap-3">
                            <button type="submit" name="step_action" value="cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                                Annuler
                            </button>
                            <button type="submit" name="step_action" value="next_2" class="inline-flex items-center gap-2 bg-[#1b4332] hover:bg-[#143225] text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                                <span>Continuer</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                
                
                
                <?php elseif ($step === 3): ?>

                    <div class="mb-8">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center">3</span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Pièces justificatives</h2>
                                <p class="text-[11px] text-gray-400">Ajoutez les documents disponibles au dossier de l'apprenant</p>
                            </div>
                        </div>

                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            
                            
                            <?php $hasExtrait = isset($step3Files['extrait_naissance']); ?>
                            <div class="bg-white p-5 rounded-2xl border <?= $hasExtrait ? 'border-emerald-300 bg-emerald-50/20' : 'border-gray-200/90' ?> flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl <?= $hasExtrait ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' ?> flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-gray-900">Extrait de naissance</h3>
                                                <p class="text-[11px] text-gray-400">Copie lisible du document</p>
                                            </div>
                                        </div>

                                        <?php if ($hasExtrait): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Fourni
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Manquant
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-[11px] <?= $hasExtrait ? 'text-emerald-700 font-semibold' : 'text-amber-700' ?> mb-3">
                                        <?= $hasExtrait ? '✓ ' . htmlspecialchars($step3Files['extrait_naissance']['original_name']) : 'À fournir plus tard' ?>
                                    </p>
                                </div>

                                <div class="mt-2">
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200/90 text-xs font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>Choisir un fichier</span>
                                        <input type="file" name="extrait_naissance" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                    </label>
                                </div>
                            </div>

                            
                            <?php $hasCertif = isset($step3Files['certificat_medical']); ?>
                            <div class="bg-white p-5 rounded-2xl border <?= $hasCertif ? 'border-emerald-300 bg-emerald-50/20' : 'border-gray-200/90' ?> flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl <?= $hasCertif ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' ?> flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-gray-900">Certificat médical</h3>
                                                <p class="text-[11px] text-gray-400">Aptitude à la vie scolaire</p>
                                            </div>
                                        </div>

                                        <?php if ($hasCertif): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Fourni
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Manquant
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-[11px] <?= $hasCertif ? 'text-emerald-700 font-semibold' : 'text-amber-700' ?> mb-3">
                                        <?= $hasCertif ? '✓ ' . htmlspecialchars($step3Files['certificat_medical']['original_name']) : 'À fournir plus tard' ?>
                                    </p>
                                </div>

                                <div class="mt-2">
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200/90 text-xs font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>Choisir un fichier</span>
                                        <input type="file" name="certificat_medical" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                    </label>
                                </div>
                            </div>

                            
                            <?php $hasBulletins = isset($step3Files['anciens_bulletins']); ?>
                            <div class="bg-white p-5 rounded-2xl border <?= $hasBulletins ? 'border-emerald-300 bg-emerald-50/20' : 'border-gray-200/90' ?> flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl <?= $hasBulletins ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' ?> flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-gray-900">Anciens bulletins</h3>
                                                <p class="text-[11px] text-gray-400">Dernière année fréquentée</p>
                                            </div>
                                        </div>

                                        <?php if ($hasBulletins): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Fourni
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Manquant
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-[11px] <?= $hasBulletins ? 'text-emerald-700 font-semibold' : 'text-amber-700' ?> mb-3">
                                        <?= $hasBulletins ? '✓ ' . htmlspecialchars($step3Files['anciens_bulletins']['original_name']) : 'À fournir plus tard' ?>
                                    </p>
                                </div>

                                <div class="mt-2">
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200/90 text-xs font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>Choisir un fichier</span>
                                        <input type="file" name="anciens_bulletins" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                    </label>
                                </div>
                            </div>

                            
                            <?php $hasPhoto = isset($step3Files['photos_identite']); ?>
                            <div class="bg-white p-5 rounded-2xl border <?= $hasPhoto ? 'border-emerald-300 bg-emerald-50/20' : 'border-gray-200/90' ?> flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl <?= $hasPhoto ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' ?> flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-gray-900">Photos d'identité</h3>
                                                <p class="text-[11px] text-gray-400">Deux photos récentes ou un document regroupé</p>
                                            </div>
                                        </div>

                                        <?php if ($hasPhoto): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Fourni
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Manquant
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-[11px] <?= $hasPhoto ? 'text-emerald-700 font-semibold' : 'text-amber-700' ?> mb-3">
                                        <?= $hasPhoto ? '✓ ' . htmlspecialchars($step3Files['photos_identite']['original_name']) : 'À fournir plus tard' ?>
                                    </p>
                                </div>

                                <div class="mt-2">
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200/90 text-xs font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>Choisir un fichier</span>
                                        <input type="file" name="photos_identite" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                    </label>
                                </div>
                            </div>

                        </div>

                        
                        <div class="bg-amber-50/70 border border-amber-200/70 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
                            <div class="text-xs text-amber-900">
                                <span class="font-bold block sm:inline">Vous n'avez pas encore toutes les pièces ?</span>
                                <span class="text-amber-800/90"> Ce n'est pas bloquant. Les documents manquants resteront indiqués « À fournir » dans le dossier.</span>
                            </div>
                            <button type="submit" name="step_action" value="skip_3" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-900 hover:text-amber-950 px-3 py-1.5 rounded-xl bg-amber-100/70 hover:bg-amber-200/70 transition-colors whitespace-nowrap cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Compléter plus tard</span>
                            </button>
                        </div>

                        <p class="text-[11px] text-gray-400">
                            Formats acceptés : PDF, JPG ou PNG - 5 Mo maximum par fichier.
                        </p>
                    </div>

                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <button type="submit" name="step_action" value="prev_3" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Précédent</span>
                        </button>
                        <div class="flex items-center gap-3">
                            <button type="submit" name="step_action" value="cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                                Annuler
                            </button>
                            <button type="submit" name="step_action" value="next_3" class="inline-flex items-center gap-2 bg-[#1b4332] hover:bg-[#143225] text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                                <span>Continuer</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                
                
                
                <?php elseif ($step === 4): ?>

                    <div class="mb-8">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center">4</span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Vérification du dossier</h2>
                                <p class="text-[11px] text-gray-400">Contrôlez les informations avant l'envoi</p>
                            </div>
                        </div>

                        
                        <div class="bg-white rounded-2xl border border-gray-200/90 shadow-2xs p-6 mb-6">
                            
                            
                            <div class="flex items-start justify-between pb-6 border-b border-gray-100">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-[#1b4332] font-black text-lg flex items-center justify-center border border-emerald-200/60 shadow-xs">
                                        <?= htmlspecialchars($initiales) ?>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-extrabold text-gray-900"><?= htmlspecialchars($nomComplet) ?></h3>
                                        <p class="text-xs text-gray-500 font-medium mt-0.5">
                                            <?= htmlspecialchars($etablissementNom) ?> • <?= htmlspecialchars($niveau) ?>
                                        </p>
                                    </div>
                                </div>

                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Préinscription
                                </span>
                            </div>

                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8 pt-6 text-xs">
                                
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">NAISSANCE</span>
                                    <p class="font-bold text-gray-800">
                                        <?= htmlspecialchars($step1['date_naissance'] ?? 'Non renseignée') ?> • <?= htmlspecialchars($step1['lieu_naissance'] ?? '') ?>
                                    </p>
                                </div>

                                
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">RESPONSABLE</span>
                                    <p class="font-bold text-gray-800">
                                        <?= htmlspecialchars($step2['responsable_nom'] ?? '') ?> • <?= htmlspecialchars($step2['responsable_telephone'] ?? '') ?>
                                    </p>
                                </div>

                                
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">CLASSE</span>
                                    <p class="font-bold text-gray-800">
                                        <?= htmlspecialchars($classeNom) ?>
                                    </p>
                                </div>

                                
                                <div>
                                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">PIÈCES FOURNIES</span>
                                    <p class="font-medium text-gray-700">
                                        <?= htmlspecialchars($piecesFourniesText) ?>
                                    </p>
                                </div>
                            </div>

                        </div>

                        
                        <div class="bg-emerald-50/70 border border-emerald-200/70 rounded-2xl p-4 flex items-center gap-3 text-xs text-[#1b4332]">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            <p class="font-medium">
                                Le dossier sera créé « En étude ». Il devra être accepté avant l'encaissement des frais d'inscription.
                            </p>
                        </div>
                    </div>

                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <button type="submit" name="step_action" value="prev_4" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Précédent</span>
                        </button>
                        <div class="flex items-center gap-3">
                            <button type="submit" name="step_action" value="cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
                                Annuler
                            </button>
                            <button type="submit" name="step_action" value="submit" class="inline-flex items-center gap-2 bg-[#1b4332] hover:bg-[#143225] text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Créer le dossier</span>
                            </button>
                        </div>
                    </div>

                <?php endif; ?>

            </form>

        </div>

    </main>

</body>
</html>
