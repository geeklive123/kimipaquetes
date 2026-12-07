@csrf
@if ($seller->exists)
    @method('PUT')
@endif

@if ($returnTo ?? null)
    <input type="hidden" name="return_to" value="{{ $returnTo }}">
@endif

<div
    x-data="{
        dirty: false,
        form: {
            name: @js((string) old('name', $seller->name ?? '')),
            phone: @js((string) old('phone', $seller->phone ?? '')),
            business_name: @js((string) old('business_name', $seller->business_name ?? '')),
            notes: @js((string) old('notes', $seller->notes ?? '')),
            active: @js((bool) old('active', $seller->active ?? true)),
        },
        markDirty() { this.dirty = true; }
    }"
    class="space-y-6"
>
    <x-seller-form-fields :seller="$seller" />

    <div class="flex flex-col-reverse gap-3 border-t border-kimy-border pt-5 sm:flex-row sm:justify-end">
        <a href="{{ ($returnTo ?? null) === 'packages.create' ? route('packages.create') : route('sellers.index') }}" class="kimy-btn-secondary">Cancelar</a>
        <x-primary-button>{{ $seller->exists ? 'Guardar cambios' : 'Guardar vendedor' }}</x-primary-button>
    </div>
</div>
