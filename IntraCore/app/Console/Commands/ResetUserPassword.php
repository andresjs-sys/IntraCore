<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetUserPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:reset-password {username}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restablece de forma segura la contraseña de un usuario';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $username = (string) $this->argument('username');
        $user = User::whereRaw('LOWER(username) = LOWER(?)', [$username])->first();

        if (! $user) {
            $this->error('Usuario no encontrado.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Nueva contraseña');
        $confirmation = (string) $this->secret('Confirme la nueva contraseña');

        if ($password === '' || $password !== $confirmation) {
            $this->error('La contraseña está vacía o no coincide.');
            return self::FAILURE;
        }

        if (strlen($password) < 12) {
            $this->error('La contraseña debe tener al menos 12 caracteres.');
            return self::FAILURE;
        }

        $user->forceFill([
            'password' => Hash::make($password),
            'failed_attempts' => 0,
            'locked_until' => null,
        ])->save();

        $this->components->info('Contraseña restablecida y bloqueo eliminado.');
        return self::SUCCESS;
    }
}
