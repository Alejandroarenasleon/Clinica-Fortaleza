<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClienteController extends Controller
{
    public function mostrarFormulario()
    {
        return view('formulario');
    }

public function guardarCliente(Request $request)
{
    $data = $request->validate([
        'nombre' => 'required|string|max:255',
        'telefono' => 'required|string|max:15',
        'edad' => 'required|integer|min:0|max:150',
        'atendido' => 'required|in:Si,No'
    ]);

    $data['atendido'] = $data['atendido'] === 'Si' ? 1 : 0;

    $cliente = Client::create($data);

   
    if ($cliente->atendido == 1) {
        return redirect()->route('resultados.existentes')
            ->with('success', 'Cliente registrado como EXISTENTE.');
    } else {
        return redirect()->route('resultados.nuevos')
            ->with('success', 'Cliente registrado como NUEVO.');
    }
}

    public function mostrarNuevos(Request $request)
    {
        $query = Client::where('atendido', 0);

        if ($search = $request->query('search')) {
            $query->where('nombre', 'like', "%{$search}%")
                  ->orWhere('telefono', 'like', "%{$search}%");
        }

        $nuevos = $query->get();

        return view('nuevos', compact('nuevos', 'search'));
    }

    public function mostrarExistentes(Request $request)
    {
        $query = Client::where('atendido', 1);

        if ($search = $request->query('search')) {
            $query->where('nombre', 'like', "%{$search}%")
                  ->orWhere('telefono', 'like', "%{$search}%");
        }

        $existentes = $query->get();

        return view('existentes', compact('existentes', 'search'));
    }

    public function edit($id)
    {
        $cliente = Client::findOrFail($id);
        return view('edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = Client::findOrFail($id);

        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'required|string|max:15',
            'edad' => 'required|integer|min:0|max:150',
            'atendido' => 'required|in:Si,No'
        ]);

        $data['atendido'] = $data['atendido'] === 'Si' ? 1 : 0;

        $cliente->update($data);

        return redirect()->route('resultados.nuevos')->with('success', 'Cliente actualizado.');
    }

    public function destroy($id)
    {
        $cliente = Client::findOrFail($id);
        $cliente->delete();

        return redirect()->back()->with('success', 'Cliente eliminado.');
    }
}