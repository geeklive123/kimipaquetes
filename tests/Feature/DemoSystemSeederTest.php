<?php

namespace Tests\Feature;

use App\Actions\Packages\CalculatePackageStorageAmountAction;
use App\Enums\PackagePaymentStatus;
use App\Enums\PackageStatus;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Seller;
use App\Models\User;
use Database\Seeders\DemoSystemSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use LogicException;
use Tests\TestCase;

class DemoSystemSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_seeder_creates_fictional_operational_examples_in_memory(): void
    {
        $password = 'abc123';
        config()->set('kimy.demo_password', $password);

        $this->seed(DemoSystemSeeder::class);

        $this->assertDatabaseCount('companies', 1);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('package_categories', 2);
        $this->assertDatabaseCount('packages', 5);
        $this->assertDatabaseCount('seller_commission_settlements', 1);
        $this->assertDatabaseHas('packages', ['status' => PackageStatus::Received->value]);
        $this->assertDatabaseHas('packages', ['status' => PackageStatus::ReadyForPickup->value, 'payment_status' => PackagePaymentStatus::Paid->value]);
        $this->assertDatabaseHas('packages', ['status' => PackageStatus::Delivered->value]);
        $this->assertDatabaseHas('packages', ['status' => PackageStatus::Cancelled->value]);
        $this->assertDatabaseHas('package_events', ['event' => 'package_delivered']);
        $this->assertDatabaseHas('package_events', ['event' => 'package_cancelled']);
        $admin = User::query()->where('email', 'admin.demo@example.test')->sole();
        $this->assertTrue(Hash::check($password, $admin->password));
        $ready = Package::query()->where('storage_code', 'DEMO-02')->sole();
        $this->assertGreaterThan(0, app(CalculatePackageStorageAmountAction::class)->execute($ready)['extraWeeks']);
        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
    }

    public function test_demo_login_and_package_delivery_work_through_http(): void
    {
        $password = Str::random(32);
        config()->set('kimy.demo_password', $password);
        $this->seed(DemoSystemSeeder::class);

        $this->get(route('login'))->assertOk();
        $this->post(route('login'), ['email' => 'operador.demo@example.test', 'password' => $password])
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->get(route('dashboard'))->assertOk();
        $this->post(route('packages.store'), [
            'seller_id' => Seller::query()->firstOrFail()->id,
            'package_category_id' => PackageCategory::query()->firstOrFail()->id,
            'storage_code' => 'DEMO-06', 'recipient_name' => 'Destinatario DEMO',
            'recipient_phone' => '70000003', 'payment_status' => 'pending',
        ])->assertRedirect();

        $package = Package::query()->where('storage_code', 'DEMO-06')->sole();
        $token = $package->pickupTokens()->sole();
        $this->get(route('packages.pickup-qr.download', $package))->assertOk()->assertHeader('content-type', 'image/png');
        $this->post(route('packages.payment.store', $package))->assertRedirect(route('packages.show', $package));
        $this->post(route('pickup.deliver'), ['token' => $token->token_encrypted])->assertRedirect(route('packages.show', $package));
        $this->assertSame(PackageStatus::Delivered, $package->fresh()->status);
        $this->assertNotNull($token->fresh()->used_at);
    }

    public function test_demo_seeder_refuses_existing_data(): void
    {
        config()->set('kimy.demo_password', Str::random(32));
        $this->seed(DemoSystemSeeder::class);

        try {
            $this->seed(DemoSystemSeeder::class);
            $this->fail('Existing data must not be overwritten.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('must be empty', $exception->getMessage());
        }

        $this->assertDatabaseCount('packages', 5);
    }

    public function test_demo_seeder_rejects_missing_password_without_writes(): void
    {
        config()->set('kimy.demo_password', null);

        try {
            $this->seed(DemoSystemSeeder::class);
            $this->fail('An explicit password is required.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('KIMY_DEMO_PASSWORD', $exception->getMessage());
        }

        $this->assertDatabaseCount('companies', 0);
    }

    public function test_demo_seeder_rejects_passwords_outside_the_allowed_limits(): void
    {
        foreach (['abc12', 'ééééé', str_repeat('a', 73)] as $password) {
            config()->set('kimy.demo_password', $password);

            try {
                $this->seed(DemoSystemSeeder::class);
                $this->fail('The demo password must meet the length limits.');
            } catch (LogicException $exception) {
                $this->assertStringContainsString('KIMY_DEMO_PASSWORD', $exception->getMessage());
            }

            $this->assertDatabaseCount('companies', 0);
        }
    }

    public function test_demo_seeder_rejects_non_sqlite_connections_without_writes(): void
    {
        config()->set('database.default', 'mysql');

        try {
            app(DemoSystemSeeder::class)->run();
            $this->fail('The demo must reject non-SQLite connections.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('isolated', $exception->getMessage());
        } finally {
            config()->set('database.default', 'sqlite');
        }

        $this->assertDatabaseCount('companies', 0);
    }

    public function test_demo_seeder_rejects_production_without_writes(): void
    {
        $originalEnvironment = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            app(DemoSystemSeeder::class)->run();
            $this->fail('The demo must reject production.');
        } catch (LogicException $exception) {
            $this->assertStringContainsString('isolated', $exception->getMessage());
        } finally {
            $this->app['env'] = $originalEnvironment;
        }

        $this->assertDatabaseCount('companies', 0);
    }
}
