@php
    $totalCategories = $categories->count();
    $activeCategories = $categories->where('active', true)->count();
    $inactiveCategories = $categories->where('active', false)->count();
    $gridColsClass = $totalCategories <= 2
        ? 'grid-cols-1 md:grid-cols-2'
        : 'grid-cols-1 md:grid-cols-2 xl:grid-cols-3';

    $reopenMode = $errors->any() && in_array(old('_modal_mode'), ['create', 'edit'], true)
        ? old('_modal_mode')
        : null;
    $reopenAction = $reopenMode === 'edit' && old('_modal_action')
        ? (string) old('_modal_action')
        : route('package-categories.store');
@endphp

<x-app-layout>
    <div
        x-data="{
            selectedCategory: null,
            formModalOpen: @js($reopenMode !== null),
            formMode: @js($reopenMode ?? 'create'),
            formAction: @js($reopenAction),
            submitting: false,
            dirty: false,
            form: {
                name: @js((string) old('name', '')),
                visual_key: '',
                code_prefix: @js((string) old('code_prefix', '')),
                price: @js((string) old('price', '')),
                commission_rate: @js((string) old('commission_rate', '')),
                weekly_storage_increment: @js((string) old('weekly_storage_increment', '0.00')),
                storage_increment_interval_weeks: @js((string) old('storage_increment_interval_weeks', '1')),
                code_start: @js((string) old('code_start', '1')),
                code_end: @js((string) old('code_end', '9999')),
                color: @js((string) old('color', '#43216D')),
                active: @js((bool) old('active', true)),
            },
            init() {
                this.$watch('formModalOpen', (open) => {
                    document.body.classList.toggle('overflow-hidden', open || this.selectedCategory !== null);
                    if (open) {
                        this.$nextTick(() => {
                            const invalid = this.$refs.categoryModal?.querySelector('[aria-invalid=true]');
                            if (invalid) {
                                invalid.focus();
                            } else {
                                this.$refs.nameInput?.focus();
                            }
                        });
                    }
                });
                this.$watch('selectedCategory', (cat) => {
                    document.body.classList.toggle('overflow-hidden', this.formModalOpen || cat !== null);
                });
                if (this.formModalOpen) {
                    document.body.classList.add('overflow-hidden');
                    this.$nextTick(() => {
                        const invalid = this.$refs.categoryModal?.querySelector('[aria-invalid=true]');
                        (invalid || this.$refs.nameInput)?.focus();
                    });
                }
            },
            markDirty() { this.dirty = true; },
            openDetail(category) {
                this.selectedCategory = category;
            },
            closeDetail() {
                this.selectedCategory = null;
            },
            openCreateModal() {
                this.selectedCategory = null;
                this.formMode = 'create';
                this.formAction = @js(route('package-categories.store'));
                this.submitting = false;
                this.dirty = false;
                this.form = {
                    name: '',
                    visual_key: '',
                    code_prefix: '',
                    price: '',
                    commission_rate: '',
                    weekly_storage_increment: '0.00',
                    storage_increment_interval_weeks: '1',
                    code_start: '1',
                    code_end: '9999',
                    color: '#43216D',
                    active: true,
                };
                this.formModalOpen = true;
            },
            openEditModal(category) {
                this.selectedCategory = null;
                this.formMode = 'edit';
                this.formAction = category.updateUrl;
                this.submitting = false;
                this.dirty = false;
                this.form = {
                    name: category.name ?? '',
                    visual_key: category.visual_key ?? '',
                    code_prefix: category.code_prefix ?? '',
                    price: category.priceRaw ?? '',
                    commission_rate: category.commissionRaw ?? '',
                    weekly_storage_increment: category.incrementRaw ?? '0.00',
                    storage_increment_interval_weeks: String(category.intervalWeeks ?? 1),
                    code_start: String(category.code_start ?? '1'),
                    code_end: String(category.code_end ?? '9999'),
                    color: category.color || '#43216D',
                    active: Boolean(category.active),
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
            handleEscape() {
                if (this.formModalOpen) {
                    this.requestCloseFormModal();
                } else if (this.selectedCategory !== null) {
                    this.closeDetail();
                }
            },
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
        @keydown.escape.window="handleEscape()"
    >
        <!-- Encabezado principal -->
        <div class="border-b border-kimy-border bg-kimy-surface">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#F2ECF8] text-[#43216D] shadow-kimy-sm">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6h.008v.008H6V6Z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-2xl font-extrabold tracking-tight text-kimy-ink">Categorías de paquetes</h1>
                            <p class="mt-0.5 text-sm text-kimy-muted">Administra los tipos de bolsa, tarifas iniciales, recargos semanales y comisiones.</p>
                        </div>
                    </div>

                    @can('create', \App\Models\PackageCategory::class)
                        <a
                            href="{{ route('package-categories.create') }}"
                            @click.prevent="openCreateModal()"
                            class="inline-flex min-h-[2.75rem] shrink-0 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-5 py-2.5 text-sm font-bold text-white shadow-kimy-md transition hover:from-[#43216D] hover:to-[#351958] focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-2"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Nueva categoría</span>
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        <div class="py-7 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">
                @if (session('status'))
                    <x-alert type="success">{{ session('status') }}</x-alert>
                @endif

                <!-- Tarjetas de resumen dinámicas -->
                <section aria-label="Resumen de categorías" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <article class="flex items-center gap-4 rounded-[20px] border border-[#E6DDF0] bg-[#F4EEFA] px-5 py-4 shadow-kimy-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#E8DCF6] text-[#43216D]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 2 8.5 12 14l10-5.5L12 3Zm0 15.5-8.5-4.7M12 18.5l8.5-4.7M3.5 17.5 12 22l8.5-4.5" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-kimy-muted sm:text-sm">Total de categorías</p>
                            <p class="mt-0.5 text-3xl font-black tracking-tight text-kimy-ink">{{ $totalCategories }}</p>
                        </div>
                    </article>

                    <article class="flex items-center gap-4 rounded-[20px] border border-[#D4F3DF] bg-[#EFFCF3] px-5 py-4 shadow-kimy-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#D8F7E3] text-[#16A34A]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#166534] sm:text-sm">Categorías activas</p>
                            <p class="mt-0.5 text-3xl font-black tracking-tight text-kimy-ink">{{ $activeCategories }}</p>
                        </div>
                    </article>

                    <article class="flex items-center gap-4 rounded-[20px] border border-[#F8DCE7] bg-[#FDF2F8] px-5 py-4 shadow-kimy-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#FCE0EA] text-[#E11D48]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#9F1239] sm:text-sm">Categorías inactivas</p>
                            <p class="mt-0.5 text-3xl font-black tracking-tight text-kimy-ink">{{ $inactiveCategories }}</p>
                        </div>
                    </article>
                </section>

                @if ($categories->isEmpty())
                    <section class="rounded-[22px] border border-dashed border-kimy-primary-border bg-white px-6 py-12 text-center shadow-kimy-sm">
                        <div class="mx-auto flex h-20 w-24 items-center justify-center">
                            <x-package-bag-illustration class="h-20 w-20" />
                        </div>
                        <h2 class="mt-4 text-lg font-extrabold text-kimy-ink">Todavía no hay categorías registradas</h2>
                        <p class="mx-auto mt-1.5 max-w-md text-sm text-kimy-muted">Configura los tipos de bolsa y tarifas de almacenaje para empezar a recibir paquetes.</p>
                        @can('create', \App\Models\PackageCategory::class)
                            <div class="mt-6">
                                <a
                                    href="{{ route('package-categories.create') }}"
                                    @click.prevent="openCreateModal()"
                                    class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-5 py-2.5 text-sm font-bold text-white shadow-kimy-md transition hover:from-[#43216D] hover:to-[#351958]"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    <span>Crear primera categoría</span>
                                </a>
                            </div>
                        @endcan
                    </section>
                @else
                    <section aria-label="Listado de categorías" class="grid {{ $gridColsClass }} gap-6">
                        @foreach ($categories as $category)
                            @php
                                $formattedPrice = 'Bs ' . number_format((float) $category->price, 2);
                                $formattedCommission = $category->commission_rate === null
                                    ? 'Sin configurar'
                                    : 'Bs ' . number_format((float) $category->commission_rate, 2);
                                $formattedIncrement = 'Bs ' . number_format((float) $category->weekly_storage_increment, 2);
                                $frequencyText = 'cada ' . $category->storage_increment_interval_weeks . ' ' . ($category->storage_increment_interval_weeks === 1 ? 'semana' : 'semanas');
                                $canUpdate = Auth::user()->can('update', $category);
                                $visualTypeLabel = match ($category->visual_key) {
                                    'small-pink-bag' => 'Bolsa pequeña rosada',
                                    'kraft-bag' => 'Bolsa kraft',
                                    'medium-black-bag' => 'Bolsa negra mediana',
                                    'large-green-bag' => 'Bolsa grande verde',
                                    'extra-large-black-bag' => 'Bolsa negra extra grande',
                                    default => 'Bolsa estándar',
                                };
                                $categoryPayload = [
                                    'name' => $category->name,
                                    'visual_key' => $category->visual_key ?? '',
                                    'visualTypeLabel' => $visualTypeLabel,
                                    'code_prefix' => $category->code_prefix,
                                    'code_start' => $category->code_start,
                                    'code_end' => $category->code_end,
                                    'active' => (bool) $category->active,
                                    'range' => $category->codeRange(),
                                    'price' => $formattedPrice,
                                    'priceRaw' => number_format((float) $category->price, 2, '.', ''),
                                    'commission' => $formattedCommission,
                                    'commissionRaw' => $category->commission_rate === null ? '' : number_format((float) $category->commission_rate, 2, '.', ''),
                                    'increment' => $formattedIncrement,
                                    'incrementRaw' => number_format((float) $category->weekly_storage_increment, 2, '.', ''),
                                    'intervalWeeks' => (int) $category->storage_increment_interval_weeks,
                                    'frequency' => $frequencyText,
                                    'color' => $category->color ?: '#43216D',
                                    'editUrl' => $canUpdate ? route('package-categories.edit', $category) : null,
                                    'updateUrl' => $canUpdate ? route('package-categories.update', $category) : null,
                                ];
                            @endphp

                            <article class="group flex flex-col overflow-hidden rounded-[22px] border border-[#E6DDF0] bg-white shadow-kimy-md transition duration-200 hover:-translate-y-0.5 hover:shadow-kimy-lg">
                                <!-- Cabecera degradada con ilustración -->
                                <div
                                    class="relative overflow-hidden px-5 pb-7 pt-5 sm:px-6"
                                    style="background: linear-gradient(115deg, #43216D 0%, #7B3E9F 54%, #D875AD 100%);"
                                >
                                    <div class="pointer-events-none absolute -bottom-12 right-12 h-32 w-48 rounded-full bg-white/15 blur-[1px]" aria-hidden="true"></div>
                                    <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-[#FDF2F8]/15" aria-hidden="true"></div>

                                    <div class="relative flex items-start justify-between gap-3">
                                        <div class="min-w-0 flex-1 space-y-2.5">
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/25">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                                    </svg>
                                                </span>
                                                <h2 class="min-w-0 break-words text-xl font-extrabold leading-tight tracking-tight text-white sm:text-2xl">{{ $category->name }}</h2>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-2 pl-0.5">
                                                @if ($category->active)
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-bold text-[#16A34A] shadow-sm">
                                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                                        </svg>
                                                        Activa
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-bold text-[#E11D48] shadow-sm">
                                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                                                        </svg>
                                                        Inactiva
                                                    </span>
                                                @endif

                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-2.5 py-1 text-[11px] font-semibold text-white ring-1 ring-white/30">
                                                    <span>{{ $visualTypeLabel }}</span>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="shrink-0 self-end rounded-2xl bg-white/90 p-1.5 shadow-md ring-1 ring-white/60">
                                            <x-package-bag-illustration :visual-key="$category->visual_key" class="h-16 w-16 transition duration-200 group-hover:scale-105 sm:h-[4.5rem] sm:w-[4.5rem]" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Cuerpo blanco con cuadrícula comercial 2x2 -->
                                <div class="-mt-3 flex flex-1 flex-col justify-between rounded-t-[20px] bg-white px-5 pb-5 pt-5 sm:px-6">
                                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div class="flex items-start gap-3 rounded-2xl bg-[#FDF2F8] p-3.5 ring-1 ring-[#F5D0E6]/60">
                                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/85 text-[#9D2E76]">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <dt class="text-xs font-semibold text-[#9D2E76]">Precio inicial</dt>
                                                <dd class="mt-0.5 break-words text-2xl font-black tracking-tight text-[#43216D]">{{ $formattedPrice }}</dd>
                                            </div>
                                        </div>

                                        <div class="flex items-start gap-3 rounded-2xl bg-[#F5F0FA] p-3.5">
                                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/80 text-[#43216D]">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <dt class="text-xs font-medium text-kimy-muted">Incremento de almacenaje</dt>
                                                <dd class="mt-0.5 text-lg font-extrabold leading-tight text-kimy-ink">+{{ $formattedIncrement }}</dd>
                                                <p class="mt-0.5 text-xs font-medium text-kimy-muted">{{ $frequencyText }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-start gap-3 rounded-2xl bg-[#F5F0FA] p-3.5">
                                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/80 text-[#43216D]">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <dt class="text-xs font-medium text-kimy-muted">Comisión por entrega</dt>
                                                <dd class="mt-0.5 text-base font-extrabold text-kimy-ink">{{ $formattedCommission }}</dd>
                                            </div>
                                        </div>

                                        <div class="flex items-start gap-3 rounded-2xl bg-[#F5F0FA] p-3.5">
                                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/80 text-[#43216D]">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <dt class="text-xs font-medium text-kimy-muted">Prefijo interno</dt>
                                                <dd class="mt-0.5 font-mono text-base font-extrabold text-kimy-ink">{{ $category->code_prefix }}</dd>
                                            </div>
                                        </div>
                                    </dl>

                                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        @if ($canUpdate)
                                            <a
                                                href="{{ route('package-categories.edit', $category) }}"
                                                @click.prevent='openEditModal(@json($categoryPayload))'
                                                class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#5B2A86] to-[#43216D] px-4 py-2.5 text-sm font-bold text-white shadow-kimy-sm transition hover:from-[#43216D] hover:to-[#351958] focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-2"
                                            >
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                                <span>Editar</span>
                                            </a>
                                        @endif

                                        <button
                                            type="button"
                                            @click='openDetail(@json($categoryPayload))'
                                            class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-xl border border-[#8251A1]/50 bg-white px-4 py-2.5 text-sm font-bold text-[#43216D] shadow-kimy-sm transition hover:border-[#43216D] hover:bg-[#F2ECF8] focus:outline-none focus:ring-2 focus:ring-kimy-secondary focus:ring-offset-2"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                            <span>Ver detalle</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>
                @endif
            </div>
        </div>

        <!-- Modal interactivo reutilizable de Creación / Edición -->
        <div
            x-cloak
            x-show="formModalOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-kimy-ink/65 p-2 backdrop-blur-[2px] sm:p-4 lg:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="category-form-modal-title"
            @click.self="requestCloseFormModal()"
        >
            <div
                x-ref="categoryModal"
                x-show="formModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="flex max-h-[94vh] w-full max-w-[1200px] flex-col overflow-hidden rounded-[22px] border border-kimy-border bg-white shadow-kimy-lg"
            >
                <!-- Cabecera visual degradada fija -->
                <div class="relative shrink-0 overflow-hidden px-5 py-4 sm:px-7 sm:py-5" style="background: linear-gradient(115deg, #43216D 0%, #7B3E9F 54%, #D875AD 100%);">
                    <div class="pointer-events-none absolute -bottom-10 right-20 h-28 w-44 rounded-full bg-white/15 blur-[1px]" aria-hidden="true"></div>
                    <div class="relative flex items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-3.5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h2 id="category-form-modal-title" class="truncate text-xl font-extrabold tracking-tight text-white sm:text-2xl" x-text="formMode === 'edit' ? 'Editar categoría' : 'Crear nueva categoría'"></h2>
                                <p class="mt-0.5 text-xs text-white/85 sm:text-sm">Define el tipo de bolsa, sus tarifas iniciales y las condiciones de almacenaje.</p>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            <div class="hidden rounded-2xl bg-white/90 p-1.5 shadow-md sm:block">
                                <x-package-bag-illustration class="h-12 w-12" />
                            </div>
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

                <!-- Formulario con desplazamiento interno y footer fijo -->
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
                        <x-package-category-form-fields :in-modal="true" />
                    </div>

                    <!-- Footer fijo -->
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
                            <span x-show="!submitting" x-text="formMode === 'edit' ? 'Guardar cambios' : 'Guardar categoría'"></span>
                            <span x-cloak x-show="submitting">Guardando…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal de detalle de solo lectura (Alpine.js) -->
        <div
            x-cloak
            x-show="selectedCategory !== null"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-kimy-ink/60 p-4 backdrop-blur-[2px]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="category-detail-title"
            @click.self="closeDetail()"
        >
            <div
                x-show="selectedCategory !== null"
                x-transition
                class="w-full max-w-lg overflow-hidden rounded-[22px] border border-kimy-border bg-white shadow-kimy-lg"
            >
                <div class="relative px-6 py-5" style="background: linear-gradient(115deg, #43216D 0%, #7B3E9F 55%, #D875AD 100%);">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Detalle de categoría</p>
                            <h3 id="category-detail-title" class="mt-1 break-words text-xl font-extrabold text-white" x-text="selectedCategory?.name"></h3>
                        </div>
                        <button type="button" @click="closeDetail()" class="rounded-xl bg-white/15 p-2 text-white transition hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white" aria-label="Cerrar detalle">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="space-y-4 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-kimy-border pb-4">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset"
                            :class="selectedCategory?.active ? 'bg-emerald-50 text-[#16A34A] ring-emerald-200' : 'bg-rose-50 text-[#E11D48] ring-rose-200'"
                            x-text="selectedCategory?.active ? 'Activa' : 'Inactiva'"
                        ></span>
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-kimy-muted">
                            <span>Color:</span>
                            <span class="h-3.5 w-3.5 rounded-full border border-kimy-border" :style="`background-color: ${selectedCategory?.color || '#43216D'}`"></span>
                            <span class="font-mono font-semibold text-kimy-ink" x-text="selectedCategory?.color"></span>
                        </span>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-[#F5F0FA] p-3.5">
                            <dt class="text-xs font-medium text-kimy-muted">Tipo visual de bolsa</dt>
                            <dd class="mt-1 text-base font-extrabold text-kimy-ink" x-text="selectedCategory?.visualTypeLabel"></dd>
                        </div>
                        <div class="rounded-2xl bg-[#FDF2F8] p-3.5">
                            <dt class="text-xs font-semibold text-[#9D2E76]">Precio inicial</dt>
                            <dd class="mt-1 text-xl font-black text-[#43216D]" x-text="selectedCategory?.price"></dd>
                        </div>
                        <div class="rounded-2xl bg-[#F5F0FA] p-3.5">
                            <dt class="text-xs font-medium text-kimy-muted">Comisión por entrega</dt>
                            <dd class="mt-1 text-base font-extrabold text-kimy-ink" x-text="selectedCategory?.commission"></dd>
                        </div>
                        <div class="rounded-2xl bg-[#F5F0FA] p-3.5">
                            <dt class="text-xs font-medium text-kimy-muted">Incremento de almacenaje</dt>
                            <dd class="mt-1 text-base font-extrabold text-kimy-ink" x-text="selectedCategory?.increment"></dd>
                            <p class="mt-0.5 text-xs font-medium text-kimy-muted" x-text="selectedCategory?.frequency"></p>
                        </div>
                    </dl>

                    <div class="flex flex-col-reverse gap-3 border-t border-kimy-border pt-4 sm:flex-row sm:justify-end">
                        <button type="button" @click="closeDetail()" class="kimy-btn-secondary">Cerrar</button>
                        <template x-if="selectedCategory?.updateUrl">
                            <button type="button" @click="openEditModal(selectedCategory)" class="kimy-btn-primary">Editar categoría</button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
