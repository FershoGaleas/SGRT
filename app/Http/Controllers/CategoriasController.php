<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    public function store(Request $request){
        $data = $request->all();

        // Convertir todos los campos a mayúsculas
        $data['cod'] = strtoupper($data['cod']);
        $data['nombre'] = strtoupper($data['nombre']);
        $categoria = Categorias::create($data);
        return redirect()->route('categorias_view');
    }
    public function index(){
        return response()->json(Categorias::all());
    }
    public function show(Categorias $categoria){
        return response()->json($categoria);
    }
    public function update(Request $request, Categorias $categoria){
        $request->validate([
            'cod' => 'required|string|max:10|unique:categorias,cod,' . $categoria->id,
            'nombre' => 'required|string|max:255',
        ]);

        //hacemos mayuscula
        $data = $request->only(['cod', 'nombre']);
        $data['cod'] = strtoupper($data['cod']);
        $data['nombre'] = strtoupper($data['nombre']);

        $categoria->update($data);

        return response()->json([
            'success' => true,
            'categoria' => $categoria
        ]);

    }
}
