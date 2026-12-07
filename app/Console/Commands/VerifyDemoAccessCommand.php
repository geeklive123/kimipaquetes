<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Throwable;

#[Signature('demo:verify-access {--http-port= : Puerto local 8000 o 8001 para verificar HTTP}')]
#[Description('Comprueba las credenciales de demostración con entrada oculta')]
class VerifyDemoAccessCommand extends Command
{
    public function handle(): int
    {
        $port = $this->option('http-port');

        if ($port !== null && ! in_array((string) $port, ['8000', '8001'], true)) {
            $this->error('Solo se admiten los puertos locales 8000 y 8001.');

            return self::FAILURE;
        }

        if (! $this->isIsolatedDemoDatabase()) {
            $this->error('Se requiere la base SQLite de demostración y el entorno local.');

            return self::FAILURE;
        }

        $users = User::query()->whereIn('email', ['admin.demo@example.test', 'operador.demo@example.test'])->get()->keyBy('email');
        $admin = $users->get('admin.demo@example.test');
        $operator = $users->get('operador.demo@example.test');

        if ($admin === null || $operator === null || ! $admin->active || ! $operator->active
            || $admin->role !== UserRole::Admin || $operator->role !== UserRole::Operator
            || $admin->company_id === null || $admin->company_id !== $operator->company_id) {
            $this->error('Las cuentas de demostración no están en el estado esperado.');

            return self::FAILURE;
        }

        $password = $this->secret('Introduce la contraseña actual de demostración');
        $adminMatches = is_string($password) && Hash::check($password, $admin->password);
        $operatorMatches = is_string($password) && Hash::check($password, $operator->password);
        $this->line('Administrador: '.($adminMatches ? 'coincide' : 'no coincide'));
        $this->line('Operador: '.($operatorMatches ? 'coincide' : 'no coincide'));

        if ($adminMatches && $operatorMatches) {
            return $port === null ? self::SUCCESS : $this->verifyHttpAccess($password, (string) $port, $admin, $operator);
        }

        if (! $this->confirm('¿Restablecer ambas contraseñas de demostración?', false)) {
            return self::FAILURE;
        }

        $newPassword = $this->secret('Introduce una nueva contraseña para las dos cuentas');
        $confirmation = $this->secret('Confirma la nueva contraseña');

        if (! is_string($newPassword) || mb_strlen($newPassword, 'UTF-8') < 6 || strlen($newPassword) > 72
            || ! is_string($confirmation) || ! hash_equals($newPassword, $confirmation)) {
            $this->error('Las contraseñas deben coincidir y tener al menos 6 caracteres y como máximo 72 bytes.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($admin, $operator, $newPassword): void {
            foreach ([$admin, $operator] as $user) {
                $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
                $lockedUser->password = $newPassword;
                $lockedUser->save();
            }
        });

        $this->info('Contraseñas de demostración restablecidas.');

        return $port === null ? self::SUCCESS : $this->verifyHttpAccess($newPassword, (string) $port, $admin, $operator);
    }

    private function isIsolatedDemoDatabase(): bool
    {
        if (config('database.default') !== 'sqlite' || ! app()->environment(['local', 'testing'])) {
            return false;
        }

        $database = DB::connection()->getDatabaseName();

        if (app()->environment('testing') && $database === ':memory:') {
            return true;
        }

        $expected = realpath(database_path('kimy_paquetes_demo.sqlite'));
        $directory = realpath(database_path());

        return app()->environment('local') && $expected !== false && $directory !== false
            && strcasecmp($expected, $directory.DIRECTORY_SEPARATOR.'kimy_paquetes_demo.sqlite') === 0
            && strcasecmp((string) realpath($database), $expected) === 0;
    }

    private function verifyHttpAccess(string $password, string $port, User $admin, User $operator): int
    {
        try {
            foreach ([$admin, $operator] as $user) {
                $cookies = new CookieJar;
                $client = Http::asForm()->withOptions(['cookies' => $cookies, 'allow_redirects' => false, 'proxy' => ''])->timeout(20);
                $baseUrl = 'http://127.0.0.1:'.$port;
                $login = $client->get($baseUrl.'/login');
                $html = new \DOMDocument;

                if (! $login->successful() || ! $html->loadHTML($login->body(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
                    throw new \RuntimeException;
                }

                $token = (new \DOMXPath($html))->query('//input[@name="_token"]/@value')->item(0)?->nodeValue;

                if (! is_string($token) || $token === '' || ! $this->sessionBelongsToDemo($cookies)) {
                    throw new \RuntimeException;
                }

                $response = $client->post($baseUrl.'/login', [
                    '_token' => $token, 'email' => $user->email, 'password' => $password,
                ]);

                if ($response->status() !== 302 || ! $this->sessionBelongsToDemo($cookies, $user->id)
                    || $client->get($baseUrl.'/dashboard')->status() !== 200) {
                    throw new \RuntimeException;
                }

                $expectedReportsStatus = $user->role === UserRole::Admin ? 200 : 403;

                if ($client->get($baseUrl.'/reports')->status() !== $expectedReportsStatus) {
                    throw new \RuntimeException;
                }

                $this->info($user->role->label().': acceso HTTP y permisos verificados.');
            }
        } catch (Throwable) {
            $this->error('No se pudo verificar el acceso HTTP y la sesión en la base de demostración.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function sessionBelongsToDemo(CookieJar $cookies, ?int $userId = null): bool
    {
        $name = (string) config('session.cookie');
        $cookie = $cookies->getCookieByName($name);

        if ($cookie === null) {
            return false;
        }

        $encrypter = app('encrypter');
        $value = $encrypter->decrypt(rawurldecode($cookie->getValue()), false);
        $sessionId = CookieValuePrefix::validate($name, $value, $encrypter->getAllKeys());

        if ($sessionId === null) {
            return false;
        }

        $query = DB::table('sessions')->where('id', $sessionId);

        return $userId === null ? $query->exists() : $query->where('user_id', $userId)->exists();
    }
}
