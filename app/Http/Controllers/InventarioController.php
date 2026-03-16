<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;   // â† IMPORTANTE
use App\Models\Producto;
use App\Models\Movimiento;


class InventarioController extends Controller
{
    /** Lista + bÃºsqueda */
   public function index(Request $request)
{
    $q = trim($request->get('q', ''));

    $productos = Producto::query()
        ->when($q !== '', function($query) use ($q) {
            $query->where(function($qq) use ($q) {
                $qq->where('nombre', 'like', "%{$q}%")
                   ->orWhere('codigo', 'like', "%{$q}%")
                   ->orWhere('proveedor', 'like', "%{$q}%");
            })
            ->orderByRaw('(nombre LIKE ?) DESC', ["{$q}%"])
            ->orderBy('nombre');
        }, function($query){
            $query->orderBy('nombre');
        })
        ->paginate(15)
        ->withQueryString();

    // Conteo de bajo stock para mostrar en el badge del header
    $lowCount = Producto::whereNotNull('stock_min_kg')
        ->whereColumn('stock_kg', '<=', 'stock_min_kg')
        ->count();

    $movs = Movimiento::with('producto:id,nombre,codigo')
        ->latest()->limit(20)->get();

    return view('inventario.index', compact('productos','q','movs','lowCount'));
}



    /** Crear/editar producto */
   public function guardarProducto(Request $r)
{
    $id = $r->input('id');

   $data = $r->validate([
    'id'           => ['nullable','integer','exists:productos,id'],
    'codigo'       => ['required','string','max:50', Rule::unique('productos','codigo')->ignore($id)],
    'nombre'       => ['required','string','max:120'],
    'proveedor'    => ['nullable','string','max:120'],
    'categoria'    => ['nullable','string','max:60'],
    'stock_min_kg' => ['nullable','numeric','min:0'],
    'precio_kg'    => ['nullable','numeric','min:0'],
    'ubicacion'    => ['nullable','string','max:60'],
    'notas'        => ['nullable','string'],
]);

  if ($id) {
        // EDITAR: no toques stock_kg
        Producto::where('id', $id)->update($data);
    } else {
        // CREAR: asegura un stock inicial (0 si no envÃ­as otro)
        $data['stock_kg'] = 0;
        Producto::create($data);
    }

    return back()->with('ok', 'Producto guardado');
}

    /** Registrar movimiento (entrada/salida/ajuste) */
   public function movimiento(Request $r)
{
    $messages = [
        'cantidad_kg.required_if' => 'Debes indicar la cantidad (kg).',
        'nuevo_stock_kg.required_if' => 'Indica el nuevo stock (kg).',
        'motivo.required_if' => 'Debes escribir el motivo del ajuste.',
          'usuario.required_if' => 'Debes indicar quiÃ©n realizÃ³ el movimiento.',
    ];

    $data = $r->validate([
        'producto_id'    => ['required','exists:productos,id'],
        'tipo'           => ['required','in:entrada,salida,ajuste'],

        // Solo ENTRADA/SALIDA
        'cantidad_kg'    => ['required_if:tipo,entrada,salida','numeric','min:0.001'],

        // Solo AJUSTE
        'nuevo_stock_kg' => ['required_if:tipo,ajuste','numeric','min:0'],

        // Motivo obligatorio en AJUSTE, opcional en otros
        'motivo'         => ['required_if:tipo,ajuste','string','max:160'],
        'usuario'        => ['required','string','max:60'],
    ], $messages);

    return DB::transaction(function() use ($data) {
        $p = Producto::lockForUpdate()->find($data['producto_id']);
        $anterior = $p->stock_kg;

        if ($data['tipo'] === 'entrada') {
            $p->stock_kg = $p->stock_kg + $data['cantidad_kg'];
            $cantMovimiento = $data['cantidad_kg'];
        } elseif ($data['tipo'] === 'salida') {
            if ($p->stock_kg - $data['cantidad_kg'] < 0) {
                return back()->withErrors(['cantidad_kg' => 'No hay suficiente stock'])->withInput();
            }
            $p->stock_kg = $p->stock_kg - $data['cantidad_kg'];
            $cantMovimiento = $data['cantidad_kg'];
        } else { // ajuste
            $p->stock_kg = $data['nuevo_stock_kg'];
            // para el historial guardamos la diferencia absoluta movida
            $cantMovimiento = abs($data['nuevo_stock_kg'] - $anterior);
        }

        $p->save();

        Movimiento::create([
            'producto_id' => $p->id,
            'tipo'        => $data['tipo'],
            'cantidad_kg' => $cantMovimiento,
            'motivo'      => $data['motivo'] ?? null,
            'usuario'     => $data['usuario'] ?? null,
        ]);

        return back()->with('ok', 'Movimiento registrado');
    });
}


public function movimientos(Request $request)
{
    $q = trim($request->get('q', ''));

    $movs = Movimiento::with('producto:id,nombre,codigo')
        ->when($q !== '', function($query) use ($q) {
            $query->whereHas('producto', function($p) use ($q) {
                $p->where('nombre', 'like', "%{$q}%")
                  ->orWhere('codigo', 'like', "%{$q}%");
            })->orWhere('tipo', 'like', "%{$q}%")
              ->orWhere('motivo', 'like', "%{$q}%");
        })
        ->latest()               // orden por fecha desc
        ->paginate(25)
        ->withQueryString();

    // Conteo de bajo stock para el badge
    $lowCount = Producto::whereNotNull('stock_min_kg')
        ->whereColumn('stock_kg', '<=', 'stock_min_kg')
        ->count();

    return view('inventario.movimientos', compact('movs','q','lowCount'));
}

public function bajoStock(Request $request)
{
    $q = trim($request->get('q', ''));

    $productos = Producto::lowStock()
        ->when($q !== '', function($query) use ($q) {
            $query->where(function($qq) use ($q) {
                $qq->where('nombre','like',"%{$q}%")
                   ->orWhere('codigo','like',"%{$q}%")
                   ->orWhere('proveedor','like',"%{$q}%");
            });
        })
        ->orderBy('nombre')
        ->paginate(30)
        ->withQueryString();

    return view('inventario.bajo', compact('productos','q'));
}


// app/Http/Controllers/InventarioController.php

public function bajo(Request $request)
{
    $q = trim($request->get('q', ''));

    // Productos con stock por debajo (o igual) del mÃ­nimo
    $productos = Producto::query()
        ->whereNotNull('stock_min_kg')
        ->whereColumn('stock_kg', '<=', 'stock_min_kg')
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($qq) use ($q) {
                $qq->where('nombre', 'like', "%{$q}%")
                   ->orWhere('codigo', 'like', "%{$q}%")
                   ->orWhere('proveedor', 'like', "%{$q}%");
            });
        })
        ->orderBy('nombre')
        ->paginate(15)
        ->withQueryString();

    // Para el badge del header
    $lowCount = Producto::whereNotNull('stock_min_kg')
        ->whereColumn('stock_kg', '<=', 'stock_min_kg')
        ->count();

    return view('inventario.bajo', compact('productos', 'q', 'lowCount'));
}





