<?php

namespace App\Console\Commands;

use App\Domain\User\Enums\UserRole;
use App\Models\Area;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BootstrapAdmin extends Command
{
    protected $signature = 'epsel:bootstrap-admin';

    protected $description = 'Crea el primer administrador con credenciales proporcionadas por el entorno';

    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->info('Ya existen usuarios. No se creó otra cuenta.');

            return self::SUCCESS;
        }

        $dni = (string) (getenv('INITIAL_ADMIN_DNI') ?: '');
        $password = (string) (getenv('INITIAL_ADMIN_PASSWORD') ?: '');
        $email = (string) (getenv('INITIAL_ADMIN_EMAIL') ?: '');

        if ($dni === '' && $password === '' && $email === '') {
            $this->info('Sin credenciales iniciales. Se omite la creación del administrador.');

            return self::SUCCESS;
        }

        if (! preg_match('/^\d{8}$/', $dni) || strlen($password) < 12 || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('INITIAL_ADMIN_DNI debe tener 8 dígitos, INITIAL_ADMIN_PASSWORD al menos 12 caracteres e INITIAL_ADMIN_EMAIL debe ser válido.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($dni, $password, $email): void {
            $area = Area::query()->firstOrCreate(['nombre' => 'Administración']);
            User::query()->create([
                'nombres' => (string) (getenv('INITIAL_ADMIN_NOMBRES') ?: 'Administrador'),
                'apellidos' => (string) (getenv('INITIAL_ADMIN_APELLIDOS') ?: 'EPSEL'),
                'dni' => $dni,
                'email' => $email,
                'password' => $password,
                'rol' => UserRole::ADMIN,
                'area_id' => $area->id,
                'activo' => true,
            ]);
        });

        $this->info('Administrador inicial creado. Retira INITIAL_ADMIN_PASSWORD de Railway.');

        return self::SUCCESS;
    }
}
