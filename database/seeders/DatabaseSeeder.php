<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. ROLES ────────────────────────────────────────────────────────
        DB::table('roles')->insert([
            ['id' => 1, 'nombre' => 'Admin'],
            ['id' => 2, 'nombre' => 'Cliente'],
        ]);

        // ─── 2. USUARIOS ─────────────────────────────────────────────────────
        DB::table('users')->insert([
            [
                'name' => 'Administrador',
                'email' => 'admin@estrings.com',
                'password' => Hash::make('123456'),
                'telefono' => '600123456',
                'rol_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Usuario Pruebas',
                'email' => 'user@estrings.com',
                'password' => Hash::make('123456'),
                'telefono' => '655987654',
                'rol_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ─── 3. PRODUCTOS ─────────────────────────────────────────────────────
        DB::table('productos')->insert([
            [
                'name' => 'Guitarra Stratocaster Player',
                'price' => 699.00,
                'type' => 'Guitarra',
                'desc' => 'Sonido clásico y cómodo para todos los estilos.',
                'descripcion' => 'La Stratocaster Player es un clásico atemporal con un tono versátil para todo tipo de música. Incluye pastillas simple bobina que ofrecen ese ataque brillante y crujiente característico.',
                'img' => '/img/stratocaster.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bajo Precision',
                'price' => 749.00,
                'type' => 'Bajo',
                'desc' => 'Graves sólidos y presencia en la mezcla.',
                'descripcion' => 'Bajo Precision diseñado para ofrecer un grosor envidiable. Mástil de arce, cuerpo de aliso y una pastilla de bobina dividida que hace temblar las paredes.',
                'img' => '/img/precision-bass.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bajo Mustang JMJ Road Worn',
                'price' => 1199.00,
                'type' => 'Bajo',
                'desc' => 'Escala corta, tono contundente y relic vintage.',
                'descripcion' => 'Diseñado con el famoso bajista Justin Meldal-Johnsen, este Mustang Bass de escala corta ofrece un sonido grueso, redondo y fácil de tocar con un acabado desgastado auténtico.',
                'img' => '/img/mustang-bass.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amplificador Champion 40',
                'price' => 229.00,
                'type' => 'Amplificador',
                'desc' => 'Combo versátil para practicar y tocar en directo.',
                'descripcion' => 'Con 40 vatios de potencia sonora pura, altavoz de 12 pulgadas y múltiples efectos integrados para conseguir desde limpios cristalinos hasta distorsiones pesadas.',
                'img' => '/img/amp-champion.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pedal Overdrive Classic',
                'price' => 59.00,
                'type' => 'Pedal',
                'desc' => 'Drive cálido para rítmicas y solos.',
                'descripcion' => 'Añade presencia, sustain y un crujido orgánico a tu tono. True bypass y chasis metálico muy resistente.',
                'img' => '/img/pedal-overdrive.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Guitarra Telecaster Standard',
                'price' => 699.00,
                'type' => 'Guitarra',
                'desc' => 'Brillo y ataque definidos.',
                'descripcion' => 'El twang clásico en tus manos. Diseño simple, robusto y muy efectivo para Country, Rock y Pop.',
                'img' => '/img/telecaster.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Guitarra Jazzmaster Classic',
                'price' => 899.00,
                'type' => 'Guitarra',
                'desc' => 'Tonos cálidos y versátiles.',
                'descripcion' => 'Circuito rítmico/lead característico con un trémolo flotante que te permite hacer texturas increíbles.',
                'img' => '/img/jazzmaster.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bajo Jazz',
                'price' => 799.00,
                'type' => 'Bajo',
                'desc' => 'Definición y claridad en agudos.',
                'descripcion' => 'Dos pastillas de bobina simple, mástil más delgado para mayor agilidad y puente vintage.',
                'img' => '/img/jazz-bass.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amplificador Blues 15',
                'price' => 199.00,
                'type' => 'Amplificador',
                'desc' => 'Ideal para casa y ensayo.',
                'descripcion' => 'Amplificador a válvulas de 15W perfecto para exprimir al máximo y sacar el tono saturado natural.',
                'img' => '/img/amp-blues.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amplificador Stage 100',
                'price' => 459.00,
                'type' => 'Amplificador',
                'desc' => 'Potencia para directo.',
                'descripcion' => '100 vatios y doble canal. Suficiente volumen para los más grandes escenarios y recintos.',
                'img' => '/img/amp-stage.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pedal Delay Analógico',
                'price' => 89.00,
                'type' => 'Pedal',
                'desc' => 'Repeticiones cálidas y musicales.',
                'descripcion' => 'Delay estilo bucket-brigade analógico con hasta 600ms de retraso y auto-oscilación.',
                'img' => '/img/pedal-delay.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pedal Reverb Spring',
                'price' => 79.00,
                'type' => 'Pedal',
                'desc' => 'Ambiente clásico.',
                'descripcion' => 'Reverberación de muelles auténtica y surf-rock. Simula los mejores tanques del 65.',
                'img' => '/img/pedal-reverb.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ─── 4. ARTISTAS ──────────────────────────────────────────────────────
        DB::table('artistas')->insert([
            [
                'name' => 'Kevin Shields',
                'img' => '/img/kevin-shields.png',
                'desc' => 'Músico visionario pionero del sonido shoegaze.',
                'bio' => 'Kevin Shields es una de las figuras más influyentes en la historia del sonido alternativo. Como líder de My Bloody Valentine, alcanzó su época dorada a finales de los 80 y principios de los 90, redefiniendo el uso de la guitarra eléctrica con texturas densas, etéreas y profundamente emocionales. Su obra maestra, Loveless (1991), es considerada uno de los discos más importantes del género shoegaze. En este álbum, Shields creó paisajes sonoros únicos mediante el uso innovador de efectos, afinaciones poco convencionales y su característica técnica de "glide guitar", logrando un sonido envolvente que sigue influyendo a músicos de todo el mundo.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Alexandra Elizabeth',
                'img' => '/img/alexandra.jpg',
                'desc' => 'Bajista dinámica y fuerza rítmica del panorama post-punk actual.',
                'bio' => 'Alexandra Elizabeth se ha consolidado como una de las bajistas más interesantes dentro de la nueva escena alternativa. Como miembro de Julie, forma parte de una generación que recoge la influencia del shoegaze y el grunge para llevarla a un sonido moderno, crudo y atmosférico. Su estilo combina simplicidad y fuerza, encajando perfectamente con las guitarras saturadas y las voces etéreas que caracterizan a Julie.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ─── 5. GEAR DE ARTISTAS (tabla pivote artista_producto) ─────────────
        // Kevin Shields (id=1): Jazzmaster(6), Stage 100(9), Delay Analógico(10)
        // Alexandra (id=2):     Precision(2),  Blues 15(8), Overdrive(4)
        DB::table('artista_producto')->insert([
            ['artista_id' => 1, 'producto_id' => 6],
            ['artista_id' => 1, 'producto_id' => 9],
            ['artista_id' => 1, 'producto_id' => 10],
            ['artista_id' => 2, 'producto_id' => 3],
            ['artista_id' => 2, 'producto_id' => 8],
            ['artista_id' => 2, 'producto_id' => 4],
        ]);
    }
}
