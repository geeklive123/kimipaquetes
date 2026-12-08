<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Nuevo paquete" subtitle="Registra los datos de recepción, almacenaje y cobro.">
            <x-slot name="actions">
                <a href="{{ route('packages.index') }}" class="kimy-btn-secondary">Volver al listado</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('packages.store') }}" class="space-y-6">
                @csrf

                <section
                    x-data="{
                        query: '',
                        selected: @js((string) old('seller_id', $preselectedSellerId)),
                        sellers: @js($sellers->map(fn ($seller) => ['id' => (string) $seller->id, 'name' => $seller->name, 'business' => $seller->business_name, 'phone' => $seller->phone])->values()),
                        get filtered() {
                            const search = this.query.toLocaleLowerCase().trim();
                            return search === '' ? this.sellers : this.sellers.filter((seller) => `${seller.name} ${seller.business ?? ''} ${seller.phone}`.toLocaleLowerCase().includes(search));
                        },
                        get chosen() { return this.sellers.find((seller) => seller.id === this.selected); }
                    }"
                    class="kimy-card border-t-4 border-t-kimy-primary p-5 sm:p-6"
                >
                    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-kimy-primary">VENDEDOR</p>
                            <p class="mt-1 text-sm text-kimy-muted">Selecciona quién deja el paquete en custodia.</p>
                        </div>
                        <a href="{{ route('sellers.create', ['return_to' => 'packages.create']) }}" class="kimy-btn-secondary">+ Nuevo vendedor</a>
                    </div>
                    @if (session('status'))
                        <x-alert type="success" class="mb-4">{{ session('status') }}</x-alert>
                    @endif
                    <input type="hidden" name="seller_id" :value="selected">
                    <x-input-label for="seller_search" value="Buscar vendedor activo" />
                    <input id="seller_search" x-model="query" data-prevent-enter-submit type="search" placeholder="Nombre, negocio o celular" class="kimy-input mt-1.5" autofocus />
                    <div class="mt-3 max-h-56 space-y-1.5 overflow-y-auto rounded-xl border border-kimy-border bg-kimy-bg/40 p-2">
                        <template x-for="seller in filtered" :key="seller.id">
                            <button type="button" @click="selected = seller.id" class="flex w-full items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-left transition" :class="selected === seller.id ? 'bg-kimy-primary-soft ring-1 ring-kimy-primary' : 'bg-kimy-surface hover:bg-kimy-surface-muted'">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold text-kimy-ink" x-text="seller.name"></span>
                                    <span class="block truncate text-xs text-kimy-muted" x-text="seller.business || 'Sin negocio registrado'"></span>
                                </span>
                                <span class="shrink-0 font-mono text-xs font-medium text-kimy-muted" x-text="seller.phone"></span>
                            </button>
                        </template>
                        <p x-show="filtered.length === 0" class="px-3 py-4 text-center text-sm text-kimy-muted">No hay vendedores que coincidan.</p>
                    </div>
                    <div x-show="chosen" class="mt-3 rounded-xl border border-kimy-primary-border bg-kimy-primary-soft px-4 py-3 text-sm text-kimy-primary">
                        <span class="font-semibold">Seleccionado:</span> <span x-text="chosen ? (chosen.business || chosen.name) : ''"></span>
                    </div>
                    <x-input-error :messages="$errors->get('seller_id')" />
                </section>

                <section class="kimy-card border-t-4 border-t-kimy-secondary p-5 sm:p-6">
                    <div class="mb-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-kimy-secondary">DATOS DE QUIEN RECOGERÁ</p>
                        <p class="mt-1 text-sm text-kimy-muted">Persona que recogerá el paquete.</p>
                    </div>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <x-input-label for="recipient_name" value="Nombre" />
                            <x-text-input id="recipient_name" name="recipient_name" type="text" class="mt-1.5" :value="old('recipient_name', $recipientPrefill['name'] ?? '')" required />
                            <x-input-error :messages="$errors->get('recipient_name')" />
                        </div>
                        <div>
                            <x-input-label for="recipient_phone" value="Celular" />
                            <x-text-input id="recipient_phone" name="recipient_phone" type="text" inputmode="tel" class="mt-1.5" :value="old('recipient_phone', $recipientPrefill['phone'] ?? '')" required />
                            <x-input-error :messages="$errors->get('recipient_phone')" />
                        </div>
                    </div>
                </section>

                <section x-data="{
                    selected: @js((string) old('package_category_id')),
                    categories: @js($categories->map(fn ($category) => [
                        'id' => (string) $category->id,
                        'price' => number_format((float) $category->price, 2),
                        'name' => $category->name,
                        'increment' => number_format((float) $category->weekly_storage_increment, 2),
                        'intervalWeeks' => (int) $category->storage_increment_interval_weeks,
                    ])->values()),
                    get chosenCategory() { return this.categories.find((category) => category.id === this.selected); },
                    get chosenIncrementText() {
                        if (!this.chosenCategory) return '';
                        const weeks = this.chosenCategory.intervalWeeks;
                        return `+Bs ${this.chosenCategory.increment} cada ${weeks === 1 ? '7 días' : weeks + ' semanas'}`;
                    }
                }" class="kimy-card border-t-4 border-t-kimy-accent p-5 sm:p-6">
                    <div class="mb-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-kimy-primary">TIPO DE BOLSA, UBICACIÓN Y PAGO</p>
                        <p class="mt-1 text-sm text-kimy-muted">Selecciona el tipo de bolsa, asigna la ubicación física y define el estado de pago.</p>
                    </div>
                    <fieldset>
                        <legend class="text-sm font-semibold text-kimy-ink">Categoría de bolsa</legend>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                            @forelse ($categories as $category)
                                @php
                                    $intervalWeeks = (int) $category->storage_increment_interval_weeks;
                                    $incrementText = '+Bs ' . number_format((float) $category->weekly_storage_increment, 2)
                                        . ($intervalWeeks === 1 ? ' / 7 días' : ' / ' . $intervalWeeks . ' sem.');
                                @endphp
                                <label
                                    data-category-visual-key="{{ $category->visual_key }}"
                                    class="group relative flex cursor-pointer flex-col items-center justify-between rounded-2xl border-2 p-3 text-center transition focus-within:ring-2 focus-within:ring-[#8251A1] focus-within:ring-offset-1 sm:p-3.5"
                                    :class="selected == '{{ $category->id }}'
                                        ? 'border-[#43216D] bg-[#F2ECF8] shadow-kimy-md ring-2 ring-[#43216D]/20'
                                        : 'border-kimy-border bg-white hover:border-[#8251A1]/70 hover:bg-[#F9F5FC]'"
                                >
                                    <input type="radio" name="package_category_id" value="{{ $category->id }}" x-model="selected" class="sr-only" required>

                                    <span
                                        class="absolute right-2.5 top-2.5 flex h-5 w-5 items-center justify-center rounded-full border transition"
                                        :class="selected == '{{ $category->id }}'
                                            ? 'border-[#43216D] bg-[#43216D] text-white'
                                            : 'border-kimy-border bg-white text-transparent'"
                                        aria-hidden="true"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.3a1 1 0 0 1-1.42.004L3.29 9.258a1 1 0 1 1 1.414-1.414l4.04 4.04 6.543-6.588a1 1 0 0 1 1.417-.006Z" clip-rule="evenodd" />
                                        </svg>
                                    </span>

                                    <div class="mt-1 flex h-16 w-16 items-center justify-center rounded-xl bg-white/80 p-1 shadow-sm transition group-hover:scale-105 sm:h-[4.5rem] sm:w-[4.5rem]">
                                        <x-package-bag-illustration :visual-key="$category->visual_key" class="h-14 w-14 sm:h-16 sm:w-16" />
                                    </div>

                                    <div class="mt-2.5 w-full space-y-1">
                                        <span class="block text-xs font-bold leading-snug text-kimy-ink sm:text-sm">{{ $category->name }}</span>
                                        <span class="block text-base font-black tracking-tight text-[#43216D] sm:text-lg">Bs {{ number_format((float) $category->price, 2) }}</span>
                                        <span class="block rounded-full bg-white/80 px-2 py-0.5 text-[11px] font-semibold text-kimy-muted ring-1 ring-kimy-border/70">{{ $incrementText }}</span>
                                    </div>
                                </label>
                            @empty
                                <p class="col-span-2 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 sm:col-span-3 lg:col-span-5">No hay categorías activas. Solicita a un administrador que configure una.</p>
                            @endforelse
                        </div>
                        <x-input-error :messages="$errors->get('package_category_id')" />
                    </fieldset>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 sm:items-end">
                        <div>
                            <x-input-label for="storage_code" value="Código / ubicación de almacenaje" />
                            <x-text-input id="storage_code" name="storage_code" type="text" maxlength="50" class="mt-1.5 uppercase" :value="old('storage_code')" placeholder="Ej.: S5-11" required />
                            <x-input-error :messages="$errors->get('storage_code')" />
                        </div>
                        <div class="rounded-xl border border-kimy-primary-border bg-kimy-primary-soft px-4 py-3">
                            <p class="text-xs font-semibold uppercase tracking-wider text-kimy-muted">Bolsa seleccionada</p>
                            <template x-if="chosenCategory">
                                <div class="mt-1 flex flex-wrap items-baseline justify-between gap-2">
                                    <span class="text-sm font-bold text-kimy-ink" x-text="chosenCategory.name"></span>
                                    <span class="text-xl font-extrabold text-kimy-primary" x-text="`Bs ${chosenCategory.price}`"></span>
                                </div>
                            </template>
                            <template x-if="chosenCategory">
                                <p class="mt-0.5 text-xs font-medium text-kimy-muted" x-text="chosenIncrementText"></p>
                            </template>
                            <template x-if="!chosenCategory">
                                <p class="mt-1 text-base font-extrabold text-kimy-primary">Selecciona una bolsa</p>
                            </template>
                        </div>
                    </div>
                    <fieldset class="mt-5">
                        <legend class="text-sm font-semibold text-kimy-ink">Estado de pago</legend>
                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-rose-200 bg-rose-50/70 px-4 py-3 text-sm font-semibold text-rose-900">
                                <input type="radio" name="payment_status" value="pending" class="border-rose-300 text-rose-600 focus:ring-rose-500" @checked(old('payment_status', 'pending') === 'pending')>
                                Por pagar
                            </label>
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-3 text-sm font-semibold text-emerald-900">
                                <input type="radio" name="payment_status" value="paid" class="border-emerald-300 text-emerald-600 focus:ring-emerald-600" @checked(old('payment_status') === 'paid')>
                                Pagado
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-kimy-muted">El monto pagado se calcula en el servidor con la tarifa vigente del paquete.</p>
                        <x-input-error :messages="$errors->get('payment_status')" />
                    </fieldset>
                </section>

                <section class="kimy-card p-5 sm:p-6">
                    <div class="mb-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-kimy-muted">INFORMACIÓN DEL PAQUETE</p>
                        <p class="mt-1 text-sm text-kimy-muted">Detalles para identificar el paquete con facilidad.</p>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <x-input-label for="description" value="Descripción" />
                            <x-textarea-input id="description" name="description" rows="3" maxlength="1000" class="mt-1.5">{{ old('description') }}</x-textarea-input>
                            <x-input-error :messages="$errors->get('description')" />
                        </div>
                        <div>
                            <x-input-label for="notes" value="Observaciones" />
                            <x-textarea-input id="notes" name="notes" rows="4" maxlength="2000" class="mt-1.5">{{ old('notes') }}</x-textarea-input>
                            <x-input-error :messages="$errors->get('notes')" />
                        </div>
                    </div>
                </section>

                <div class="flex justify-end">
                    <x-primary-button class="w-full justify-center px-6 py-3 sm:w-auto">REGISTRAR PAQUETE</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
