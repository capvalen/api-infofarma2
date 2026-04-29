<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PrincipioActivo;

class PrincipioActivoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PrincipioActivo::create([
            'nombre' => 'Ibuprofeno',
            'descripcion' => 'Antiinflamatorio no esteroideo (AINE) usado para aliviar el dolor y reducir la inflamación.'
        ]);

        PrincipioActivo::create([
            'nombre' => 'Paracetamol',
            'descripcion' => 'Analgésico y antipirético comúnmente usado para reducir el dolor y la fiebre.'
        ]);

        PrincipioActivo::create([
            'nombre' => 'Amoxicilina',
            'descripcion' => 'Antibiótico de la familia de las penicilinas usado para tratar infecciones bacterianas.'
        ]);

        PrincipioActivo::create([
            'nombre' => 'Omeprazol',
            'descripcion' => 'Inhibidor de la bomba de protones usado para reducir la producción de ácido estomacal.'
        ]);

        PrincipioActivo::create([
            'nombre' => 'Loratadina',
            'descripcion' => 'Antihistamínico usado para aliviar los síntomas de la alergia como picazón o estornudos.'
        ]);
    }
}