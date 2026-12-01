<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Puebla la base de datos con el administrador y los datos de demostración.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => 'Administrador IESTP',
                'password' => Hash::make(config('admin.password')),
                'is_admin' => true,
            ]
        );

        // Garantiza el rol aunque el correo ya existiera previamente.
        $admin->forceFill(['is_admin' => true])->save();

        $this->call(AttendanceSeeder::class);
    }
}
