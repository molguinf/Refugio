<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mascota;
use App\Models\Evento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@mundomascota.com',
            'password' => Hash::make('password'),
            'rol' => 'admin',
            'activo' => true,
        ]);

        User::create([
            'name' => 'Empleado Refugio',
            'email' => 'empleado@mundomascota.com',
            'password' => Hash::make('password'),
            'rol' => 'empleado',
            'activo' => true,
        ]);

        User::create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@mundomascota.com',
            'password' => Hash::make('password'),
            'rol' => 'cliente',
            'activo' => true,
        ]);

        $mascotas = [
            ['nombre' => 'Max', 'especie' => 'perro', 'raza' => 'Labrador', 'edad' => 'joven', 'tamano' => 'grande', 'sexo' => 'macho', 'estado' => 'disponible', 'vacunado' => true, 'esterilizado' => false, 'descripcion' => 'Muy juguetón y cariñoso, ideal para familias con niños.'],
            ['nombre' => 'Luna', 'especie' => 'gato', 'raza' => 'Mestiza', 'edad' => 'adulto', 'tamano' => 'pequeno', 'sexo' => 'hembra', 'estado' => 'disponible', 'vacunado' => true, 'esterilizado' => true, 'descripcion' => 'Tranquila e independiente, perfecta para apartamentos.'],
            ['nombre' => 'Rocky', 'especie' => 'perro', 'raza' => 'Pastor Alemán', 'edad' => 'adulto', 'tamano' => 'grande', 'sexo' => 'macho', 'estado' => 'disponible', 'vacunado' => true, 'esterilizado' => true, 'descripcion' => 'Leal y protector, necesita espacio para correr.'],
            ['nombre' => 'Mia', 'especie' => 'gato', 'raza' => 'Siamés', 'edad' => 'cachorro', 'tamano' => 'pequeno', 'sexo' => 'hembra', 'estado' => 'disponible', 'vacunado' => false, 'esterilizado' => false, 'descripcion' => 'Muy activa y curiosa, le encanta jugar.'],
            ['nombre' => 'Toby', 'especie' => 'perro', 'raza' => 'Beagle', 'edad' => 'cachorro', 'tamano' => 'mediano', 'sexo' => 'macho', 'estado' => 'disponible', 'vacunado' => true, 'esterilizado' => false, 'descripcion' => 'Enérgico y curioso, excelente olfato.'],
            ['nombre' => 'Coco', 'especie' => 'conejo', 'raza' => 'Holandés', 'edad' => 'joven', 'tamano' => 'pequeno', 'sexo' => 'macho', 'estado' => 'disponible', 'vacunado' => false, 'esterilizado' => false, 'descripcion' => 'Dócil y sociable, fácil de cuidar.'],
        ];

        foreach ($mascotas as $datos) {
            Mascota::create($datos);
        }

        Evento::create([
            'titulo' => 'Feria de Adopciones Mensual',
            'descripcion' => 'Ven a conocer a nuestros animales y encuentra a tu compañero perfecto. Habrá actividades para toda la familia.',
            'fecha' => now()->addDays(15)->format('Y-m-d'),
            'hora' => '10:00',
            'lugar' => 'Parque Central, Av. Principal',
            'cupos' => 100,
            'estado' => 'activo',
            'user_id' => 1,
        ]);

        Evento::create([
            'titulo' => 'Taller de Cuidado Animal',
            'descripcion' => 'Aprende sobre nutrición, salud y bienestar de tus mascotas con nuestros veterinarios.',
            'fecha' => now()->addDays(7)->format('Y-m-d'),
            'hora' => '15:00',
            'lugar' => 'Refugio Mundo Mascota',
            'cupos' => 30,
            'estado' => 'activo',
            'user_id' => 1,
        ]);
    }
}
