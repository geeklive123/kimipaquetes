@php
    $isCompleteUnfiltered = $search === '' && $sellers->total() === $sellers->count();
    $totalSellersCount = isset($sellerMetrics['total'])
        ? (int) $sellerMetrics['total']
        : ($search === '' ? $sellers->total() : null);
    $activeSellersCount = isset($sellerMetrics['active'])
        ? (int) $sellerMetrics['active']
        : ($isCompleteUnfiltered ? $sellers->getCollection()->where('active', true)->count() : null);
    $inactiveSellersCount = isset($sellerMetrics['inactive'])
        ? (int) $sellerMetrics['inactive']
        : ($isCompleteUnfiltered ? $sellers->getCollection()->where('active', false)->count() : null);

    $reopenMode = $errors->any() && in_array(old('_modal_mode'), ['create', 'edit'], true)
        ? old('_modal_mode')
        : null;
    $reopenAction = $reopenMode === 'edit' && old('_modal_action')
        ? (string) old('_modal_action')
        : route('sellers.store');

    $sellerInitials = static function (string $name): string {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $letters = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        return $letters !== '' ? $letters : 'VD';
    };
@endphp

<x-app-layout>
    <div
        x-data="{
            formModalOpen: @js($reopenMode !== null),
            formMode: @js($reopenMode ?? 'create'),
            formAction: @js($reopenAction),
            submitting: false,
            dirty: false,
            form: {
                name: @js((string) old('name', '')),
                phone: @js((string) old('phone', '')),
                business_name: @js((string) old('business_name', '')),
                notes: @js((string) old('notes', '')),
                active: @js((bool) old('active', true)),
            },
            init() {
                this.$watch('formModalOpen', (open) => {
                    document.body.classList.toggle('overflow-hidden', open);
                    if (open) {
                        this.$nextTick(() => {
                            const invalid = this.$refs.sellerModal?.querySelector('[aria-invalid=true]');
                            (invalid || this.$refs.sellerNameInput)?.focus();
                        });
                    }
                });
                if (this.formModalOpen) {
                    document.body.classList.add('overflow-hidden');
                    this.$nextTick(() => {
                        const invalid = this.$refs.sellerModal?.querySelector('[aria-invalid=true]');
                        (invalid || this.$refs.sellerNameInput)?.focus();
                    });
                }
            },
            markDirty() { this.dirty = true; },
            openCreateModal() {
                this.formMode = 'create';
                this.formAction = @js(route('sellers.store'));
                this.submitting = false;
                this.dirty = false;
                this.form = {
                    name: '',
                    phone: '',
                    business_name: '',
                    notes: '',
                    active: true,
                };
                this.formModalOpen = true;
            },
            openEditModal(seller) {
                this.formMode = 'edit';
                this.formAction = seller.updateUrl;
                this.submitting = false;
                this.dirty = false;
                this.form = {
                    name: seller.name ?? '',
                    phone: seller.phone ?? '',
                    business_name: seller.business_name ?? '',
                    notes: seller.notes ?? '',
                    active: Boolean(seller.active),
                };
                this.formModalOpen = true;
            },
            requestCloseFormModal() {
                if (this.submitting) return;
                if (this.dirty && !window.confirm('Tienes cambios sin guardar. ¿Deseas cerrar sin guardar?')) {
                    return;
                }
                this.formModalOpen = false;
                this.dirty = false;
            },
            handleResultsClick(event) {
                const editBtn = event.target.closest('[data-seller-edit-payload]');
                if (editBtn) {
                    event.preventDefault();
                    try {
                        this.openEditModal(JSON.parse(editBtn.dataset.sellerEditPayload));
                    } catch {}
                    return;
                }
                const createBtn = event.target.closest('[data-seller-open-create]');
                if (createBtn) {
                    event.preventDefault();
                    this.openCreateModal();
                }
            }
        }"
        @keydown.escape.window="if (formModalOpen) requestCloseFormModal()"
    >
        <!-- Encabezado principal -->
        <div class="border-b border-kimy-border bg-kimy-surface">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#F2ECF8] text-[#43216D] shadow-kimy-sm">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-2xl font-extrabold tracking-tight text-kimy-ink">Vendedores</h1>
                            <p class="mt-0.5 text-sm text-kimy-muted">Administra a las personas y negocios que dejan paquetes.</p>
                        </div>
                    </div>

                    @can('create', \App\Models\Seller::class)
                        <a
                            href="{{ route('sellers.create') }}"
                            @click.prevent="openCreateModal()"
                            class="inline-flex min-h-[2.75rem] shrink-0 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-5 py-2.5 text-sm font-bold text-white shadow-kimy-md transition hover:from-[#43216D] hover:to-[#351958] focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-2"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Registrar vendedor</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        <div class="py-7 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                @if (session('status'))
                    <x-alert type="success">{{ session('status') }}</x-alert>
                @endif

                <!-- Tarjetas de resumen dinámicas -->
                <section aria-label="Resumen de vendedores" class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:grid-cols-[1fr_1fr_1fr_auto] lg:items-center">
                    <article class="flex items-center gap-4 rounded-[20px] border border-[#E6DDF0] bg-[#F4EEFA] px-5 py-4 shadow-kimy-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#E8DCF6] text-[#43216D]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-kimy-muted sm:text-sm">Total de vendedores</p>
                            <p class="mt-0.5 text-3xl font-black tracking-tight text-kimy-ink">{{ $totalSellersCount ?? $sellers->total() }}</p>
                        </div>
                    </article>

                    <article class="flex items-center gap-4 rounded-[20px] border border-[#D4F3DF] bg-[#EFFCF3] px-5 py-4 shadow-kimy-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#D8F7E3] text-[#16A34A]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#166534] sm:text-sm">Vendedores activos</p>
                            <p class="mt-0.5 text-3xl font-black tracking-tight text-kimy-ink">{{ $activeSellersCount !== null ? $activeSellersCount : '—' }}</p>
                        </div>
                    </article>

                    <article class="flex items-center gap-4 rounded-[20px] border border-[#F8DCE7] bg-[#FDF2F8] px-5 py-4 shadow-kimy-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#FCE0EA] text-[#E11D48]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#9F1239] sm:text-sm">Vendedores inactivos</p>
                            <p class="mt-0.5 text-3xl font-black tracking-tight text-kimy-ink">{{ $inactiveSellersCount !== null ? $inactiveSellersCount : '—' }}</p>
                        </div>
                    </article>

                    <div class="hidden lg:flex lg:items-center lg:justify-center lg:pl-2" aria-hidden="true">
                        <x-package-box-illustration class="h-20 w-24 opacity-90" />
                    </div>
                </section>

                <!-- Buscador automático en tiempo real (debounce 300ms) -->
                <form
                    method="GET"
                    action="{{ route('sellers.index') }}"
                    data-seller-live-search-form
                    class="rounded-[20px] border border-[#E6DDF0] bg-white p-3.5 shadow-kimy-sm sm:p-4"
                >
                    <label for="seller_live_search" class="sr-only">Buscar vendedor</label>
                    <div class="relative flex items-center">
                        <span class="pointer-events-none absolute left-4 text-kimy-muted" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </span>
                        <input
                            id="seller_live_search"
                            name="search"
                            type="search"
                            value="{{ $search }}"
                            autocomplete="off"
                            data-seller-live-search-input
                            placeholder="Buscar por nombre, negocio o número de celular..."
                            class="block min-h-[2.875rem] w-full rounded-xl border-[#D8C7EA] bg-[#FCFAFE] py-2.5 pl-11 pr-20 text-sm text-kimy-ink placeholder:text-kimy-muted/70 focus:border-kimy-secondary focus:bg-white focus:ring-2 focus:ring-kimy-secondary/25"
                        >
                        <div class="absolute right-3 flex items-center gap-1.5">
                            <span data-seller-search-spinner class="hidden text-kimy-secondary" aria-label="Buscando…">
                                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                                </svg>
                            </span>
                            <button
                                type="button"
                                data-seller-search-clear
                                class="{{ $search === '' ? 'hidden' : '' }} inline-flex h-7 w-7 items-center justify-center rounded-lg text-kimy-muted transition hover:bg-[#F2ECF8] hover:text-kimy-primary focus:outline-none focus:ring-2 focus:ring-kimy-secondary"
                                aria-label="Limpiar búsqueda"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Contenedor dinámico de resultados (tabla / tarjetas / paginación / estados vacíos) -->
                <div data-sellers-results @click="handleResultsClick($event)" aria-live="polite">
                    @if ($sellers->isEmpty())
                        @if ($search === '')
                            <section class="rounded-[22px] border border-[#E6DDF0] bg-white px-6 py-12 text-center shadow-kimy-sm">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F2ECF8] text-[#8251A1]">
                                    <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                    </svg>
                                </div>
                                <h2 class="mt-4 text-lg font-extrabold text-kimy-ink">Aún no hay vendedores registrados</h2>
                                <p class="mx-auto mt-1.5 max-w-md text-sm text-kimy-muted">Registra tu primer vendedor para comenzar a recibir y gestionar paquetes.</p>
                                @can('create', \App\Models\Seller::class)
                                    <div class="mt-6">
                                        <a
                                            href="{{ route('sellers.create') }}"
                                            data-seller-open-create
                                            class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-5 py-2.5 text-sm font-bold text-white shadow-kimy-md transition hover:from-[#43216D] hover:to-[#351958]"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            <span>Registrar vendedor</span>
                                        </a>
                                    </div>
                                @endcan
                            </section>
                        @else
                            <section class="rounded-[22px] border border-[#E6DDF0] bg-white px-6 py-12 text-center shadow-kimy-sm">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F2ECF8] text-[#8251A1]">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                </div>
                                <h2 class="mt-4 text-lg font-extrabold text-kimy-ink">No se encontraron resultados</h2>
                                <p class="mx-auto mt-1.5 max-w-md text-sm text-kimy-muted">Intenta buscar por otro nombre, negocio o número de celular.</p>
                                <div class="mt-6">
                                    <a
                                        href="{{ route('sellers.index') }}"
                                        data-seller-clear-filters
                                        class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-xl border border-[#8251A1]/50 bg-white px-5 py-2.5 text-sm font-bold text-[#43216D] shadow-kimy-sm transition hover:bg-[#F2ECF8]"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" />
                                        </svg>
                                        <span>Limpiar filtros</span>
                                    </a>
                                </div>
                            </section>
                        @endif
                    @else
                        <section class="overflow-hidden rounded-[22px] border border-[#E6DDF0] bg-white shadow-kimy-sm">
                            <!-- Vista móvil (tarjetas) -->
                            <div class="divide-y divide-kimy-border md:hidden">
                                @foreach ($sellers as $seller)
                                    @php
                                        $canUpdate = Auth::user()->can('update', $seller);
                                        $editPayload = $canUpdate ? [
                                            'name' => $seller->name,
                                            'phone' => $seller->phone,
                                            'business_name' => $seller->business_name ?? '',
                                            'notes' => $seller->notes ?? '',
                                            'active' => (bool) $seller->active,
                                            'updateUrl' => route('sellers.update', $seller),
                                        ] : null;
                                    @endphp
                                    <article class="space-y-4 p-5">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F2ECF8] text-xs font-extrabold text-[#43216D]">{{ $sellerInitials($seller->name) }}</span>
                                                <div class="min-w-0">
                                                    <p class="truncate font-bold text-kimy-ink">{{ $seller->name }}</p>
                                                    <p class="truncate text-xs text-kimy-muted">{{ $seller->business_name ?: 'Sin registrar' }}</p>
                                                </div>
                                            </div>
                                            @if ($seller->active)
                                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-[#16A34A] ring-1 ring-inset ring-emerald-200">Activo</span>
                                            @else
                                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-bold text-[#E11D48] ring-1 ring-inset ring-rose-200">Inactivo</span>
                                            @endif
                                        </div>

                                        <div class="flex items-center justify-between gap-3 text-sm">
                                            <span class="inline-flex items-center gap-1.5 font-mono text-kimy-ink">
                                                <svg class="h-4 w-4 text-[#16A34A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                                </svg>
                                                {{ $seller->phone }}
                                            </span>
                                            <span class="rounded-full bg-[#F2ECF8] px-2.5 py-0.5 text-xs font-bold text-[#43216D]">{{ $seller->packages_count }} paquetes</span>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2.5 border-t border-kimy-border pt-3">
                                            <a href="{{ route('sellers.show', $seller) }}" class="inline-flex min-h-[2.5rem] items-center justify-center gap-1.5 rounded-xl border border-[#8251A1]/50 bg-white px-3 py-2 text-xs font-bold text-[#43216D] hover:bg-[#F2ECF8]">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                                <span>Ver</span>
                                            </a>
                                            @if ($canUpdate)
                                                <a href="{{ route('sellers.edit', $seller) }}" data-seller-edit-payload='@json($editPayload)' class="inline-flex min-h-[2.5rem] items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-3 py-2 text-xs font-bold text-white hover:from-[#43216D] hover:to-[#351958]">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" /></svg>
                                                    <span>Editar</span>
                                                </a>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <!-- Vista escritorio / tablet (tabla) -->
                            <div class="hidden overflow-x-auto md:block">
                                <table class="kimy-table">
                                    <thead>
                                        <tr class="bg-[#F4EEFA]">
                                            <th class="kimy-th whitespace-nowrap bg-transparent">N.º</th>
                                            <th class="kimy-th bg-transparent">Vendedor</th>
                                            <th class="kimy-th bg-transparent">Negocio</th>
                                            <th class="kimy-th whitespace-nowrap bg-transparent">Celular</th>
                                            <th class="kimy-th whitespace-nowrap bg-transparent">Estado</th>
                                            <th class="kimy-th whitespace-nowrap bg-transparent">Paquetes</th>
                                            <th class="kimy-th whitespace-nowrap bg-transparent text-right">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-kimy-border bg-white">
                                        @foreach ($sellers as $seller)
                                            @php
                                                $rowNumber = ($sellers->firstItem() ?? 1) + $loop->index;
                                                $canUpdate = Auth::user()->can('update', $seller);
                                                $editPayload = $canUpdate ? [
                                                    'name' => $seller->name,
                                                    'phone' => $seller->phone,
                                                    'business_name' => $seller->business_name ?? '',
                                                    'notes' => $seller->notes ?? '',
                                                    'active' => (bool) $seller->active,
                                                    'updateUrl' => route('sellers.update', $seller),
                                                ] : null;
                                            @endphp
                                            <tr class="transition hover:bg-[#F9F5FC]">
                                                <td class="kimy-td whitespace-nowrap font-semibold text-kimy-muted">{{ $rowNumber }}</td>
                                                <td class="kimy-td">
                                                    <div class="flex items-center gap-3">
                                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F2ECF8] text-xs font-extrabold text-[#43216D]">{{ $sellerInitials($seller->name) }}</span>
                                                        <span class="font-bold text-kimy-ink">{{ $seller->name }}</span>
                                                    </div>
                                                </td>
                                                <td class="kimy-td text-kimy-muted">{{ $seller->business_name ?: 'Sin registrar' }}</td>
                                                <td class="kimy-td whitespace-nowrap">
                                                    <span class="inline-flex items-center gap-1.5 font-mono text-sm text-kimy-ink">
                                                        <svg class="h-4 w-4 text-[#16A34A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                                        </svg>
                                                        {{ $seller->phone }}
                                                    </span>
                                                </td>
                                                <td class="kimy-td whitespace-nowrap">
                                                    @if ($seller->active)
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-[#16A34A] ring-1 ring-inset ring-emerald-200">
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" /></svg>
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-[#E11D48] ring-1 ring-inset ring-rose-200">
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" /></svg>
                                                            Inactivo
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="kimy-td whitespace-nowrap">
                                                    <span class="inline-flex items-center rounded-full bg-[#F2ECF8] px-2.5 py-0.5 text-xs font-bold text-[#43216D]">{{ $seller->packages_count }}</span>
                                                </td>
                                                <td class="kimy-td whitespace-nowrap text-right">
                                                    <div class="inline-flex items-center justify-end gap-2">
                                                        <a href="{{ route('sellers.show', $seller) }}" class="inline-flex min-h-[2.25rem] items-center gap-1.5 rounded-xl border border-[#8251A1]/50 bg-white px-3.5 py-1.5 text-xs font-bold text-[#43216D] transition hover:border-[#43216D] hover:bg-[#F2ECF8]">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                                            <span>Ver</span>
                                                        </a>
                                                        @if ($canUpdate)
                                                            <a href="{{ route('sellers.edit', $seller) }}" data-seller-edit-payload='@json($editPayload)' class="inline-flex min-h-[2.25rem] items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-3.5 py-1.5 text-xs font-bold text-white shadow-kimy-sm transition hover:from-[#43216D] hover:to-[#351958]">
                                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" /></svg>
                                                                <span>Editar</span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Barra de paginación en español -->
                            <div class="flex flex-col gap-3 border-t border-kimy-border bg-[#FCFAFE] px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs font-medium text-kimy-muted">
                                    Mostrando <span class="font-bold text-kimy-ink">{{ $sellers->firstItem() }}</span> a <span class="font-bold text-kimy-ink">{{ $sellers->lastItem() }}</span> de <span class="font-bold text-kimy-ink">{{ $sellers->total() }}</span> {{ $sellers->total() === 1 ? 'vendedor' : 'vendedores' }}
                                </p>
                                <div class="flex items-center gap-2">
                                    @if ($sellers->onFirstPage())
                                        <span class="inline-flex min-h-[2.25rem] cursor-not-allowed items-center rounded-xl border border-kimy-border bg-white/60 px-3 text-xs font-semibold text-kimy-muted/60">‹ Anterior</span>
                                    @else
                                        <a href="{{ $sellers->previousPageUrl() }}" class="inline-flex min-h-[2.25rem] items-center rounded-xl border border-kimy-border bg-white px-3 text-xs font-semibold text-kimy-ink transition hover:bg-[#F2ECF8] hover:text-kimy-primary">‹ Anterior</a>
                                    @endif

                                    <span class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-xl bg-kimy-primary px-2.5 text-xs font-bold text-white">{{ $sellers->currentPage() }}</span>

                                    @if ($sellers->hasMorePages())
                                        <a href="{{ $sellers->nextPageUrl() }}" class="inline-flex min-h-[2.25rem] items-center rounded-xl border border-kimy-border bg-white px-3 text-xs font-semibold text-kimy-ink transition hover:bg-[#F2ECF8] hover:text-kimy-primary">Siguiente ›</a>
                                    @else
                                        <span class="inline-flex min-h-[2.25rem] cursor-not-allowed items-center rounded-xl border border-kimy-border bg-white/60 px-3 text-xs font-semibold text-kimy-muted/60">Siguiente ›</span>
                                    @endif
                                </div>
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal reutilizable de Registro / Edición de Vendedor -->
        <div
            x-cloak
            x-show="formModalOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-kimy-ink/65 p-2 backdrop-blur-[2px] sm:p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="seller-form-modal-title"
            @click.self="requestCloseFormModal()"
        >
            <div
                x-ref="sellerModal"
                x-show="formModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="flex max-h-[94vh] w-full max-w-[900px] flex-col overflow-hidden rounded-[22px] border border-kimy-border bg-white shadow-kimy-lg"
            >
                <!-- Cabecera visual degradada -->
                <div class="relative shrink-0 overflow-hidden px-5 py-4 sm:px-7 sm:py-5" style="background: linear-gradient(115deg, #43216D 0%, #7B3E9F 54%, #D875AD 100%);">
                    <div class="pointer-events-none absolute -bottom-10 right-20 h-28 w-44 rounded-full bg-white/15 blur-[1px]" aria-hidden="true"></div>
                    <div class="relative flex items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-3.5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h2 id="seller-form-modal-title" class="truncate text-xl font-extrabold tracking-tight text-white sm:text-2xl" x-text="formMode === 'edit' ? 'Editar vendedor' : 'Registrar vendedor'"></h2>
                                <p class="mt-0.5 text-xs text-white/85 sm:text-sm" x-text="formMode === 'edit' ? 'Actualiza los datos comerciales y de contacto.' : 'Registra los datos de la persona o negocio que dejará paquetes en KIMY.'"></p>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            <x-package-box-illustration class="hidden h-14 w-16 drop-shadow-md sm:block" />
                            <button
                                type="button"
                                @click="requestCloseFormModal()"
                                class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#43216D] shadow-sm transition hover:bg-[#F2ECF8] focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#43216D]"
                                aria-label="Cerrar formulario"
                            >
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cuerpo con scroll + footer fijo -->
                <form
                    method="POST"
                    :action="formAction"
                    @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                    class="flex min-h-0 flex-1 flex-col"
                >
                    @csrf
                    <template x-if="formMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="_modal_mode" :value="formMode">
                    <input type="hidden" name="_modal_action" :value="formAction">

                    <div class="flex-1 overflow-y-auto px-5 py-5 sm:px-7 sm:py-6">
                        <x-seller-form-fields />
                    </div>

                    <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-kimy-border bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-7">
                        <button
                            type="button"
                            @click="requestCloseFormModal()"
                            :disabled="submitting"
                            class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-xl border border-[#8251A1]/40 bg-white px-5 py-2.5 text-sm font-bold text-[#43216D] transition hover:bg-[#F2ECF8] focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-2 disabled:opacity-50"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                            <span>Cancelar</span>
                        </button>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-6 py-2.5 text-sm font-bold text-white shadow-kimy-md transition hover:from-[#43216D] hover:to-[#351958] focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-2 disabled:cursor-wait disabled:opacity-60"
                        >
                            <svg x-show="!submitting" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                            </svg>
                            <svg x-cloak x-show="submitting" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                            </svg>
                            <span x-show="!submitting" x-text="formMode === 'edit' ? 'Guardar cambios' : 'Guardar vendedor'"></span>
                            <span x-cloak x-show="submitting">Guardando…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
