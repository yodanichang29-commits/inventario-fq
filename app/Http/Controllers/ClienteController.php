<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    /** Lista + búsqueda */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $clientes = Cliente::where('activo', true)
            ->when($q !== '', function($query) use ($q) {
                $query->where(function($qq) use ($q) {
                    $qq->where('nombre', 'like', "%{$q}%")
                       ->orWhere('notas', 'like', "%{$q}%");
                })
                ->orderByRaw('(nombre LIKE ?) DESC', ["{$q}%"])
                ->orderBy('nombre');
            }, function($query){
                $query->orderBy('nombre');
            })
            ->paginate(15)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'q'));
    }

    /** Búsqueda AJAX */
    public function buscar(Request $request)
    {
        $q = trim($request->get('q', ''));

        $clientes = Cliente::where('activo', true)
            ->when($q !== '', function($query) use ($q) {
                $query->where(function($qq) use ($q) {
                    $qq->where('nombre', 'like', "%{$q}%")
                       ->orWhere('notas', 'like', "%{$q}%");
                })
                ->orderByRaw('(nombre LIKE ?) DESC', ["{$q}%"])
                ->orderBy('nombre');
            }, function($query){
                $query->orderBy('nombre');
            })
            ->paginate(15)
            ->withQueryString();

        return view('clientes.partials.lista-cards', [
            'clientes' => $clientes,
            'q'        => $q,
        ]);
    }

    /** Guardar cliente (crear/editar) */
    public function guardar(Request $request)
    {
        $id = $request->input('id');

        $data = $request->validate([
            'id'     => ['nullable', 'integer', 'exists:clientes,id'],
            'nombre' => ['required', 'string', 'max:120'],
            'notas'  => ['nullable', 'string'],
        ]);

        if ($id) {
            Cliente::where('id', $id)->update($data);
        } else {
            Cliente::create($data);
        }

        return back()->with('ok', 'Cliente guardado');
    }

    /** Desactivar cliente (soft delete visual) */
    public function desactivar($id)
    {
        Cliente::where('id', $id)->update(['activo' => false]);
        return back()->with('ok', 'Cliente desactivado');
    }
}