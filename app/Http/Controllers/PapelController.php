<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\ProductoPapel;
use App\Models\MovimientoPapel;

class PapelController extends Controller
{
    /** Lista + búsqueda */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $productos = ProductoPapel::query()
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
        $lowCount = ProductoPapel::whereNotNull('stock_min_cajas')
            ->whereColumn('stock_cajas', '<=', 'stock_min_cajas')
            ->count();

        $movs = MovimientoPapel::with('producto:id,nombre,codigo')
            ->latest()->limit(20)->get();

        return view('papel.index', compact('productos','q','movs','lowCount'));
    }

    /** Crear/editar producto */
    public function guardarProducto(Request $r)
    {
        $id = $r->input('id');

        $data = $r->validate([
            'id'              => ['nullable','integer','exists:productos_papel,id'],
            'codigo'          => ['required','string','max:50', Rule::unique('productos_papel','codigo')->ignore($id)],
            'nombre'          => ['required','string','max:120'],
            'proveedor'       => ['nullable','string','max:120'],
            'categoria'       => ['nullable','string','max:60'],
            'stock_min_cajas' => ['nullable','integer','min:0'],
            'precio_caja'     => ['nullable','numeric','min:0'],
            'ubicacion'       => ['nullable','string','max:60'],
            'notas'           => ['nullable','string'],
        ]);

        return DB::transaction(function() use ($data, $id) {
            if ($id) {
                // EDITAR: no toques stock_cajas
                ProductoPapel::where('id', $id)->update($data);
                return back()->with('ok', 'Producto actualizado');
            } else {
                // CREAR: stock inicial en 0
                $data['stock_cajas'] = 0;
                $producto = ProductoPapel::create($data);
                
                // Registrar movimiento inicial automático
                MovimientoPapel::create([
                    'producto_papel_id' => $producto->id,
                    'tipo'              => 'ajuste',
                    'cantidad_cajas'    => 0,
                    'motivo'            => 'Producto creado - Stock inicial',
                    'usuario'           => 'Sistema',
                ]);
                
                return back()->with('ok', 'Producto creado exitosamente');
            }
        });
    }

    /** Registrar movimiento (entrada/salida/ajuste) */
    public function movimiento(Request $r)
    {
        $messages = [
            'cantidad_cajas.required_if' => 'Debes indicar la cantidad (cajas).',
            'nuevo_stock_cajas.required_if' => 'Indica el nuevo stock (cajas).',
            'motivo.required_if' => 'Debes escribir el motivo del ajuste.',
            'usuario.required_if' => 'Debes indicar quién realizó el movimiento.',
        ];

        $data = $r->validate([
            'producto_papel_id' => ['required','exists:productos_papel,id'],
            'tipo'              => ['required','in:entrada,salida,ajuste'],

            // Solo ENTRADA/SALIDA
            'cantidad_cajas'    => ['required_if:tipo,entrada,salida','integer','min:1'],

            // Solo AJUSTE
            'nuevo_stock_cajas' => ['required_if:tipo,ajuste','integer','min:0'],

            // Motivo obligatorio en AJUSTE, opcional en otros
            'motivo'            => ['required_if:tipo,ajuste','string','max:160'],
            'usuario'           => ['required','string','max:60'],
        ], $messages);

        return DB::transaction(function() use ($data) {
            $p = ProductoPapel::lockForUpdate()->find($data['producto_papel_id']);
            $anterior = $p->stock_cajas;

            if ($data['tipo'] === 'entrada') {
                $p->stock_cajas = $p->stock_cajas + $data['cantidad_cajas'];
                $cantMovimiento = $data['cantidad_cajas'];
            } elseif ($data['tipo'] === 'salida') {
                if ($p->stock_cajas - $data['cantidad_cajas'] < 0) {
                    return back()->withErrors(['cantidad_cajas' => 'No hay suficiente stock'])->withInput();
                }
                $p->stock_cajas = $p->stock_cajas - $data['cantidad_cajas'];
                $cantMovimiento = $data['cantidad_cajas'];
            } else { // ajuste
                $p->stock_cajas = $data['nuevo_stock_cajas'];
                // para el historial guardamos la diferencia absoluta movida
                $cantMovimiento = abs($data['nuevo_stock_cajas'] - $anterior);
            }

            $p->save();

            MovimientoPapel::create([
                'producto_papel_id' => $p->id,
                'tipo'              => $data['tipo'],
                'cantidad_cajas'    => $cantMovimiento,
                'motivo'            => $data['motivo'] ?? null,
                'usuario'           => $data['usuario'] ?? null,
            ]);

            return back()->with('ok', 'Movimiento registrado');
        });
    }

    public function movimientos(Request $request)
    {
        $q = trim($request->get('q', ''));

        $movs = MovimientoPapel::with('producto:id,nombre,codigo')
            ->when($q !== '', function($query) use ($q) {
                $query->whereHas('producto', function($p) use ($q) {
                    $p->where('nombre', 'like', "%{$q}%")
                      ->orWhere('codigo', 'like', "%{$q}%");
                })->orWhere('tipo', 'like', "%{$q}%")
                  ->orWhere('motivo', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('papel.movimientos', compact('movs','q'));
    }

    public function bajo(Request $request)
    {
        $q = trim($request->get('q', ''));

        // Productos con stock por debajo (o igual) del mínimo
        $productos = ProductoPapel::query()
            ->whereNotNull('stock_min_cajas')
            ->whereColumn('stock_cajas', '<=', 'stock_min_cajas')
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
        $lowCount = ProductoPapel::whereNotNull('stock_min_cajas')
            ->whereColumn('stock_cajas', '<=', 'stock_min_cajas')
            ->count();

        return view('papel.bajo', compact('productos', 'q', 'lowCount'));
    }

    public function buscar(Request $request)
    {
        $q = trim($request->get('q', ''));

        $productos = ProductoPapel::query()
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

        return view('papel.partials.lista', [
            'productos' => $productos,
            'q'         => $q,
        ]);
    }

    public function movimientosBuscar(Request $request)
    {
        $q = trim($request->get('q', ''));

        $movs = MovimientoPapel::with('producto:id,nombre,codigo')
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
            return view('papel.partials.mov-lista', compact('movs', 'q'));
        }
        return view('papel.movimientos', compact('movs', 'q'));
    }

    public function bajoBuscar(Request $request)
    {
        $q = trim($request->get('q', ''));

        $productos = ProductoPapel::query()
            ->whereColumn('stock_cajas','<=','stock_min_cajas')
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
            return view('papel.partials.bajo-lista', compact('productos', 'q'));
        }
        return view('papel.bajo', compact('productos','q'));
    }
}