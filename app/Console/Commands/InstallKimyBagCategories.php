<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\PackageCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InstallKimyBagCategories extends Command
{
    protected $signature = 'kimy:install-bag-categories {--company= : ULID de la empresa; por defecto usa el nombre KIMY configurado}';

    protected $description = 'Instala las categorías iniciales de bolsas sin modificar categorías existentes';

    public function handle(): int
    {
        $companies = Company::query()->when(
            $this->option('company'),
            fn ($query, $ulid) => $query->where('ulid', $ulid),
            fn ($query) => $query->where('name', config('kimy.company.name')),
        )->get();

        if ($companies->count() !== 1) {
            $this->error('No se encontró una única empresa; indique su ULID con --company.');

            return self::FAILURE;
        }

        $definitions = [
            ['small-pink-bag', 'Bolsa pequeña rosada', 'KIMBP', '#D875AD'],
            ['kraft-bag', 'Bolsa kraft', 'KIMBK', '#B78658'],
            ['medium-black-bag', 'Bolsa negra mediana', 'KIMBNM', '#242424'],
            ['large-green-bag', 'Bolsa grande verde', 'KIMBGV', '#238548'],
            ['extra-large-black-bag', 'Bolsa negra extra grande', 'KIMBNX', '#242424'],
        ];

        try {
            $created = DB::transaction(function () use ($companies, $definitions): int {
                $company = Company::query()->whereKey($companies->sole()->id)->lockForUpdate()->firstOrFail();
                $created = 0;

                foreach ($definitions as [$key, $name, $prefix, $color]) {
                    if (PackageCategory::query()->whereBelongsTo($company)->where('visual_key', $key)->exists()) {
                        continue;
                    }

                    if (PackageCategory::query()->whereBelongsTo($company)->where(fn ($query) => $query->where('name', $name)->orWhere('code_prefix', $prefix))->exists()) {
                        throw new RuntimeException("Existe una categoría con el nombre o prefijo de {$name}; revise el conflicto antes de continuar.");
                    }

                    $company->packageCategories()->create([
                        'visual_key' => $key,
                        'name' => $name,
                        'code_prefix' => $prefix,
                        'code_start' => 1,
                        'code_end' => 9999,
                        'price' => '2.00',
                        'weekly_storage_increment' => '2.00',
                        'storage_increment_interval_weeks' => 1,
                        'commission_rate' => null,
                        'color' => $color,
                        'active' => true,
                    ]);
                    $created++;
                }

                return $created;
            });
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Categorías creadas: {$created}. Las existentes se conservaron sin cambios.");

        return self::SUCCESS;
    }
}
