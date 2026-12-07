@props(['inModal' => false, 'category' => null])

@php
    $suggestedColors = [
        ['name' => 'Morado', 'hex' => '#43216D'],
        ['name' => 'Rosa', 'hex' => '#D875AD'],
        ['name' => 'Azul', 'hex' => '#2563EB'],
        ['name' => 'Verde', 'hex' => '#16A34A'],
        ['name' => 'Naranja', 'hex' => '#EA580C'],
        ['name' => 'Rojo', 'hex' => '#E11D48'],
        ['name' => 'Turquesa', 'hex' => '#0D9488'],
        ['name' => 'Gris', 'hex' => '#64748B'],
    ];
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <!-- Columna izquierda (~70%): Formulario en 4 secciones -->
    <div class="space-y-6 lg:col-span-8">
        <!-- Sección 1: Información general -->
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 rounded-xl bg-[#F2ECF8] px-3.5 py-2.5 text-[#43216D]">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M6 6h.008v.008H6V6Z" />
                </svg>
                <h3 class="text-sm font-bold tracking-tight">Información general</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cat_name" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Nombre de la categoría</span>
                        <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="cat_name"
                        x-ref="nameInput"
                        name="name"
                        type="text"
                        maxlength="100"
                        x-model="form.name"
                        @input="markDirty()"
                        placeholder="Ej. Paquete pequeño"
                        required
                        @if ($errors->has('name')) aria-invalid="true" @endif
                        class="kimy-input mt-1.5 {{ $errors->has('name') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                    >
                    <p class="mt-1 text-xs text-kimy-muted">Escribe un nombre que permita identificar fácilmente este tipo de paquete.</p>
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div x-data="{ showPrefixTip: false }">
                    <div class="flex items-center justify-between gap-2">
                        <label for="cat_code_prefix" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                            <span>Prefijo de identificación</span>
                            <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <button
                            type="button"
                            @click="showPrefixTip = !showPrefixTip"
                            :aria-expanded="showPrefixTip.toString()"
                            class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#F2ECF8] text-[#43216D] transition hover:bg-[#E6DDF0] focus:outline-none focus:ring-2 focus:ring-kimy-secondary"
                            aria-label="Más información sobre el prefijo de identificación"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </button>
                    </div>
                    <input
                        id="cat_code_prefix"
                        name="code_prefix"
                        type="text"
                        maxlength="10"
                        x-model="form.code_prefix"
                        @input="form.code_prefix = form.code_prefix.toUpperCase(); markDirty()"
                        placeholder="Ej. D, E, G"
                        required
                        @if ($errors->has('code_prefix')) aria-invalid="true" @endif
                        class="kimy-input mt-1.5 font-mono uppercase {{ $errors->has('code_prefix') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                    >
                    <p class="mt-1 text-xs text-kimy-muted">Identifica esta categoría dentro de su rango de códigos.</p>
                    <p x-cloak x-show="showPrefixTip" x-transition class="mt-1.5 rounded-xl border border-kimy-primary-border bg-[#F2ECF8] px-3 py-2 text-xs text-kimy-ink">
                        Por ejemplo, si el prefijo es <strong>D</strong> y el rango va del <strong>1</strong> al <strong>50</strong>, se mostrará <strong>D1 – D50</strong>. Es independiente del código de seguimiento general <span class="font-mono">KIM-YYMMDD-NNNN</span>.
                    </p>
                    <x-input-error :messages="$errors->get('code_prefix')" />
                </div>
            </div>
        </section>

        <!-- Sección 2: Tarifas y comisiones -->
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 rounded-xl bg-[#FDF2F8] px-3.5 py-2.5 text-[#9D2E76]">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                </svg>
                <h3 class="text-sm font-bold tracking-tight">Tarifas y comisiones</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cat_price" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Precio base de almacenaje</span>
                        <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative mt-1.5 flex items-center">
                        <span class="pointer-events-none absolute left-3.5 text-sm font-bold text-kimy-muted">Bs</span>
                        <input
                            id="cat_price"
                            name="price"
                            type="number"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            x-model="form.price"
                            @input="markDirty()"
                            placeholder="0.00"
                            required
                            @if ($errors->has('price')) aria-invalid="true" @endif
                            class="kimy-input pl-10 {{ $errors->has('price') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                        >
                    </div>
                    <p class="mt-1 text-xs text-kimy-muted">Es el importe inicial que se cobra por almacenar un paquete de esta categoría.</p>
                    <x-input-error :messages="$errors->get('price')" />
                </div>

                <div>
                    <label for="cat_commission_rate" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Comisión por entrega</span>
                    </label>
                    <div class="relative mt-1.5 flex items-center">
                        <span class="pointer-events-none absolute left-3.5 text-sm font-bold text-kimy-muted">Bs</span>
                        <input
                            id="cat_commission_rate"
                            name="commission_rate"
                            type="number"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            x-model="form.commission_rate"
                            @input="markDirty()"
                            placeholder="Sin configurar"
                            @if ($errors->has('commission_rate')) aria-invalid="true" @endif
                            class="kimy-input pl-10 {{ $errors->has('commission_rate') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                        >
                    </div>
                    <p class="mt-1 text-xs text-kimy-muted">Comisión vendedor correspondiente por cada entrega. Déjalo vacío si todavía no has definido una comisión.</p>
                    <x-input-error :messages="$errors->get('commission_rate')" />
                </div>
            </div>
        </section>

        <!-- Sección 3: Recargos por almacenaje -->
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 rounded-xl bg-[#F2ECF8] px-3.5 py-2.5 text-[#43216D]">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <h3 class="text-sm font-bold tracking-tight">Recargos por almacenaje</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cat_weekly_storage_increment" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Recargo adicional</span>
                        <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative mt-1.5 flex items-center">
                        <span class="pointer-events-none absolute left-3.5 text-sm font-bold text-kimy-muted">Bs</span>
                        <input
                            id="cat_weekly_storage_increment"
                            name="weekly_storage_increment"
                            type="number"
                            min="0"
                            step="0.01"
                            inputmode="decimal"
                            x-model="form.weekly_storage_increment"
                            @input="markDirty()"
                            placeholder="0.00"
                            required
                            @if ($errors->has('weekly_storage_increment')) aria-invalid="true" @endif
                            class="kimy-input pl-10 {{ $errors->has('weekly_storage_increment') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                        >
                    </div>
                    <p class="mt-1 text-xs text-kimy-muted">Incremento de almacenaje que se suma al precio cuando se cumple el período configurado.</p>
                    <x-input-error :messages="$errors->get('weekly_storage_increment')" />
                </div>

                <div>
                    <label for="cat_interval_weeks" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Aplicar recargo cada</span>
                        <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input
                            id="cat_interval_weeks"
                            name="storage_increment_interval_weeks"
                            type="number"
                            min="1"
                            max="52"
                            step="1"
                            inputmode="numeric"
                            value="{{ old('storage_increment_interval_weeks', $category?->storage_increment_interval_weeks ?? 1) }}"
                            x-model="form.storage_increment_interval_weeks"
                            @input="markDirty()"
                            required
                            @if ($errors->has('storage_increment_interval_weeks')) aria-invalid="true" @endif
                            class="kimy-input w-24 {{ $errors->has('storage_increment_interval_weeks') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                        >
                        <span
                            class="inline-flex min-h-[2.75rem] flex-1 items-center rounded-xl border border-kimy-border bg-[#F9F5FC] px-3.5 text-sm font-semibold text-kimy-ink"
                            x-text="Number(form.storage_increment_interval_weeks) === 1 ? 'semana' : 'semanas'"
                        >semana(s)</span>
                    </div>
                    <p class="mt-1 text-xs text-kimy-muted">Indica cada cuántas semanas se añadirá el recargo (Aplicar incremento cada 1 a 52 semanas).</p>
                    <x-input-error :messages="$errors->get('storage_increment_interval_weeks')" />
                </div>
            </div>
        </section>

        <!-- Sección 4: Rango de identificación -->
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 rounded-xl bg-[#F2ECF8] px-3.5 py-2.5 text-[#43216D]">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3.75 17.25 17.25 3.75a1.5 1.5 0 0 1 2.121 0l.879.879a1.5 1.5 0 0 1 0 2.121L6.75 20.25a1.5 1.5 0 0 1-2.121 0l-.879-.879a1.5 1.5 0 0 1 0-2.121ZM14.25 6.75l1.5 1.5m-4.5 1.5 1.5 1.5m-4.5 1.5 1.5 1.5" />
                </svg>
                <h3 class="text-sm font-bold tracking-tight">Rango de identificación</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cat_code_start" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Número inicial</span>
                        <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="cat_code_start"
                        name="code_start"
                        type="number"
                        min="1"
                        step="1"
                        inputmode="numeric"
                        x-model="form.code_start"
                        @input="markDirty()"
                        placeholder="Ej. 1"
                        required
                        @if ($errors->has('code_start')) aria-invalid="true" @endif
                        class="kimy-input mt-1.5 {{ $errors->has('code_start') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                    >
                    <p class="mt-1 text-xs text-kimy-muted">Primer número disponible dentro del rango de esta categoría.</p>
                    <x-input-error :messages="$errors->get('code_start')" />
                </div>

                <div>
                    <label for="cat_code_end" class="flex items-center gap-1 text-sm font-semibold text-kimy-ink">
                        <span>Número final</span>
                        <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="cat_code_end"
                        name="code_end"
                        type="number"
                        min="1"
                        step="1"
                        inputmode="numeric"
                        x-model="form.code_end"
                        @input="markDirty()"
                        placeholder="Ej. 50"
                        required
                        @if ($errors->has('code_end')) aria-invalid="true" @endif
                        class="kimy-input mt-1.5 {{ $errors->has('code_end') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
                    >
                    <p class="mt-1 text-xs text-kimy-muted">Último número disponible dentro del rango de esta categoría.</p>
                    <p x-cloak x-show="rangeInvalid" class="mt-1 text-xs font-semibold text-rose-700">El número final debe ser mayor o igual al número inicial.</p>
                    <x-input-error :messages="$errors->get('code_end')" />
                </div>
            </div>
        </section>

        <!-- Estado y Color identificativo -->
        <section class="grid grid-cols-1 gap-4 rounded-2xl border border-kimy-border bg-[#F9F5FC]/70 p-4 sm:grid-cols-2">
            <div>
                <input type="hidden" name="active" value="0">
                <label class="flex cursor-pointer items-start gap-3">
                    <input
                        name="active"
                        type="checkbox"
                        value="1"
                        x-model="form.active"
                        @change="markDirty()"
                        class="mt-0.5 h-5 w-5 rounded-md border-kimy-border text-kimy-primary shadow-sm focus:ring-kimy-secondary"
                    >
                    <span>
                        <span class="block text-sm font-bold text-kimy-ink">Categoría activa</span>
                        <span class="block text-xs text-kimy-muted">Permite utilizar esta categoría al registrar nuevos paquetes.</span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('active')" />
            </div>

            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <label for="cat_color" class="text-sm font-bold text-kimy-ink">Color identificativo</label>
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-kimy-border bg-white px-2 py-0.5 font-mono text-xs font-semibold uppercase text-kimy-ink">
                        <span class="h-3 w-3 rounded-full border border-black/10" :style="`background-color: ${form.color || '#43216D'}`"></span>
                        <span x-text="form.color || '#43216D'"></span>
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($suggestedColors as $swatch)
                        <button
                            type="button"
                            @click="form.color = '{{ $swatch['hex'] }}'; markDirty()"
                            title="{{ $swatch['name'] }} ({{ $swatch['hex'] }})"
                            aria-label="Seleccionar color {{ $swatch['name'] }}"
                            class="h-7 w-7 rounded-full border-2 transition hover:scale-110 focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-1"
                            :class="(form.color || '').toUpperCase() === '{{ strtoupper($swatch['hex']) }}' ? 'border-kimy-ink ring-2 ring-kimy-primary/40' : 'border-white shadow-sm'"
                            style="background-color: {{ $swatch['hex'] }}"
                        ></button>
                    @endforeach

                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-kimy-border bg-white px-2 py-1 text-xs font-semibold text-kimy-muted hover:border-kimy-secondary hover:text-kimy-ink">
                        <input
                            id="cat_color"
                            name="color"
                            type="color"
                            x-model="form.color"
                            @input="markDirty()"
                            class="h-5 w-6 cursor-pointer border-0 bg-transparent p-0"
                        >
                        <span>Personalizar</span>
                    </label>
                </div>
                <x-input-error :messages="$errors->get('color')" />
            </div>
        </section>
    </div>

    <!-- Columna derecha (~30%): Ayuda + Vista previa dinámica -->
    <aside class="space-y-4 lg:col-span-4" x-data="{ helpOpen: true }">
        <!-- Vista previa dinámica (siempre visible, compacta en móvil) -->
        <div class="space-y-3 rounded-2xl border border-[#E6DDF0] bg-[#FDF2F8]/80 p-4">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[#9D2E76]">Vista previa dinámica</p>
                <span class="h-3.5 w-3.5 rounded-full ring-2 ring-white shadow-sm" :style="`background-color: ${form.color || '#43216D'}`"></span>
            </div>

            <!-- Ejemplo de rango -->
            <div class="rounded-xl border border-[#F5D0E6] bg-white px-3.5 py-3 text-center">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-kimy-muted">Ejemplo de rango</p>
                <template x-if="rangePreview">
                    <p class="mt-1 font-mono text-xl font-black tracking-tight text-[#43216D]" x-text="rangePreview"></p>
                </template>
                <template x-if="!rangePreview">
                    <p class="mt-1 text-xs text-kimy-muted">Completa prefijo, número inicial y final para ver el rango.</p>
                </template>
            </div>

            <!-- Ejemplo de almacenaje (fórmula real: base + extra * incremento cada N semanas) -->
            <div class="rounded-xl border border-kimy-border bg-white px-3.5 py-3">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-kimy-muted">Ejemplo de almacenaje</p>
                <template x-if="storagePreview">
                    <ul class="mt-2 space-y-1.5 text-xs text-kimy-ink">
                        <li class="flex items-center justify-between gap-2">
                            <span class="text-kimy-muted">Precio inicial:</span>
                            <span class="font-bold text-[#43216D]" x-text="`Bs ${storagePreview.initial}`"></span>
                        </li>
                        <li class="flex items-center justify-between gap-2">
                            <span class="text-kimy-muted" x-text="`Tras 1.er período (${storagePreview.firstLabel}):`"></span>
                            <span class="font-bold text-kimy-ink" x-text="`Bs ${storagePreview.first}`"></span>
                        </li>
                        <li class="flex items-center justify-between gap-2">
                            <span class="text-kimy-muted" x-text="`Tras 2.º período (${storagePreview.secondLabel}):`"></span>
                            <span class="font-bold text-kimy-ink" x-text="`Bs ${storagePreview.second}`"></span>
                        </li>
                    </ul>
                </template>
                <template x-if="!storagePreview">
                    <p class="mt-1.5 text-xs text-kimy-muted">Completa el precio base, el recargo adicional y la frecuencia en semanas para visualizar el ejemplo.</p>
                </template>
            </div>
        </div>

        <!-- Panel lateral de ayuda (desplegable en móvil/tablet, abierto en escritorio) -->
        <div class="rounded-2xl border border-[#E6DDF0] bg-[#F4EEFA] p-4">
            <button
                type="button"
                @click="helpOpen = !helpOpen"
                class="flex w-full items-center justify-between gap-2 text-left lg:pointer-events-none"
                :aria-expanded="helpOpen.toString()"
            >
                <span class="flex items-center gap-2 text-sm font-bold text-[#43216D]">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>¿Cómo se usa esta información?</span>
                </span>
                <svg class="h-4 w-4 shrink-0 text-[#43216D] transition lg:hidden" :class="helpOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                </svg>
            </button>

            <ul x-show="helpOpen" x-transition class="mt-3.5 space-y-2.5 text-xs leading-5 text-kimy-ink lg:!block">
                <li class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-white text-[#43216D]">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                    </span>
                    <span><strong>Nombre:</strong> identifica el tipo de paquete.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-white font-mono text-[11px] font-bold text-[#43216D]" aria-hidden="true">A</span>
                    <span><strong>Prefijo:</strong> identifica el rango de códigos de la categoría.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-white text-[#43216D]">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375" /></svg>
                    </span>
                    <span><strong>Precio base:</strong> importe inicial de almacenaje.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-white text-[#43216D]">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0" /></svg>
                    </span>
                    <span><strong>Comisión:</strong> importe correspondiente al vendedor por cada entrega.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-white text-[#43216D]">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25" /></svg>
                    </span>
                    <span><strong>Recargo:</strong> importe adicional por el tiempo de almacenaje.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-white font-mono text-[11px] font-bold text-[#43216D]" aria-hidden="true">#</span>
                    <span><strong>Rango:</strong> números inicial y final asignados a la categoría.</span>
                </li>
            </ul>
        </div>
    </aside>
</div>
