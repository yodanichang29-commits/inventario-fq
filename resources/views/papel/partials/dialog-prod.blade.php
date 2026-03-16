{{-- Diálogo moderno: crear/editar producto --}}
<dialog id="dlg-prod" class="backdrop:bg-black/50 rounded-3xl p-0 w-11/12 max-w-2xl shadow-2xl border-0">
  <form method="POST" action="{{ route('papel.producto.guardar') }}" class="bg-gradient-to-br from-slate-50 to-white">
    @csrf
    <input type="hidden" name="id" id="prod_id">

    {{-- Header del modal --}}
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 p-6 rounded-t-3xl">
      <h3 class="font-black text-white text-2xl" id="prod_titulo">Nuevo Producto</h3>
      <p class="text-emerald-100 text-sm mt-1">Complete la información del producto</p>
    </div>

    <div class="p-6 space-y-4">
      {{-- Grid de campos principales --}}
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">
            🏷️ Código *
          </label>
          <input name="codigo" id="prod_codigo" required
                 class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none font-mono"
                 placeholder="Ej: 001" />
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">
            📦 Nombre del Producto *
          </label>
          <input name="nombre" id="prod_nombre" required
                 class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none"
                 placeholder="Ej: Papel Toalla Clásico" />
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">
            🏢 Proveedor
          </label>
          <input name="proveedor" id="prod_proveedor"
                 class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none"
                 placeholder="Ej: PAINSA" />
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">
            📂 Categoría
          </label>
          <input name="categoria" id="prod_categoria"
                 class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none"
                 placeholder="Ej: Toallas, Papel higiénico" />
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">
            ⚠️ Stock Mínimo (cajas)
          </label>
          <input name="stock_min_cajas" type="number" step="1" min="0" id="prod_stock_min"
                 class="w-full px-4 py-3 border-2 border-rose-300 rounded-xl focus:border-rose-500 focus:ring-4 focus:ring-rose-100 transition-all outline-none"
                 placeholder="Ej: 20" />
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">
            💰 Precio por Caja
          </label>
          <input name="precio_caja" type="number" step="0.01" min="0" id="prod_precio"
                 class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none"
                 placeholder="Ej: 150.00" />
        </div>
      </div>

      {{-- Campo de ubicación --}}
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">
          📍 Ubicación
        </label>
        <input name="ubicacion" id="prod_ubicacion"
               class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none"
               placeholder="Ej: Bodega A - Estante 3" />
      </div>

      {{-- Notas --}}
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">
          📝 Notas Adicionales
        </label>
        <textarea name="notas" id="prod_notas" rows="3"
                  class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none resize-none"
                  placeholder="Información adicional sobre el producto..."></textarea>
      </div>
    </div>

    {{-- Footer con botones --}}
    <div class="flex gap-3 p-6 bg-slate-50 rounded-b-3xl">
      <button type="submit"
              class="flex-1 py-4 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-700 text-white font-bold text-lg shadow-lg hover:shadow-xl hover:from-emerald-700 hover:to-emerald-800 transition-all active:scale-95">
        ✅ Guardar Producto
      </button>
      <button type="button" 
              onclick="document.getElementById('dlg-prod').close()"
              class="px-6 py-4 rounded-xl border-2 border-slate-300 text-slate-700 font-bold hover:bg-slate-100 transition-all active:scale-95">
        ✖️ Cancelar
      </button>
    </div>
  </form>
</dialog>