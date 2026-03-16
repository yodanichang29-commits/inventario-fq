@forelse($productos as $p)
  <article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 border-l-4 border-rose-500 p-4 mb-4">
    {{-- Header del producto --}}
    <div class="flex items-start justify-between gap-3 mb-3">
      <div class="flex-1 min-w-0">
        <h3 class="font-bold text-xl text-slate-800 truncate mb-2">{{ $p->nombre }}</h3>
        <div class="flex items-center gap-2 flex-wrap">
          <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gradient-to-r from-slate-100 to-slate-200 text-slate-700 text-sm font-mono font-semibold">
            📦 {{ $p->codigo }}
          </span>
          <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-gradient-to-r from-rose-100 to-rose-200 text-rose-700 text-sm font-semibold animate-pulse">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            Stock Bajo
          </span>
        </div>
      </div>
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

    {{-- Stock destacado con alerta --}}
    <div class="bg-gradient-to-br from-rose-50 via-orange-50 to-rose-50 rounded-2xl p-4 mb-4 border-2 border-rose-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-rose-600 text-xs font-bold mb-2 uppercase tracking-wide">⚠️ Stock Actual</p>
          <p class="text-4xl font-black text-rose-700">
            {{ number_format($p->stock_kg, 1) }} 
            <span class="text-lg font-normal text-rose-500">kg</span>
          </p>
        </div>
        <div class="text-right">
          <p class="text-slate-500 text-xs font-bold mb-2 uppercase tracking-wide">Mínimo Requerido</p>
          <p class="text-3xl font-black text-slate-700">
            {{ number_format($p->stock_min_kg, 1) }} 
            <span class="text-sm font-normal text-slate-500">kg</span>
          </p>
        </div>
      </div>
      <div class="mt-3 pt-3 border-t border-rose-200">
        <p class="text-sm font-bold text-rose-700">
          📉 Déficit: {{ number_format($p->stock_min_kg - $p->stock_kg, 1) }} kg
        </p>
      </div>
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

      <button onclick="openMov('ajuste', {{ $p->id }}, '{{ addslashes($p->nombre) }}', {{ $p->stock_kg }})"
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
    <p class="text-emerald-800 text-xl font-bold mb-2">✅ ¡Todo en orden!</p>
    <p class="text-emerald-600">No hay productos con stock bajo</p>
  </div>
@endforelse

{{-- Paginación --}}
@if(method_exists($productos, 'links') && $productos->hasPages())
  <div class="mt-6 pb-20">
    {{ $productos->links() }}
  </div>
@endif