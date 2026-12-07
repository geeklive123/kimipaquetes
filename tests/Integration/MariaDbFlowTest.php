<?php

use App\Enums\PackageStatus;
use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MariaDbFlowTest extends TestCase
{
    public function test_fictional_operational_flow_and_roles_on_mariadb(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('127.0.0.1', config('database.connections.mysql.host'));
        $this->assertTrue(blank(config('database.connections.mysql.url')));
        $this->assertSame('mysql', DB::connection()->getDriverName());
        $this->assertSame('kimy_paquetes_test', DB::connection()->getDatabaseName());
        $company = Company::factory()->create();
        Branch::factory()->for($company)->create(['name' => config('kimy.main_branch.name'), 'active' => true]);
        $admin = User::factory()->for($company)->withRole(UserRole::Admin)->create();
        $operator = User::factory()->for($company)->withRole(UserRole::Operator)->create();

        $this->actingAs($operator)->post(route('sellers.store'), ['name' => 'Vendedor ficticio', 'business_name' => 'Comercio ficticio', 'phone' => '70000001', 'active' => 1])->assertRedirect();
        $seller = Seller::query()->where('company_id', $company->id)->sole();
        $payload = ['name' => 'Categoría ficticia', 'code_prefix' => 'P', 'code_start' => 1, 'code_end' => 10, 'price' => '3.00', 'commission_rate' => '0.70', 'weekly_storage_increment' => '1.00', 'storage_increment_interval_weeks' => 1, 'color' => '#43216D', 'active' => 1];
        $this->actingAs($operator)->post(route('package-categories.store'), $payload)->assertForbidden();
        $this->actingAs($admin)->post(route('package-categories.store'), $payload)->assertRedirect();
        $category = PackageCategory::query()->where('company_id', $company->id)->sole();
        $this->actingAs($operator)->post(route('packages.store'), ['seller_id' => $seller->id, 'package_category_id' => $category->id, 'storage_code' => 'P1', 'recipient_name' => 'Destinatario ficticio', 'recipient_phone' => '70000002', 'payment_status' => 'pending'])->assertRedirect();
        $package = Package::query()->where('company_id', $company->id)->sole();
        $this->assertStringStartsWith('KIM-', $package->tracking_code);
        $token = $package->pickupTokens()->sole();
        $this->actingAs($operator)->get(route('packages.pickup-qr.download', $package))->assertOk()->assertHeader('content-type', 'image/png');
        $this->get(route('pickup.show', $token->token_encrypted))->assertOk();
        $this->assertNotSame(PackageStatus::Delivered, $package->fresh()->status);
        $this->post(route('packages.payment.store', $package))->assertRedirect();
        $this->post(route('pickup.deliver'), ['token' => $token->token_encrypted])->assertRedirect();
        $this->assertSame(PackageStatus::Delivered, $package->fresh()->status);
        $this->assertNotNull($token->fresh()->used_at);
        $this->assertSame(1, $package->events()->where('event', 'package_delivered')->count());
        $this->get(route('pickup.show', $token->token_encrypted))->assertStatus(422);
        $this->get(route('reports.packages.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('reports.packages.index'))->assertOk()->assertSee($package->tracking_code);
        $this->get(route('sellers.commissions.index', $seller))->assertOk();
        $this->post(route('sellers.commission-settlements.store', $seller), ['date_from' => now()->subDay()->toDateString(), 'date_to' => now()->addDay()->toDateString()])->assertRedirect();
        $this->assertDatabaseHas('seller_commission_items', ['package_id' => $package->id, 'commission_amount' => '0.70']);
        $this->actingAs($operator)->post(route('packages.store'), ['seller_id' => $seller->id, 'package_category_id' => $category->id, 'storage_code' => 'P2', 'recipient_name' => 'Segundo destinatario ficticio', 'recipient_phone' => '70000003', 'payment_status' => 'pending'])->assertRedirect();
        $manual = Package::query()->where('company_id', $company->id)->where('storage_code', 'P2')->sole();
        $this->post(route('packages.payment.store', $manual))->assertRedirect();
        $this->post(route('packages.deliver', $manual))->assertRedirect();
        $this->assertSame(PackageStatus::Delivered, $manual->fresh()->status);
    }
}
