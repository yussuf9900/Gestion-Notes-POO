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
                    <?= htmlspecialchars($data->initiales) ?>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-gray-900"><?= htmlspecialchars($data->nomComplet) ?></h3>
                    <p class="text-xs text-gray-500 font-medium mt-0.5">
                        <?= htmlspecialchars($data->etablissementNom) ?> • <?= htmlspecialchars($data->niveauNom) ?>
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
                    <?= htmlspecialchars($data->dateNaissanceFormatted) ?> • <?= htmlspecialchars($data->lieuNaissance) ?>
                </p>
            </div>

            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">RESPONSABLE</span>
                <p class="font-bold text-gray-800">
                    <?= htmlspecialchars($data->responsableNom) ?> • <?= htmlspecialchars($data->responsableTelephone) ?>
                </p>
            </div>

            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">CLASSE</span>
                <p class="font-bold text-gray-800">
                    <?= htmlspecialchars($data->classeNom) ?>
                </p>
            </div>

            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">BOURSE</span>
                <p class="font-bold text-gray-800">
                    <?= htmlspecialchars($data->bourse) ?>
                </p>
            </div>

            <div class="sm:col-span-2">
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">PIÈCES FOURNIES</span>
                <p class="font-medium text-gray-700">
                    <?= htmlspecialchars($data->piecesFourniesText) ?>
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