public function buscar(Request $request)
{
    $q = trim($request->get('q', ''));

    $productos = Producto::query()
        ->when($q !== '', function($query) use ($q) {
            $query->where(function($qq) use ($q) {
                $qq->where('nombre', 'like', "%{$q}%")
                   ->orWhere('codigo', 'like', "%{$q}%")
                   ->orWhere('proveedor', 'like', "%{$q}%")
                   ->orWhere('ubicacion', 'like', "%{$q}%");
            })
            ->orderByRaw('(nombre LIKE ?) DESC', ["{$q}%"])
            ->orderBy('nombre');
        }, function($query){
            $query->orderBy('nombre');
        })
        ->paginate(15)
        ->withQueryString();

    // IMPORTANTE: retorna SOLO el parcial
    return view('inventario.partials.lista', [
        'productos' => $productos,
        'q'         => $q,
    ]);
}



// App/Http/Controllers/InventarioController.php

public function movimientosBuscar(Request $request)
{
    $q = trim($request->get('q', ''));

    $movs = Movimiento::with('producto:id,nombre,codigo')
        ->when($q !== '', function($query) use ($q) {
            $query->whereHas('producto', function($p) use ($q) {
                $p->where('nombre', 'like', "%{$q}%")
                  ->orWhere('codigo', 'like', "%{$q}%");
            })
            ->orWhere('tipo', 'like', "%{$q}%")
            ->orWhere('motivo', 'like', "%{$q}%");
        })
        ->latest()
        ->paginate(25)
        ->withQueryString();

    if ($request->ajax()) {
        return view('inventario.partials.mov-lista', compact('movs', 'q'));
    }
    
    $lowCount = Producto::whereNotNull('stock_min_kg')
        ->whereColumn('stock_kg', '<=', 'stock_min_kg')
        ->count();
        
    return view('inventario.movimientos', compact('movs', 'q', 'lowCount'));
}

public function bajoBuscar(Request $request)
{
    $q = trim($request->get('q', ''));

    $productos = Producto::query()
        ->whereColumn('stock_kg','<=','stock_min_kg')
        ->when($q !== '', function($query) use ($q) {
            $query->where(function($qq) use ($q) {
                $qq->where('nombre', 'like', "%{$q}%")
                   ->orWhere('codigo', 'like', "%{$q}%")
                   ->orWhere('proveedor', 'like', "%{$q}%");
            });
        })
        ->orderBy('nombre')
        ->paginate(15)
        ->withQueryString();

    if ($request->ajax()) {
        return view('inventario.partials.bajo-lista', compact('productos', 'q'));
    }
    return view('inventario.bajo', compact('productos','q'));
}

/** Eliminar producto */
public function eliminarProducto(Request $r)
{
    $id = $r->validate([
        'id' => ['required', 'integer', 'exists:productos,id']
    ])['id'];

    $producto = Producto::find($id);
    
    // Contar movimientos
    $cantidadMovimientos = $producto->movimientos()->count();
    
    if ($cantidadMovimientos > 0) {
        // Eliminar movimientos y producto
        $producto->movimientos()->delete();
        $producto->delete();
        
        return back()->with('ok', "✓ Producto y sus {$cantidadMovimientos} movimientos eliminados");
    }
    
    // Si no tiene movimientos, elimina normalmente
    $producto->delete();
    return back()->with('ok', '✓ Producto eliminado correctamente');
}

}