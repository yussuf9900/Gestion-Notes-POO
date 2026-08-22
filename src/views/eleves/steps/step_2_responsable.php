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
            <input type="text" name="responsable_nom" value="<?= htmlspecialchars($data->responsableNomField->value) ?>" placeholder="Ex: Marième Fall" class="w-full bg-white border <?= $data->responsableNomField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->responsableNomField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Téléphone <span class="text-rose-500">*</span></label>
            <input type="text" name="responsable_telephone" value="<?= htmlspecialchars($data->responsableTelephoneField->value) ?>" placeholder="+221 77 000 00 00" class="w-full bg-white border <?= $data->responsableTelephoneField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->responsableTelephoneField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Email (facultatif)</label>
            <input type="email" name="responsable_email" value="<?= htmlspecialchars($data->responsableEmailField->value) ?>" placeholder="parent@domaine.sn" class="w-full bg-white border <?= $data->responsableEmailField->inputClass ?> rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
            <?= $data->responsableEmailField->errorHtml ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Adresse (facultatif)</label>
            <input type="text" name="responsable_adresse" value="<?= htmlspecialchars($data->responsableAdresseField->value) ?>" placeholder="Ex: Mermoz, Dakar" class="w-full bg-white border border-gray-200 rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Bourse</label>
            <select name="bourse" class="w-full bg-white border border-gray-200 rounded-xl py-2.5 px-3.5 text-xs text-gray-800 focus:outline-none focus:border-[#1b4332] focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                <?php foreach ($data->bourseOptions as $opt): ?>
                    <option value="<?= htmlspecialchars($opt->value) ?>" <?= $opt->selectedAttr ?>>
                        <?= htmlspecialchars($opt->label) ?>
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
