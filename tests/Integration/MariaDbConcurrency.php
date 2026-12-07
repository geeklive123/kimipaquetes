<?php

use App\Actions\Packages\CreatePackageAction;
use App\Actions\Packages\DeliverPackageAction;
use App\Actions\Packages\GeneratePickupTokenAction;
use App\Actions\Packages\MarkPackageAsPaidAction;
use App\Actions\SellerCommissions\CreateSellerCommissionSettlementAction;
use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (! app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1' || filled(config('database.connections.mysql.url')) || DB::connection()->getDriverName() !== 'mysql' || DB::connection()->getDatabaseName() !== 'kimy_paquetes_test') {
    throw new RuntimeException('Destino de pruebas inesperado.');
}

if (($argv[1] ?? '') === 'worker') {
    [, , $operation, $userId, $sellerId, $categoryId, $packageId, $goAt] = $argv;
    $user = User::findOrFail($userId);
    while (microtime(true) < (float) $goAt) {
        usleep(10000);
    }
    try {
        $result = match ($operation) {
            'create' => app(CreatePackageAction::class)->execute($user, ['seller_id' => $sellerId, 'package_category_id' => $categoryId, 'storage_code' => 'T-'.bin2hex(random_bytes(5)), 'recipient_name' => 'Destinatario ficticio', 'recipient_phone' => '70000000', 'payment_status' => 'pending'])->tracking_code,
            'pay' => app(MarkPackageAsPaidAction::class)->execute($user, Package::findOrFail($packageId))->payment_status->value,
            'deliver' => app(DeliverPackageAction::class)->execute($user, Package::findOrFail($packageId)->pickupTokens()->latest('id')->firstOrFail()->token_encrypted)->status->value,
            'settle' => (string) app(CreateSellerCommissionSettlementAction::class)->execute($user, Seller::findOrFail($sellerId), ['date_from' => now()->subDay()->toDateString(), 'date_to' => now()->addDay()->toDateString()])->id,
        };
        echo json_encode(['ok' => true, 'result' => $result]);
    } catch (Throwable $e) {
        echo json_encode(['ok' => false, 'exception' => get_class($e), 'message' => $e->getMessage()]);
    }
    exit;
}

function insist(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}
function race(string $operation, int $count, User $user, Seller $seller, PackageCategory $category, ?Package $package = null): array
{
    $goAt = microtime(true) + 4;
    $processes = [];
    for ($i = 0; $i < $count; $i++) {
        $p = new Process([PHP_BINARY, __FILE__, 'worker', $operation, (string) $user->id, (string) $seller->id, (string) $category->id, (string) ($package?->id ?? 0), (string) $goAt]);
        $p->setTimeout(120);
        $p->start();
        $processes[] = $p;
    }
    $results = [];
    foreach ($processes as $p) {
        $p->wait();
        insist($p->isSuccessful(), 'Fallo de proceso: '.$p->getErrorOutput());
        $value = json_decode($p->getOutput(), true);
        insist(is_array($value), 'Respuesta de proceso inválida: '.$p->getOutput());
        $results[] = $value;
    }

    return $results;
}

$company = Company::factory()->create();
$owner = User::factory()->for($company)->withRole(UserRole::Owner)->create();
Branch::factory()->for($company)->create(['name' => config('kimy.main_branch.name'), 'active' => true]);
$seller = Seller::factory()->for($company)->create(['active' => true]);
$category = PackageCategory::factory()->for($company)->create(['active' => true, 'price' => '10.00', 'commission_rate' => '1.00']);
$other = User::factory()->withRole(UserRole::Owner)->create();
$created = race('create', 4, $owner, $seller, $category);
insist(count(array_filter($created, fn ($r) => $r['ok'])) === 4, 'Recepción simultánea: '.json_encode($created));
insist(count(array_unique(array_column($created, 'result'))) === 4, 'Consecutivos duplicados');
echo "Recepción y consecutivos: 4 procesos, 4 códigos únicos.\n";
$package = Package::query()->where('company_id', $company->id)->firstOrFail();
$token = app(GeneratePickupTokenAction::class)->execute($owner, $package)['rawToken'];
$payments = race('pay', 2, $owner, $seller, $category, $package);
insist(count(array_filter($payments, fn ($r) => $r['ok'])) === 2, 'Pago: '.json_encode($payments));
insist($package->events()->where('event', 'package_payment_marked_paid')->count() === 1, 'Eventos de pago duplicados');
echo "Pago: 2 procesos, un evento.\n";
try {
    app(DeliverPackageAction::class)->execute($other, $token);
    throw new RuntimeException('Otra empresa pudo entregar');
} catch (ModelNotFoundException $e) {
    echo "Entrega entre empresas rechazada.\n";
}
$deliveries = race('deliver', 2, $owner, $seller, $category, $package);
insist(count(array_filter($deliveries, fn ($r) => $r['ok'])) === 1, 'Entrega simultánea: '.json_encode($deliveries));
insist($package->events()->where('event', 'package_delivered')->count() === 1, 'Eventos de entrega duplicados');
try {
    app(DeliverPackageAction::class)->execute($owner, $token);
    throw new RuntimeException('Token usado aceptado');
} catch (ValidationException $e) {
    echo "Entrega: 1 de 2 procesos; token usado rechazado.\n";
}
$settlements = race('settle', 2, $owner, $seller, $category, $package);
insist(count(array_filter($settlements, fn ($r) => $r['ok'])) === 1, 'Liquidación simultánea: '.json_encode($settlements));
insist(DB::table('seller_commission_items')->where('package_id', $package->id)->count() === 1, 'Comisión duplicada');
echo "Liquidación: 1 de 2 procesos; un ítem.\n";
