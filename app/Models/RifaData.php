<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;

class RifaData
{
    
    public static function getParticipantes(): array
    {
        if (!Storage::disk('local')->exists('participantes.json')) {
            Storage::disk('local')->put('participantes.json', json_encode([], JSON_PRETTY_PRINT));
        }
        return json_decode(Storage::disk('local')->get('participantes.json'), true) ?? [];
    }

    
    public static function saveParticipantes(array $participantes): void
    {
        Storage::disk('local')->put('participantes.json', json_encode(array_values($participantes), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    
    public static function getPremios(): array
    {
        if (!Storage::disk('local')->exists('premios.json')) {
            $iniciales = [
                ['id' => 1, 'nombre_premio' => 'Televisor', 'descripcion' => 'Smart TV 50 pulgadas', 'estado' => 'Disponible'],
                ['id' => 2, 'nombre_premio' => 'Cafetera', 'descripcion' => 'Cafetera electrónica con batería', 'estado' => 'Disponible'],
                ['id' => 3, 'nombre_premio' => 'Set de cubiertos', 'descripcion' => 'Set 10 tenedores, 10 cucharas, 10 cuchillos', 'estado' => 'Disponible'],
            ];
            Storage::disk('local')->put('premios.json', json_encode($iniciales, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        return json_decode(Storage::disk('local')->get('premios.json'), true) ?? [];
    }
}