<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UbicacionesSeeder extends Seeder
{
    public function run(): void
    {
        $estadoId = DB::table('estados')->insertGetId([
            'nombre' => 'Querétaro',
        ]);

        $municipioId = DB::table('municipios')->insertGetId([
            'nombre' => 'Pinal de Amoles',
            'idEstado' => $estadoId
        ]);

        $coloniaId = DB::table('colonias')->insertGetId([
            'nombre' => 'Centro',
            'idMunicipio' => $municipioId,
            'codigoPostal' => '76300'
        ]);

        $calleId = DB::table('calles')->insertGetId([
            'nombre' => 'Calle Hidalgo',
            'idColonia' => $coloniaId
        ]);

        DB::table('direcciones')->insert([
            [
                'id' => 1,
                'nombre' => 'Casa 1',
                'idCalle' => $calleId,
                'numInterior' => null,
                'numExterior' => '15'
            ],
            [
                'id' => 2,
                'nombre' => 'Casa 2',
                'idCalle' => $calleId,
                'numInterior' => null,
                'numExterior' => '20'
            ]
        ]);
    }
}
