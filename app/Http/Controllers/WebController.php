<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\RifaData;

class WebController extends Controller
{
    
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('panel');
        }

        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        session(['captcha_resultado' => $num1 + $num2]);

        return view('login', compact('num1', 'num2'));
    }

    
    public function login(Request $request)
    {
        if ((int) $request->input('captcha') !== (int) session('captcha_resultado')) {
            return back()->withErrors(['error' => 'Respuesta del CAPTCHA incorrecta.']);
        }

        $credentials = [
            'name' => $request->input('usuario'),
            'password' => $request->input('clave'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('panel');
        }

        return back()->withErrors(['error' => 'Usuario o contraseña incorrectos.']);
    }

    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    
    public function panel()
    {
        return view('panel');
    }

    
    public function rifa()
    {
        $numeros = session('numeros_rifa', []);
        $total = count($numeros) * 2000;
        return view('rifa', compact('numeros', 'total'));
    }

    
    public function accionRifa(Request $request)
    {
        $numeros = session('numeros_rifa', []);

        if ($request->input('accion') === 'agregar') {
            do {
                $nuevo = rand(1, 100);
            } while (in_array($nuevo, $numeros) && count($numeros) < 100);

            $numeros[] = $nuevo;
            session(['numeros_rifa' => $numeros]);
        } elseif ($request->input('accion') === 'limpiar') {
            session()->forget('numeros_rifa');
        }

        return redirect()->route('rifa');
    }

    
    public function buscar(Request $request)
    {
        $query = trim($request->input('q', ''));
        $resultados = [];

        if ($query !== '') {
            $participantes = RifaData::getParticipantes();
            $resultados = array_filter($participantes, function ($p) use ($query) {
                return stripos($p['nombre'], $query) !== false ||
                       stripos($p['apellido'], $query) !== false ||
                       stripos($p['correo'], $query) !== false;
            });
        }

        return view('buscar', compact('query', 'resultados'));
    }

    
    public function subirForm()
    {
        return view('subir');
    }

    public function subirArchivo(Request $request)
    {
        $request->validate([
            'comprobante' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $archivo = $request->file('comprobante');
        $nombre = time() . '_' . $archivo->getClientOriginalName();
        $archivo->storeAs('comprobantes', $nombre, 'public');

        return back()->with('exito', 'Comprobante subido correctamente: ' . $nombre);
    }

    
    public function archivos()
    {
        $archivos = Storage::disk('public')->files('comprobantes');
        return view('archivos', compact('archivos'));
    }
}