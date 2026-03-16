{{-- Modal de Movimiento con diseño moderno --}}
<dialog id="dlg-mov" class="rounded-2xl p-0 w-11/12 max-w-lg backdrop:bg-black backdrop:bg-opacity-50">
  <form method="POST" action="{{ route('inv.mov') }}" class="overflow-hidden">
    @csrf
    <input type="hidden" name="producto_id" id="mov_producto_id" />
    <input type="hidden" name="tipo" id="mov_tipo" />
    
    {{-- Header con gradiente dinámico --}}
    <div id="mov_header" class="px-6 py-5 text-white bg-gradient-to-r from-blue-500 to-blue-600">
      <div class="flex items-center gap-3">
        <div id="mov_icon" class="w-12 h-12 rounded-xl bg-white bg-opacity-20 flex items-center justify-center flex-shrink-0">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
          </svg>
        </div>
        <div class="flex-1 min-w-0">
          <h3 id="mov_titulo" class="text-2xl font-black mb-1">MOVIMIENTO</h3>
          <p id="mov_producto_nombre" class="text-sm font-semibold text-white text-opacity-90 truncate"></p>
        </div>
      </div>
    </div>

    {{-- Contenido --}}
    <div class="p-6 space-y-4">
      {{-- Stock Actual (solo visible en Ajuste) --}}
      <div id="campo_stock_actual" class="hidden">
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-4 border-2 border-indigo-200">
          <p class="text-indigo-700 text-xs font-bold mb-1 uppercase tracking-wide">📊 Stock Actual</p>
          <p id="stock_actual_valor" class="text-3xl font-black text-indigo-900">
            0.0 <span class="text-lg font-normal text-indigo-600">kg</span>
          </p>
        </div>
      </div>

      {{-- Campo de Cantidad (Entrada/Salida) --}}
      <div id="campo_cantidad" class="space-y-2">
        <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">
          📦 Cantidad (kilogramos)
        </label>
        <input id="mov_cantidad" 
               name="cantidad_kg" 
               type="number" 
               step="0.1" 
               min="0.1"
               class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl text-lg font-semibold focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none" 
               placeholder="0.0" />
      </div>

      {{-- Campo de Nuevo Stock (Ajuste) --}}
      <div id="campo_nuevo" class="hidden space-y-2">
        <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">
          🎯 Nuevo Stock (kilogramos)
        </label>
        <input id="mov_nuevo" 
               name="nuevo_stock_kg" 
               type="number" 
               step="0.1" 
               min="0"
               class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl text-lg font-semibold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none" 
               placeholder="0.0" />
        <p class="text-xs text-slate-500 italic">💡 Ingresa el stock total que debería tener el producto</p>
      </div>

      {{-- Usuario --}}
      <div class="space-y-2">
        <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">
          👤 Usuario
        </label>
        <input name="usuario" 
               id="mov_usuario"
               required
               class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none" 
               placeholder="Nombre de quien realiza el movimiento" />
      </div>

      {{-- Motivo --}}
      <div class="space-y-2">
        <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">
          💬 Motivo <span class="text-slate-400 font-normal normal-case">(opcional)</span>
        </label>
        <textarea name="motivo" 
                  rows="3"
                  class="w-full px-4 py-3 border-2 border-slate-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none resize-none" 
                  placeholder="Describe el motivo del movimiento..."></textarea>
      </div>
    </div>

    {{-- Footer con botones --}}
    <div class="px-6 pb-6 flex gap-3">
      <button type="submit" 
              class="flex-1 py-4 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold text-lg shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-blue-700 transition-all active:scale-95">
        ✅ Aplicar Movimiento
      </button>
      <button type="button" 
              onclick="document.getElementById('dlg-mov').close()"
              class="px-6 py-4 rounded-xl border-2 border-slate-300 text-slate-700 font-bold hover:bg-slate-50 transition-all active:scale-95">
        ✖️ Cancelar
      </button>
    </div>
  </form>
</dialog>