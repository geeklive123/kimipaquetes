<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Package;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpanishLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_credentials_are_reported_in_spanish(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors(['email' => 'Estas credenciales no coinciden con nuestros registros.']);
        $this->assertGuest();
    }

    public function test_login_validation_messages_are_in_spanish(): void
    {
        $this->post('/login', [])->assertSessionHasErrors([
            'email' => 'El campo correo electrónico es obligatorio.',
            'password' => 'El campo contraseña es obligatorio.',
        ]);

        $this->post('/login', ['email' => 'invalido', 'password' => 'x'])
            ->assertSessionHasErrors(['email' => 'El campo correo electrónico debe ser una dirección de correo electrónico válida.']);
    }

    public function test_login_rate_limit_is_reported_in_spanish(): void
    {
        $user = User::factory()->create();
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta']);
        }

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta']);
        $response->assertSessionHasErrors('email');
        $this->assertStringStartsWith('Demasiados intentos de inicio de sesión.', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_package_pagination_is_rendered_in_spanish(): void
    {
        $company = Company::factory()->create();
        $branch = Branch::factory()->for($company)->create();
        $user = User::factory()->for($company)->create();
        Package::factory()->count(16)->forBranch($branch)->create();

        $this->actingAs($user)->get(route('packages.index'))
            ->assertOk()
            ->assertSee('Mostrando')
            ->assertSee('resultados')
            ->assertSee('Siguiente');
    }

    public function test_password_reset_notification_is_in_spanish(): void
    {
        $user = User::factory()->make();
        $message = (new ResetPassword('test-token'))->toMail($user);

        $this->assertSame('Restablece tu contraseña', $message->subject);
        $this->assertSame('Restablecer contraseña', $message->actionText);
        $this->assertStringContainsString('caducará en 60 minutos', $message->outroLines[0]);
    }
}
