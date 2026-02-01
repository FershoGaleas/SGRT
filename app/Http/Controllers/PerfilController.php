<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function store(Request $request){
        $data = $request->all();

        // Convertir todos los campos a mayúsculas
        $data['nombre_perfil'] = strtoupper($data['nombre_perfil']);
        $data['maquina'] = strtoupper($data['maquina']);
        $perfiles = Perfil::create($data);
        return redirect()->route('perfiles_view');
    }
    public function index(){
        return response()->json(Perfil::all());
    }
    public function show(Perfil $perfiles){
        return response()->json($perfiles);
    }
    public function update(Request $request, Perfil $perfiles){
        $request->validate([
            'nombre_perfil' => 'required|string|max:100',
            'maquina' => 'required|string|max:255',
        ]);

        //hacemos mayuscula
        $data = $request->only(['nombre_perfil', 'maquina']);
        $data['nombre_perfil'] = strtoupper($data['nombre_perfil']);
        $data['maquina'] = strtoupper($data['maquina']);

        $perfiles->update($data);

        return response()->json([
            'success' => true,
            'perfiles' => $perfiles
        ]);

    }
}
