<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class VerifyDemoAccessCommandTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_matching_password_is_verified_without_changing_either_account(): void
    {
        $password = Str::random(32);
        [$admin, $operator] = $this->demoUsers($password);
        $adminHash = $admin->password;
        $operatorHash = $operator->password;

        $this->artisan('demo:verify-access')
            ->expectsQuestion('Introduce la contraseña actual de demostración', $password)
            ->expectsOutput('Administrador: coincide')
            ->expectsOutput('Operador: coincide')
            ->assertExitCode(0);

        $this->assertSame($adminHash, $admin->fresh()->password);
        $this->assertSame($operatorHash, $operator->fresh()->password);
    }

    public function test_mismatched_password_can_be_rejected_without_writes(): void
    {
        [$admin, $operator] = $this->demoUsers(Str::random(32));
        $adminHash = $admin->password;
        $operatorHash = $operator->password;

        $this->artisan('demo:verify-access')
            ->expectsQuestion('Introduce la contraseña actual de demostración', Str::random(32))
            ->expectsOutput('Administrador: no coincide')
            ->expectsOutput('Operador: no coincide')
            ->expectsConfirmation('¿Restablecer ambas contraseñas de demostración?', 'no')
            ->assertExitCode(1);

        $this->assertSame($adminHash, $admin->fresh()->password);
        $this->assertSame($operatorHash, $operator->fresh()->password);
    }

    public function test_confirmed_reset_updates_both_demo_accounts(): void
    {
        [$admin, $operator] = $this->demoUsers(Str::random(32));
        $newPassword = 'abc123';

        $this->artisan('demo:verify-access')
            ->expectsQuestion('Introduce la contraseña actual de demostración', Str::random(32))
            ->expectsOutput('Administrador: no coincide')
            ->expectsOutput('Operador: no coincide')
            ->expectsConfirmation('¿Restablecer ambas contraseñas de demostración?', 'yes')
            ->expectsQuestion('Introduce una nueva contraseña para las dos cuentas', $newPassword)
            ->expectsQuestion('Confirma la nueva contraseña', $newPassword)
            ->expectsOutput('Contraseñas de demostración restablecidas.')
            ->assertExitCode(0);

        $this->assertTrue(Hash::check($newPassword, $admin->fresh()->password));
        $this->assertTrue(Hash::check($newPassword, $operator->fresh()->password));
    }

    public function test_invalid_reset_passwords_leave_both_accounts_unchanged(): void
    {
        [$admin, $operator] = $this->demoUsers(Str::random(32));
        $adminHash = $admin->password;
        $operatorHash = $operator->password;

        foreach ([['abc12', 'abc12'], [str_repeat('a', 73), str_repeat('a', 73)], ['abc123', 'abc124'], ['ééééé', 'ééééé']] as [$password, $confirmation]) {
            $this->artisan('demo:verify-access')
                ->expectsQuestion('Introduce la contraseña actual de demostración', 'incorrecta')
                ->expectsConfirmation('¿Restablecer ambas contraseñas de demostración?', 'yes')
                ->expectsQuestion('Introduce una nueva contraseña para las dos cuentas', $password)
                ->expectsQuestion('Confirma la nueva contraseña', $confirmation)
                ->expectsOutput('Las contraseñas deben coincidir y tener al menos 6 caracteres y como máximo 72 bytes.')
                ->assertExitCode(1);

            $this->assertSame($adminHash, $admin->fresh()->password);
            $this->assertSame($operatorHash, $operator->fresh()->password);
        }
    }

    public function test_reset_accepts_six_multibyte_characters_and_the_72_byte_limit(): void
    {
        [$admin, $operator] = $this->demoUsers(Str::random(32));

        foreach (['éééééé', str_repeat('a', 72)] as $password) {
            $this->artisan('demo:verify-access')
                ->expectsQuestion('Introduce la contraseña actual de demostración', 'incorrecta')
                ->expectsConfirmation('¿Restablecer ambas contraseñas de demostración?', 'yes')
                ->expectsQuestion('Introduce una nueva contraseña para las dos cuentas', $password)
                ->expectsQuestion('Confirma la nueva contraseña', $password)
                ->assertExitCode(0);

            $this->assertTrue(Hash::check($password, $admin->fresh()->password));
            $this->assertTrue(Hash::check($password, $operator->fresh()->password));
        }
    }

    public function test_command_rejects_production_before_requesting_credentials(): void
    {
        $this->app['env'] = 'production';

        try {
            $this->artisan('demo:verify-access')->assertExitCode(1);
        } finally {
            $this->app['env'] = 'testing';
        }
    }

    public function test_command_rejects_non_sqlite_database_before_requesting_credentials(): void
    {
        config()->set('database.default', 'mysql');

        try {
            $this->artisan('demo:verify-access')->assertExitCode(1);
        } finally {
            config()->set('database.default', 'sqlite');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_http_verification_refuses_to_send_password_without_demo_session(): void
    {
        $password = Str::random(32);
        $this->demoUsers($password);
        Http::preventStrayRequests();
        Http::fake(['127.0.0.1:8000/login' => Http::response('<form><input name="_token" value="test"></form>', 200)]);

        $this->artisan('demo:verify-access', ['--http-port' => '8000'])
            ->expectsQuestion('Introduce la contraseña actual de demostración', $password)
            ->expectsOutput('Administrador: coincide')
            ->expectsOutput('Operador: coincide')
            ->assertExitCode(1);

        Http::assertSentCount(1);
        Http::assertSent(fn ($request): bool => $request->method() === 'GET');
    }

    /** @return array{User, User} */
    private function demoUsers(string $password): array
    {
        $company = Company::factory()->create();

        return [
            User::factory()->for($company)->withRole(UserRole::Admin)->create(['email' => 'admin.demo@example.test', 'password' => $password, 'active' => true]),
            User::factory()->for($company)->withRole(UserRole::Operator)->create(['email' => 'operador.demo@example.test', 'password' => $password, 'active' => true]),
        ];
    }
}
