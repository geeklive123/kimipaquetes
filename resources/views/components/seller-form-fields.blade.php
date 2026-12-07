@props(['seller' => null])

@php
    $canToggleStatus = in_array(Auth::user()->role, [\App\Enums\UserRole::Owner, \App\Enums\UserRole::Admin], true);
@endphp

<div class="space-y-4">
    <!-- Fila 1: Nombre completo + Número de celular -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-[#E6DDF0] bg-[#F7F2FC] p-4">
            <label for="seller_name" class="flex items-center gap-2 text-sm font-bold text-kimy-ink">
                <svg class="h-4 w-4 shrink-0 text-[#43216D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                <span>Nombre completo</span>
                <span class="text-rose-600" aria-hidden="true">*</span>
            </label>
            <input
                id="seller_name"
                x-ref="sellerNameInput"
                name="name"
                type="text"
                maxlength="150"
                value="{{ old('name', $seller?->name ?? '') }}"
                x-model="form.name"
                @input="markDirty()"
                placeholder="Ej. Juan Pérez Morales"
                required
                @if ($errors->has('name')) aria-invalid="true" @endif
                class="kimy-input mt-2 {{ $errors->has('name') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
            >
            <p class="mt-1.5 text-xs text-kimy-muted">Escribe el nombre y los apellidos del vendedor.</p>
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="rounded-2xl border border-[#E6DDF0] bg-[#F7F2FC] p-4">
            <label for="seller_phone" class="flex items-center gap-2 text-sm font-bold text-kimy-ink">
                <svg class="h-4 w-4 shrink-0 text-[#43216D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
                <span>Número de celular</span>
                <span class="text-rose-600" aria-hidden="true">*</span>
            </label>
            <div class="mt-2 flex items-stretch overflow-hidden rounded-xl border bg-white shadow-kimy-sm focus-within:border-kimy-secondary focus-within:ring-2 focus-within:ring-kimy-secondary/25 {{ $errors->has('phone') ? 'border-rose-400 ring-1 ring-rose-300' : 'border-kimy-border' }}">
                <span class="inline-flex items-center gap-1 border-r border-kimy-border bg-[#F2ECF8] px-3 text-sm font-bold text-[#43216D]" aria-hidden="true">+591</span>
                <input
                    id="seller_phone"
                    name="phone"
                    type="tel"
                    inputmode="tel"
                    maxlength="30"
                    value="{{ old('phone', $seller?->phone ?? '') }}"
                    x-model="form.phone"
                    @input="markDirty()"
                    placeholder="Ej. 70000000"
                    required
                    @if ($errors->has('phone')) aria-invalid="true" @endif
                    class="min-h-[2.75rem] w-full border-0 bg-transparent px-3.5 py-2 text-sm text-kimy-ink placeholder:text-kimy-muted/60 focus:outline-none focus:ring-0"
                >
            </div>
            <p class="mt-1.5 text-xs text-kimy-muted">Número de contacto del vendedor para llamadas o WhatsApp.</p>
            <x-input-error :messages="$errors->get('phone')" />
        </div>
    </div>

    <!-- Fila 2: Nombre del negocio + Estado del vendedor -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-[#E6DDF0] bg-[#F7F2FC] p-4">
            <label for="seller_business_name" class="flex items-center gap-2 text-sm font-bold text-kimy-ink">
                <svg class="h-4 w-4 shrink-0 text-[#43216D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                </svg>
                <span>Nombre del negocio</span>
                <span class="text-xs font-medium text-kimy-muted">(opcional)</span>
            </label>
            <input
                id="seller_business_name"
                name="business_name"
                type="text"
                maxlength="150"
                value="{{ old('business_name', $seller?->business_name ?? '') }}"
                x-model="form.business_name"
                @input="markDirty()"
                placeholder="Ej. Comercial Morales"
                @if ($errors->has('business_name')) aria-invalid="true" @endif
                class="kimy-input mt-2 {{ $errors->has('business_name') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
            >
            <p class="mt-1.5 text-xs text-kimy-muted">Nombre de la tienda, emprendimiento o negocio del vendedor.</p>
            <x-input-error :messages="$errors->get('business_name')" />
        </div>

        <div class="rounded-2xl border border-[#E6DDF0] bg-[#F7F2FC] p-4">
            <div class="flex items-center gap-2 text-sm font-bold text-kimy-ink">
                <svg class="h-4 w-4 shrink-0 text-[#43216D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>Estado del vendedor</span>
            </div>

            @if ($canToggleStatus)
                <input type="hidden" name="active" value="0">
                <div class="mt-2.5 flex items-center gap-3">
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input
                            type="checkbox"
                            name="active"
                            value="1"
                            x-model="form.active"
                            @change="markDirty()"
                            class="peer sr-only"
                        >
                        <span class="h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-[#16A34A] peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-kimy-secondary peer-focus:ring-offset-2"></span>
                        <span class="pointer-events-none absolute left-1 top-1 h-5 w-5 rounded-full bg-white shadow-sm transition peer-checked:translate-x-5"></span>
                    </label>
                    <span
                        class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset"
                        :class="form.active ? 'bg-emerald-50 text-[#16A34A] ring-emerald-200' : 'bg-rose-50 text-[#E11D48] ring-rose-200'"
                        x-text="form.active ? 'Vendedor activo' : 'Vendedor inactivo'"
                    ></span>
                </div>
                <p class="mt-2 text-xs text-kimy-muted">Permite seleccionar a este vendedor al registrar nuevos paquetes.</p>
                <x-input-error :messages="$errors->get('active')" />
            @else
                <input type="hidden" name="active" value="1">
                <div class="mt-2.5">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-[#16A34A] ring-1 ring-inset ring-emerald-200">Vendedor activo</span>
                </div>
                <p class="mt-2 text-xs text-kimy-muted">Los vendedores nuevos se registran activos por defecto.</p>
            @endif
        </div>
    </div>

    <!-- Fila 3: Notas adicionales -->
    <div class="rounded-2xl border border-[#E6DDF0] bg-[#F7F2FC] p-4">
        <label for="seller_notes" class="flex items-center gap-2 text-sm font-bold text-kimy-ink">
            <svg class="h-4 w-4 shrink-0 text-[#43216D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            <span>Notas adicionales</span>
            <span class="text-xs font-medium text-kimy-muted">(opcional)</span>
        </label>
        <textarea
            id="seller_notes"
            name="notes"
            rows="3"
            maxlength="2000"
            x-model="form.notes"
            @input="markDirty()"
            placeholder="Ej. Información adicional sobre el vendedor..."
            @if ($errors->has('notes')) aria-invalid="true" @endif
            class="mt-2 block w-full rounded-xl border-kimy-border bg-white px-3.5 py-2.5 text-sm text-kimy-ink shadow-kimy-sm placeholder:text-kimy-muted/60 focus:border-kimy-secondary focus:ring-2 focus:ring-kimy-secondary/25 {{ $errors->has('notes') ? 'border-rose-400 ring-1 ring-rose-300' : '' }}"
        >{{ old('notes', $seller?->notes ?? '') }}</textarea>
        <p class="mt-1.5 text-xs text-kimy-muted">Puedes registrar observaciones que ayuden a identificar o atender al vendedor.</p>
        <x-input-error :messages="$errors->get('notes')" />
    </div>
</div>
