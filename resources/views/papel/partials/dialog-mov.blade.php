{{-- Diálogo moderno: movimiento (entrada/salida/ajuste) --}}
<dialog id="dlg-mov" class="backdrop:bg-black/50 rounded-3xl p-0 w-11/12 max-w-lg shadow-2xl border-0">
  <form method="POST" action="{{ route('papel.mov') }}" class="bg-gradient-to-br from-slate-50 to-white">
    @csrf
    <input type="hidden" name="producto_papel_id" id="mov_producto_id" />
    <input type="hidden" name="tipo" id="mov_tipo" />
    
    {{-- Header del modal --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-t-3xl">
      <h3 class="font-black text-white text-2xl" id="mov_titulo">Movimiento</h3>
      <p class="text-blue-100 text-sm mt-1">Registra entradas, salidas o ajustes de inventario</p>
    </div>

    <div class="p-6 space-y-4">
      {{-- Campo de stock actual (solo para ajuste) --}}
      <div id="campo_stock_actual" class="hidden bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-indigo-200 rounded-2xl p-4">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-wide mb-2">📊 Stock Actual</p>
        <p class="text-4xl font-black text-indigo-900" id="stock_actual_valor">0 <span class="text-lg font-normal text-indigo-600">cajas</span></p>
      </div>

      {{-- Cantidad para entrada/salida --}}
      <div id="campo_cantidad">
        <label class="block text-sm font-bold text-slate-700 mb-2">
          📦 Cantidad (cajas)
        </label>
        <input id="mov_cantidad" name="cantidad_cajas" type="number" step="1" min="1"
               class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none text-lg font-semibold"
               placeholder="Ej: 10" />
      </div>

      {{-- Nuevo stock para ajuste --}}
      <div id="campo_nuevo" class="hidden">
        <label class="block text-sm font-bold text-slate-700 mb-2">
          🔧 Nuevo Stock (cajas)
        </label>
        <input id="mov_nuevo" name="nuevo_stock_cajas" type="number" step="1" min="0"
               class="w-full px-4 py-3 border-2 border-indigo-300 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none text-lg font-semibold"
               placeholder="Ej: 50" />
      </div>

      {{-- Usuario --}}
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">
          👤 Usuario
        </label>
        <input name="usuario" id="mov_usuario"
               class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
               placeholder="Nombre de quien realizó el movimiento" />
      </div>

      {{-- Motivo --}}
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-2">
          💬 Motivo <span class="text-xs text-slate-500 font-normal">(opcional)</span>
        </label>
        <input name="motivo"
               class="w-full px-4 py-3 border-2 border-slate-300 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
               placeholder="Ej: Reposición, venta, inventario físico..." />
      </div>
    </div>

    {{-- Footer con botones --}}
    <div class="flex gap-3 p-6 bg-slate-50 rounded-b-3xl">
      <button type="submit"
              class="flex-1 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold text-lg shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-800 transition-all active:scale-95">
        ✅ Aplicar Movimiento
      </button>
      <button type="button" 
              onclick="document.getElementById('dlg-mov').close()"
              class="px-6 py-4 rounded-xl border-2 border-slate-300 text-slate-700 font-bold hover:bg-slate-100 transition-all active:scale-95">
        ✖️ Cancelar
      </button>
    </div>
  </form>
</dialog>