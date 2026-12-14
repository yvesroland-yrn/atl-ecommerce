@props(['model', 'label' => 'Photo'])
{{-- Photo : téléversement depuis l'ordinateur OU lien (URL). Le fichier téléversé est prioritaire. --}}
<div class="md:col-span-3 rounded-2xl border border-slate-200 p-4" x-data="{ url: @js(old('image_url', $model->image_url)), preview: @js($model->imageSrc()), uploaded: @js((bool) $model->image_mime), remove: false,
        pick(e) { const f = e.target.files[0]; if (f) { this.preview = URL.createObjectURL(f); this.remove = false; } } }">
    <p class="label">{{ $label }}</p>
    <div class="flex flex-col sm:flex-row gap-4">
        <div class="w-40 h-40 shrink-0 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden grid place-items-center text-xs text-slate-400">
            <img x-show="preview && !remove" x-cloak :src="preview" alt="Aperçu" class="w-full h-full object-cover">
            <span x-show="!preview || remove">Aucune photo</span>
        </div>
        <div class="flex-1 space-y-3">
            <div>
                <label class="text-sm font-medium text-slate-700">Téléverser depuis l'ordinateur</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" @change="pick($event)"
                       class="mt-1 block w-full text-sm file:mr-3 file:rounded-full file:border-0 file:bg-brand-700 file:px-4 file:py-2 file:text-white hover:file:bg-brand-800">
                <p class="text-xs text-slate-500 mt-1">JPG, PNG ou WebP, 4 Mo maximum. L'image est redimensionnée automatiquement.</p>
            </div>
            <div>
                <label class="text-sm font-medium text-slate-700">… ou coller le lien d'une photo</label>
                <input class="input mt-1" type="url" name="image_url" x-model="url" @input="if (!uploaded) preview = url" placeholder="https://…">
                <p class="text-xs text-slate-500 mt-1">Si une photo est téléversée, elle est utilisée à la place du lien.</p>
            </div>
            <label x-show="uploaded" class="inline-flex items-center gap-2 text-sm text-red-700"><input type="checkbox" name="remove_image" value="1" x-model="remove"> Supprimer la photo téléversée</label>
        </div>
    </div>
</div>
