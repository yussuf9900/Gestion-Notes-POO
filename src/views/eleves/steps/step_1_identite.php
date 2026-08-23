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
            <input type="text" name="prenom" value="<?= htmlspecialchars($data->prenomField->value) ?>" placeholder="Ex: Moussa" class="w-full bg-white border <?= $data->prenomField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->prenomField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nom <span class="text-rose-500">*</span></label>
            <input type="text" name="nom" value="<?= htmlspecialchars($data->nomField->value) ?>" placeholder="Ex: Diop" class="w-full bg-white border <?= $data->nomField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->nomField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Sexe <span class="text-rose-500">*</span></label>
            <select name="sexe" class="w-full bg-white border <?= $data->sexeField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                <?php foreach ($data->sexeOptions as $opt): ?>
                    <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                        <?= htmlspecialchars($opt->label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $data->sexeField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Date de naissance <span class="text-rose-500">*</span></label>
            <input type="date" name="date_naissance" value="<?= htmlspecialchars($data->dateNaissanceField->value) ?>" class="w-full bg-white border <?= $data->dateNaissanceField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->dateNaissanceField->errorHtml ?>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Lieu de naissance <span class="text-rose-500">*</span></label>
            <input type="text" name="lieu_naissance" value="<?= htmlspecialchars($data->lieuNaissanceField->value) ?>" placeholder="Ex: Dakar, Médina" class="w-full bg-white border <?= $data->lieuNaissanceField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->lieuNaissanceField->errorHtml ?>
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
            <select id="select_etablissement" name="id_etablissement" class="w-full bg-white border <?= $data->idEtablissementField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                <?php foreach ($data->etablissementOptions as $opt): ?>
                    <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                        <?= htmlspecialchars($opt->label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $data->idEtablissementField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Niveau <span class="text-rose-500">*</span></label>
            <select id="select_niveau" name="niveau" class="w-full bg-white border <?= $data->niveauField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                <?php if (!empty($data->niveauxByEtablissement)): ?>
                    <option value="">-- Choisir un niveau --</option>
                    <?php foreach ($data->etablissementCards as $card): ?>
                        <?php $etabId = $card['id']; ?>
                        <optgroup label="<?= htmlspecialchars($card['nom']) ?>">
                            <?php foreach ($data->niveauxByEtablissement[$etabId] ?? [] as $opt): ?>
                                <?php if (!empty($opt->value)): ?>
                                    <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                                        <?= htmlspecialchars($opt->label) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($data->niveauOptions as $opt): ?>
                        <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                            <?= htmlspecialchars($opt->label) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <?= $data->niveauField->errorHtml ?>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Classe (facultatif)</label>
            <select id="select_classe" name="id_classe" class="w-full bg-white border <?= $data->idClasseField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                <option value="">Non affecté pour le moment</option>
                <?php if (!empty($data->classesByEtablissement)): ?>
                    <?php foreach ($data->etablissementCards as $card): ?>
                        <?php $etabId = $card['id']; ?>
                        <optgroup label="<?= htmlspecialchars($card['nom']) ?>">
                            <?php foreach ($data->classesByEtablissement[$etabId] ?? [] as $opt): ?>
                                <?php if (!empty($opt->value)): ?>
                                    <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                                        <?= htmlspecialchars($opt->label) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($data->classeOptions as $opt): ?>
                        <?php if (!empty($opt->value)): ?>
                            <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                                <?= htmlspecialchars($opt->label) ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <?= $data->idClasseField->errorHtml ?>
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
