<?php

namespace Tests\Feature;

use App\Models\SolicitudEmpleado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MobileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_login_and_submit_a_request_with_attachment(): void
    {
        Storage::fake('public');
        $user = $this->createUser();

        $login = $this->postJson('/api/mobile/auth/login', [
            'usuario' => strtoupper($user->username),
            'password' => 'clave-segura',
            'portal' => 'colaborador',
        ]);

        $login->assertOk()
            ->assertJsonPath('user.id', (string) $user->id)
            ->assertJsonStructure(['token']);

        $response = $this->withToken($login->json('token'))->post(
            '/api/mobile/solicitudes',
            [
                'tipo_solicitud' => 'incapacidad',
                'fecha_inicio' => '2026-12-23',
                'fecha_fin' => '2026-12-25',
                'motivo' => 'Reposo médico',
                'origen' => 'enfermedad',
                'soportes' => [UploadedFile::fake()->image('incapacidad.jpg')],
            ],
        );

        $response->assertCreated()
            ->assertJsonPath('estado', 'solicitud_creada');

        $solicitud = SolicitudEmpleado::firstOrFail();
        $this->assertSame($user->id, $solicitud->empleado_id);
        $this->assertSame('incapacidad', $solicitud->tipo_solicitud);
        $this->assertNotNull($solicitud->soporte);
        Storage::disk('public')->assertExists($solicitud->soporte);
    }

    public function test_request_api_rejects_missing_or_invalid_token(): void
    {
        $this->postJson('/api/mobile/solicitudes')->assertUnauthorized();
        $this->withToken('token-inexistente')
            ->postJson('/api/mobile/solicitudes')
            ->assertUnauthorized();
    }

    public function test_employee_only_lists_own_requests(): void
    {
        $employee = $this->createUser('empleado-1');
        $other = $this->createUser('empleado-2');
        $this->createSolicitud($employee, 'Vacaciones');
        $this->createSolicitud($other, 'Permiso');

        $login = $this->postJson('/api/mobile/auth/login', [
            'usuario' => $employee->username,
            'password' => 'clave-segura',
        ])->assertOk();

        $this->withToken($login->json('token'))
            ->getJson('/api/mobile/solicitudes')
            ->assertOk()
            ->assertJsonCount(1, 'solicitudes')
            ->assertJsonPath('solicitudes.0.motivo', 'Vacaciones');
    }

    private function createUser(string $username = 'empleado'): User
    {
        return User::create([
            'username' => $username,
            'password' => Hash::make('clave-segura'),
            'estado' => true,
            'rol' => 'empleado',
            'nombre_etiqueta' => 'Empleado de prueba',
            'area' => 'Producción',
        ]);
    }

    private function createSolicitud(User $employee, string $motivo): SolicitudEmpleado
    {
        return SolicitudEmpleado::create([
            'empleado_id' => $employee->id,
            'tipo_solicitud' => 'vacaciones',
            'fecha_inicio' => '2026-12-23',
            'fecha_fin' => '2026-12-25',
            'motivo' => $motivo,
            'estado' => 'solicitud_creada',
            'solicitud_creada_at' => now(),
        ]);
    }
}
