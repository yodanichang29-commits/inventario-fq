@forelse($productos as $p)
  <article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 border border-slate-100 p-4 mb-4">
    {{-- Header del producto --}}
    <div class="flex items-start justify-between gap-3 mb-3">
      <div class="flex-1 min-w-0">
        <h3 class="font-bold text-xl text-slate-800 truncate mb-2">{{ $p->nombre }}</h3>
        <div class="flex items-center gap-2 flex-wrap">
          <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gradient-to-r from-slate-100 to-slate-200 text-slate-700 text-sm font-mono font-semibold">
            📦 {{ $p->codigo }}
          </span>
          @if($p->stock_min_cajas > 0 && $p->stock_cajas <= $p->stock_min_cajas)
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-gradient-to-r from-rose-100 to-rose-200 text-rose-700 text-sm font-semibold animate-pulse">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              Stock Bajo
            </span>
          @endif
        </div>
      </div>
      
      {{-- Botón de editar --}}
      <button type="button"
              onclick="openEdit(this)"
              data-id="{{ $p->id }}"
              data-codigo="{{ $p->codigo }}"
              data-nombre="{{ $p->nombre }}"
              data-proveedor="{{ $p->proveedor }}"
              data-categoria="{{ $p->categoria }}"
              data-stock_min_cajas="{{ $p->stock_min_cajas }}"
              data-precio_caja="{{ $p->precio_caja }}"
              data-ubicacion="{{ $p->ubicacion }}"
              data-notas="{{ $p->notas }}"
              class="p-3 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all active:scale-95 shadow-md"
              title="Editar producto">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
      </button>
    </div>

    {{-- Información del producto --}}
    <div class="grid grid-cols-2 gap-3 text-sm mb-4 pb-4 border-b border-slate-100">
      <div class="bg-slate-50 rounded-xl p-3">
        <p class="text-slate-500 text-xs font-semibold mb-1 uppercase tracking-wide">Proveedor</p>
        <p class="font-bold text-slate-800 truncate">{{ $p->proveedor ?? '—' }}</p>
      </div>
      <div class="bg-slate-50 rounded-xl p-3">
        <p class="text-slate-500 text-xs font-semibold mb-1 uppercase tracking-wide">Ubicación</p>
        <p class="font-bold text-slate-800 truncate">{{ $p->ubicacion ?? '—' }}</p>
      </div>
    </div>

    {{-- Stock destacado con gradiente --}}
    <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 rounded-2xl p-4 mb-4 border border-indigo-100">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-indigo-600 text-xs font-bold mb-2 uppercase tracking-wide">Stock Actual</p>
          <p class="text-3xl font-black text-indigo-900">
            {{ number_format($p->stock_cajas) }} 
            <span class="text-lg font-normal text-indigo-600">cajas</span>
          </p>
        </div>
        @if($p->stock_min_cajas > 0)
          <div class="text-right">
            <p class="text-slate-500 text-xs font-bold mb-2 uppercase tracking-wide">Mínimo</p>
            <p class="text-2xl font-black {{ $p->stock_cajas <= $p->stock_min_cajas ? 'text-rose-600' : 'text-slate-600' }}">
              {{ number_format($p->stock_min_cajas) }} 
              <span class="text-sm font-normal">cajas</span>
            </p>
          </div>
        @endif
      </div>
    </div>

    {{-- Botones de acción con gradientes --}}
    <div class="grid grid-cols-3 gap-3">
      <button onclick="openMov('entrada', {{ $p->id }}, '{{ addslashes($p->nombre) }}')"
              class="btn-action py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold shadow-lg hover:shadow-xl hover:from-emerald-600 hover:to-emerald-700 transition-all active:scale-95 flex flex-col items-center justify-center gap-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        <span class="text-sm">Entrada</span>
      </button>

      <button onclick="openMov('salida', {{ $p->id }}, '{{ addslashes($p->nombre) }}')"
              class="btn-action py-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold shadow-lg hover:shadow-xl hover:from-amber-600 hover:to-amber-700 transition-all active:scale-95 flex flex-col items-center justify-center gap-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
        </svg>
        <span class="text-sm">Salida</span>
      </button>

      <button onclick="openMov('ajuste', {{ $p->id }}, '{{ addslashes($p->nombre) }}', {{ $p->stock_cajas }})"
              class="btn-action py-4 rounded-xl border-2 border-indigo-300 bg-white text-indigo-700 font-bold hover:bg-indigo-50 transition-all active:scale-95 flex flex-col items-center justify-center gap-2 shadow-md hover:shadow-lg">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
        </svg>
        <span class="text-sm">Ajustar</span>
      </button>
    </div>
  </article>
@empty
  <div class="text-center py-16 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl border-2 border-dashed border-slate-300">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-200 mb-4">
      <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
      </svg>
    </div>
    <p class="text-slate-600 text-xl font-bold mb-2">No hay productos</p>
    <p class="text-slate-400">Agrega tu primer producto para comenzar</p>
  </div>
@endforelse

{{-- Paginación --}}
@if(method_exists($productos, 'links') && $productos->hasPages())
  <div class="mt-6">
    {{ $productos->appends(['q' => $q ?? ''])->links() }}
  </div>
@endif