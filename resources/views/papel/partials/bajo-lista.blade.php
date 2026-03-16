@forelse($productos as $p)
  <article class="bg-white rounded-2xl border-l-4 border-rose-500 shadow-md hover:shadow-lg transition-all p-4 mb-4">
    {{-- Header con nombre y badges --}}
    <div class="mb-4">
      <h3 class="text-2xl font-black text-slate-900 mb-3">{{ $p->nombre }}</h3>
      <div class="flex items-center gap-2 flex-wrap">
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-sm font-mono font-semibold">
          📦 {{ $p->codigo }}
        </span>
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-rose-100 text-rose-700 text-sm font-semibold">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
          </svg>
          Stock Bajo
        </span>
      </div>
    </div>

    {{-- Grid de información --}}
    <div class="grid grid-cols-2 gap-4 mb-4">
      <div class="bg-slate-50 rounded-xl p-3">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Proveedor</p>
        <p class="font-bold text-slate-900">{{ $p->proveedor ?? '—' }}</p>
      </div>
      <div class="bg-slate-50 rounded-xl p-3">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Ubicación</p>
        <p class="font-bold text-slate-900">{{ $p->ubicacion ?? '—' }}</p>
      </div>
    </div>

    {{-- Caja de stock destacada --}}
    <div class="bg-gradient-to-br from-rose-50 via-orange-50 to-rose-50 border-2 border-rose-200 rounded-2xl p-4 mb-4">
      <div class="flex items-center justify-between mb-3">
        <div>
          <p class="text-xs font-bold text-rose-600 uppercase tracking-wide mb-2 flex items-center gap-1">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            Stock Actual
          </p>
          <p class="text-4xl font-black text-rose-700">
            {{ number_format($p->stock_cajas) }}
            <span class="text-lg font-normal text-rose-600">cajas</span>
          </p>
        </div>
        
        <div class="text-right">
          <p class="text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Mínimo Requerido</p>
          <p class="text-3xl font-black text-slate-800">
            {{ number_format($p->stock_min_cajas) }}
            <span class="text-base font-normal text-slate-600">cajas</span>
          </p>
        </div>
      </div>
      
      {{-- Indicador de déficit --}}
      @php
        $deficit = $p->stock_min_cajas - $p->stock_cajas;
      @endphp
      @if($deficit > 0)
        <div class="flex items-center gap-2 text-rose-700 font-bold">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
          </svg>
          <span class="text-sm">Déficit: {{ number_format($deficit) }} cajas</span>
        </div>
      @endif
    </div>

    {{-- Botones de acción --}}
    <div class="grid grid-cols-3 gap-3">
      <button onclick="openMov('entrada', {{ $p->id }}, '{{ addslashes($p->nombre) }}')"
              class="py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold shadow-lg hover:shadow-xl hover:from-emerald-600 hover:to-emerald-700 transition-all active:scale-95 flex flex-col items-center justify-center gap-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        <span class="text-sm">Entrada</span>
      </button>

      <button onclick="openMov('salida', {{ $p->id }}, '{{ addslashes($p->nombre) }}')"
              class="py-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold shadow-lg hover:shadow-xl hover:from-amber-600 hover:to-amber-700 transition-all active:scale-95 flex flex-col items-center justify-center gap-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
        </svg>
        <span class="text-sm">Salida</span>
      </button>

      <button onclick="openMov('ajuste', {{ $p->id }}, '{{ addslashes($p->nombre) }}', {{ $p->stock_cajas }})"
              class="py-4 rounded-xl border-2 border-indigo-300 bg-white text-indigo-700 font-bold hover:bg-indigo-50 transition-all active:scale-95 flex flex-col items-center justify-center gap-2 shadow-md hover:shadow-lg">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
        </svg>
        <span class="text-sm">Ajustar</span>
      </button>
    </div>
  </article>
@empty
  <div class="text-center py-16 bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl border-2 border-dashed border-emerald-300">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-200 mb-4">
      <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
    </div>
    <p class="text-emerald-700 text-xl font-bold mb-2">¡Excelente! No hay productos con stock bajo</p>
    <p class="text-emerald-600">Todo el inventario está en niveles óptimos</p>
  </div>
@endforelse

<div class="pt-4">
  {{ $productos->links() }}
</div>