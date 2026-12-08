<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="'Editar ' . $package->tracking_code" subtitle="El código de seguimiento, la empresa, la sucursal y las fechas de control no se pueden modificar.">
            <x-slot name="actions">
                <a href="{{ route('packages.show', $package) }}" class="kimy-btn-secondary">Volver al paquete</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('packages.update', $package) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <x-input-error :messages="$errors->get('package')" />

                <section class="kimy-card p-5 sm:p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-primary">Vendedor y destinatario</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <x-input-label for="seller_id" value="Vendedor" />
                            <x-select-input id="seller_id" name="seller_id" class="mt-1.5" required>
                                @foreach ($sellers as $seller)
                                    <option value="{{ $seller->id }}" @selected((int) old('seller_id', $package->seller_id) === $seller->id)>
                                        {{ $seller->business_name ?: $seller->name }} · {{ $seller->phone }}{{ $seller->active ? '' : ' (inactivo, actual)' }}
                                    </option>
                                @endforeach
                            </x-select-input>
                            <p class="mt-2 text-xs text-kimy-muted">Al cambiar de vendedor se actualizan el nombre y teléfono del remitente guardados en el paquete.</p>
                            <x-input-error :messages="$errors->get('seller_id')" />
                        </div>
                        <div>
                            <x-input-label for="recipient_name" value="Nombre del destinatario" />
                            <x-text-input id="recipient_name" name="recipient_name" type="text" maxlength="150" class="mt-1.5" :value="old('recipient_name', $package->recipient_name)" required />
                            <x-input-error :messages="$errors->get('recipient_name')" />
                        </div>
                        <div>
                            <x-input-label for="recipient_phone" value="Celular del destinatario" />
                            <x-text-input id="recipient_phone" name="recipient_phone" type="text" inputmode="tel" maxlength="30" class="mt-1.5" :value="old('recipient_phone', $package->recipient_phone)" required />
                            <x-input-error :messages="$errors->get('recipient_phone')" />
                        </div>
                    </div>
                </section>

                <section class="kimy-card p-5 sm:p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-secondary">Almacenaje</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="package_category_id" value="Categoría de bolsa" />
                            <x-select-input id="package_category_id" name="package_category_id" class="mt-1.5" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-category-visual-key="{{ $category->visual_key }}" @selected((int) old('package_category_id', $package->package_category_id) === $category->id)>
                                        {{ $category->name }} · Bs {{ number_format((float) $category->price, 2) }}{{ $category->active ? '' : ' (inactiva, actual)' }}
                                    </option>
                                @endforeach
                            </x-select-input>
                            <p class="mt-2 text-xs text-kimy-muted">Si cambia la categoría, el monto de almacenaje se actualiza con su precio vigente.</p>
                            <x-input-error :messages="$errors->get('package_category_id')" />
                        </div>
                        <div>
                            <x-input-label for="storage_code" value="Código / ubicación" />
                            <x-text-input id="storage_code" name="storage_code" type="text" maxlength="50" class="mt-1.5 uppercase" :value="old('storage_code', $package->storage_code)" required />
                            <x-input-error :messages="$errors->get('storage_code')" />
                        </div>
                    </div>
                </section>

                <section class="kimy-card p-5 sm:p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-muted">Información del paquete</h2>
                    <div class="mt-5 space-y-5">
                        <div>
                            <x-input-label for="description" value="Descripción" />
                            <x-textarea-input id="description" name="description" rows="3" maxlength="1000" class="mt-1.5">{{ old('description', $package->description) }}</x-textarea-input>
                            <x-input-error :messages="$errors->get('description')" />
                        </div>
                        <div>
                            <x-input-label for="notes" value="Observaciones" />
                            <x-textarea-input id="notes" name="notes" rows="4" maxlength="2000" class="mt-1.5">{{ old('notes', $package->notes) }}</x-textarea-input>
                            <x-input-error :messages="$errors->get('notes')" />
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('packages.show', $package) }}" class="kimy-btn-secondary">Cancelar</a>
                    <x-primary-button>Guardar cambios</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
