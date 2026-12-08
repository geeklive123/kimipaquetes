@csrf
@if ($category->exists)
    @method('PUT')
@endif

<div
    x-data="{
        submitting: false,
        dirty: false,
        form: {
            name: @js((string) old('name', $category->name ?? '')),
            visual_key: @js((string) ($category->visual_key ?? '')),
            code_prefix: @js((string) old('code_prefix', $category->code_prefix ?? '')),
            price: @js((string) old('price', $category->price ?? '')),
            commission_rate: @js((string) old('commission_rate', $category->commission_rate ?? '')),
            weekly_storage_increment: @js((string) old('weekly_storage_increment', $category->weekly_storage_increment ?? '0.00')),
            storage_increment_interval_weeks: @js((string) old('storage_increment_interval_weeks', $category->storage_increment_interval_weeks ?? '1')),
            code_start: @js((string) old('code_start', $category->code_start ?? '1')),
            code_end: @js((string) old('code_end', $category->code_end ?? '9999')),
            color: @js((string) old('color', $category->color ?: '#43216D')),
            active: @js((bool) old('active', $category->active ?? true)),
        },
        markDirty() { this.dirty = true; },
        get visualKeyLabel() {
            const labels = {
                'small-pink-bag': 'Bolsa pequeña rosada (clave visual del sistema)',
                'kraft-bag': 'Bolsa kraft (clave visual del sistema)',
                'medium-black-bag': 'Bolsa negra mediana (clave visual del sistema)',
                'large-green-bag': 'Bolsa grande verde (clave visual del sistema)',
                'extra-large-black-bag': 'Bolsa negra extra grande (clave visual del sistema)',
            };
            return labels[this.form.visual_key] || 'Ilustración genérica de bolsa';
        },
        get rangeInvalid() {
            const start = parseInt(this.form.code_start, 10);
            const end = parseInt(this.form.code_end, 10);
            return !Number.isNaN(start) && !Number.isNaN(end) && end < start;
        },
        get rangePreview() {
            const prefix = (this.form.code_prefix || '').trim().toUpperCase();
            const start = parseInt(this.form.code_start, 10);
            const end = parseInt(this.form.code_end, 10);
            if (!prefix || Number.isNaN(start) || Number.isNaN(end) || start < 1 || end < start) return null;
            return `${prefix}${start} – ${prefix}${end}`;
        },
        get storagePreview() {
            const base = parseFloat(this.form.price);
            const inc = parseFloat(this.form.weekly_storage_increment);
            const weeks = parseInt(this.form.storage_increment_interval_weeks, 10);
            if (Number.isNaN(base) || base < 0 || Number.isNaN(inc) || inc < 0 || Number.isNaN(weeks) || weeks < 1) return null;
            const unit = (n) => n === 1 ? '1 semana' : `${n} semanas`;
            return {
                initial: base.toFixed(2),
                first: (base + inc).toFixed(2),
                second: (base + inc * 2).toFixed(2),
                firstLabel: unit(weeks),
                secondLabel: unit(weeks * 2),
            };
        }
    }"
    class="space-y-6"
>
    <x-package-category-form-fields :category="$category" />

    <div class="flex flex-col-reverse gap-3 border-t border-kimy-border pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('package-categories.index') }}" class="kimy-btn-secondary">Cancelar</a>
        <x-primary-button>
            {{ $category->exists ? 'Guardar cambios' : 'Guardar categoría' }}
        </x-primary-button>
    </div>
</div>
