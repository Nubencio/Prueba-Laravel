<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RifaData;

class ApiController extends Controller
{
    
    public function login(Request $request)
    {
        $credentials = [
            'name' => $request->input('usuario'),
            'password' => $request->input('clave'),
        ];

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['error' => 'Credenciales incorrectas'], 401);
        }

        return response()->json([
            'mensaje' => 'Autenticación exitosa con JWT',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ]);
    }

    
    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json(['mensaje' => 'Sesión API cerrada y token invalidado']);
    }

    
    public function listarParticipantes()
    {
        return response()->json(RifaData::getParticipantes());
    }

    
    public function listarPremios()
    {
        return response()->json(RifaData::getPremios());
    }

    
    public function registrarParticipante(Request $request)
    {
        $participantes = RifaData::getParticipantes();
        $nuevoId = count($participantes) > 0 ? max(array_column($participantes, 'id')) + 1 : 1;

        $nuevo = [
            'id' => $nuevoId,
            'nombre' => $request->input('nombre'),
            'apellido' => $request->input('apellido'),
            'correo' => $request->input('correo'),
            'numero_rifa' => (int) $request->input('numero_rifa'),
        ];

        $participantes[] = $nuevo;
        RifaData::saveParticipantes($participantes);

        return response()->json(['mensaje' => 'Participante registrado con éxito', 'data' => $nuevo], 201);
    }

    
    public function actualizarParticipante(Request $request, $id)
    {
        $participantes = RifaData::getParticipantes();
        $encontrado = false;

        foreach ($participantes as &$p) {
            if ($p['id'] == $id) {
                $p['nombre'] = $request->input('nombre', $p['nombre']);
                $p['apellido'] = $request->input('apellido', $p['apellido']);
                $p['correo'] = $request->input('correo', $p['correo']);
                $p['numero_rifa'] = (int) $request->input('numero_rifa', $p['numero_rifa']);
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return response()->json(['error' => 'Participante no encontrado'], 404);
        }

        RifaData::saveParticipantes($participantes);
        return response()->json(['mensaje' => 'Participante actualizado correctamente']);
    }

    
    public function eliminarParticipante($id)
    {
        $participantes = RifaData::getParticipantes();
        $filtrados = array_filter($participantes, fn($p) => $p['id'] != $id);

        if (count($participantes) === count($filtrados)) {
            return response()->json(['error' => 'Participante no encontrado'], 404);
        }

        RifaData::saveParticipantes($filtrados);
        return response()->json(['mensaje' => 'Participante eliminado correctamente']);
    }
}