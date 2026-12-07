<?php

namespace Database\Seeders;

use App\Actions\Packages\CancelPackageAction;
use App\Actions\Packages\CreatePackageAction;
use App\Actions\Packages\DeliverPackageAction;
use App\Actions\Packages\GeneratePickupTokenAction;
use App\Actions\Packages\MarkPackageAsPaidAction;
use App\Actions\SellerCommissions\CreateSellerCommissionSettlementAction;
use App\Enums\PackagePaymentStatus;
use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class DemoSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureIsolatedDatabase();

        $password = config('kimy.demo_password');

        if (! is_string($password) || mb_strlen($password, 'UTF-8') < 6 || strlen($password) > 72) {
            throw new LogicException('Set KIMY_DEMO_PASSWORD to at least 6 characters and at most 72 bytes for this process.');
        }

        foreach (['companies', 'branches', 'users', 'sellers', 'package_categories', 'packages'] as $table) {
            if (DB::table($table)->exists()) {
                throw new LogicException('The demonstration database must be empty before seeding.');
            }
        }

        DB::transaction(function () use ($password): void {
            $company = Company::query()->create(['name' => 'Empresa DEMO', 'active' => true]);
            Branch::query()->create([
                'company_id' => $company->id,
                'name' => (string) config('kimy.main_branch.name'),
                'active' => true,
            ]);

            $admin = User::query()->create([
                'company_id' => $company->id, 'name' => 'Administrador DEMO',
                'email' => 'admin.demo@example.test', 'password' => $password,
                'role' => UserRole::Admin, 'active' => true,
            ]);
            $operator = User::query()->create([
                'company_id' => $company->id, 'name' => 'Operador DEMO',
                'email' => 'operador.demo@example.test', 'password' => $password,
                'role' => UserRole::Operator, 'active' => true,
            ]);
            $seller = Seller::query()->create([
                'company_id' => $company->id, 'name' => 'Vendedor DEMO A',
                'phone' => '70000001', 'active' => true,
            ]);
            Seller::query()->create([
                'company_id' => $company->id, 'name' => 'Vendedor DEMO B',
                'phone' => '70000002', 'active' => true,
            ]);
            $category = PackageCategory::query()->create([
                'company_id' => $company->id, 'name' => 'Categoria DEMO',
                'code_prefix' => 'D', 'code_start' => 1, 'code_end' => 50,
                'price' => '10.00', 'weekly_storage_increment' => '2.00',
                'storage_increment_interval_weeks' => 1, 'commission_rate' => '1.00',
                'color' => '#8251A1', 'active' => true,
            ]);
            PackageCategory::query()->create([
                'company_id' => $company->id, 'name' => 'Categoria DEMO B',
                'code_prefix' => 'E', 'code_start' => 1, 'code_end' => 30,
                'price' => '15.00', 'weekly_storage_increment' => '3.00',
                'storage_increment_interval_weeks' => 2, 'commission_rate' => '2.00',
                'color' => '#43216D', 'active' => true,
            ]);

            $this->createPackage($operator, $seller, $category, 'DEMO-01');
            $ready = $this->createPackage($operator, $seller, $category, 'DEMO-02');
            $ready->update(['received_at' => now()->subDays(16)]);
            app(GeneratePickupTokenAction::class)->execute($operator, $ready);

            $paid = $this->createPackage($operator, $seller, $category, 'DEMO-03');
            app(GeneratePickupTokenAction::class)->execute($operator, $paid);
            app(MarkPackageAsPaidAction::class)->execute($operator, $paid);

            $delivered = $this->createPackage($operator, $seller, $category, 'DEMO-04');
            $token = app(GeneratePickupTokenAction::class)->execute($operator, $delivered);
            app(MarkPackageAsPaidAction::class)->execute($operator, $delivered);
            app(DeliverPackageAction::class)->execute($operator, $token['rawToken']);
            app(CreateSellerCommissionSettlementAction::class)->execute($admin, $seller, [
                'date_from' => now()->toDateString(), 'date_to' => now()->toDateString(),
                'notes' => 'Datos ficticios para demostracion.',
            ]);

            $cancelled = $this->createPackage($operator, $seller, $category, 'DEMO-05');
            app(GeneratePickupTokenAction::class)->execute($operator, $cancelled);
            app(CancelPackageAction::class)->execute($admin, $cancelled, 'Ejemplo ficticio de cancelacion');
        });
    }

    private function createPackage(User $user, Seller $seller, PackageCategory $category, string $storageCode): Package
    {
        return app(CreatePackageAction::class)->execute($user, [
            'seller_id' => $seller->id, 'package_category_id' => $category->id,
            'storage_code' => $storageCode, 'recipient_name' => 'Destinatario DEMO',
            'recipient_phone' => '70000003', 'payment_status' => PackagePaymentStatus::Pending->value,
            'notes' => 'Datos ficticios para demostracion.',
        ]);
    }

    private function ensureIsolatedDatabase(): void
    {
        if (config('database.default') !== 'sqlite' || ! app()->environment(['local', 'testing'])) {
            throw new LogicException('Demonstration data requires the isolated local SQLite database.');
        }

        $database = DB::connection()->getDatabaseName();

        if (app()->environment('testing') && $database === ':memory:') {
            return;
        }

        $expected = realpath(database_path('kimy_paquetes_demo.sqlite'));
        $directory = realpath(database_path());

        if (! app()->environment('local') || $expected === false || $directory === false
            || strcasecmp($expected, $directory.DIRECTORY_SEPARATOR.'kimy_paquetes_demo.sqlite') !== 0
            || strcasecmp((string) realpath($database), $expected) !== 0) {
            throw new LogicException('Demonstration data requires database/kimy_paquetes_demo.sqlite.');
        }
    }
}
