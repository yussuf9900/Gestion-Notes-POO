<div class="mb-8">
    <div class="flex items-center gap-2.5 mb-4">
        <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-700 font-bold text-xs flex items-center justify-center">3</span>
        <div>
            <h2 class="text-sm font-bold text-gray-900">Pièces justificatives</h2>
            <p class="text-[11px] text-gray-400">Ajoutez les documents disponibles au dossier de l'apprenant</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <?php foreach ($data->documents as $doc): ?>
            <div class="group bg-white p-5 rounded-2xl border <?= $doc->cardBorderClass ?> <?= $doc->cardExtraClass ?> transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl <?= $doc->iconBgClass ?> <?= $doc->iconExtraClass ?> flex items-center justify-center">
                                <?= $doc->iconSvg ?>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-gray-900"><?= htmlspecialchars($doc->label) ?></h3>
                                <p class="text-[11px] text-gray-400"><?= htmlspecialchars($doc->description) ?></p>
                            </div>
                        </div>

                        <?= $doc->badgeHtml ?>
                    </div>

                    <?= $doc->statusHtml ?>
                </div>

                <div class="mt-2">
                    <?php if ($doc->isDisabled): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-100/80 text-xs font-semibold text-gray-400 cursor-not-allowed select-none shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            <span>Non applicable</span>
                        </span>
                        <input type="file" name="<?= htmlspecialchars($doc->key) ?>" disabled class="hidden">
                    <?php elseif ($doc->isProvided): ?>
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 text-xs font-semibold cursor-pointer transition-colors shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>Changer de fichier</span>
                            <input type="file" name="<?= htmlspecialchars($doc->key) ?>" accept="<?= htmlspecialchars($doc->accept) ?>" class="hidden">
                        </label>
                    <?php else: ?>
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200/90 text-xs font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors shadow-2xs group-has-[input:valid]:border-emerald-300 group-has-[input:valid]:bg-emerald-100/50 group-has-[input:valid]:text-emerald-800">
                            <svg class="w-3.5 h-3.5 text-gray-500 group-has-[input:valid]:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span class="group-has-[input:valid]:hidden">Choisir un fichier</span>
                            <span class="hidden group-has-[input:valid]:inline">Changer de fichier</span>
                            <input type="file" name="<?= htmlspecialchars($doc->key) ?>" accept="<?= htmlspecialchars($doc->accept) ?>" <?= $doc->requiredAttr ?> class="hidden">
                        </label>
                    <?php endif; ?>
                    <?= $doc->errorHtml ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="bg-amber-50/70 border border-amber-200/70 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
        <div class="text-xs text-amber-900">
            <span class="font-bold block sm:inline">Vous n'avez pas encore toutes les pièces ?</span>
            <span class="text-amber-800/90"> Ce n'est pas bloquant. Les documents manquants resteront indiqués « À fournir » dans le dossier.</span>
        </div>
        <button type="submit" formnovalidate name="step_action" value="skip_3" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-900 hover:text-amber-950 px-3 py-1.5 rounded-xl bg-amber-100/70 hover:bg-amber-200/70 transition-colors whitespace-nowrap cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Compléter plus tard</span>
        </button>
    </div>

    <p class="text-[11px] text-gray-400">
        Formats acceptés : PDF ou Image (JPG, PNG, WEBP) pour l'extrait de naissance, Documents (PDF, DOCX, ODT) pour les certificats et bulletins, Image (JPG, PNG, WEBP) pour la photo d'identité — 5 Mo max.
    </p>
</div>

<div class="flex items-center justify-between pt-6 border-t border-gray-100">
    <button type="submit" formnovalidate name="step_action" value="prev_3" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        <span>Précédent</span>
    </button>
    <div class="flex items-center gap-3">
        <button type="submit" formnovalidate name="step_action" value="cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer">
            Annuler
        </button>
        <button type="submit" formnovalidate name="step_action" value="next_3" class="inline-flex items-center gap-2 bg-[#1b4332] hover:bg-[#143225] text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
            <span>Continuer</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>
    </div>
</div>
