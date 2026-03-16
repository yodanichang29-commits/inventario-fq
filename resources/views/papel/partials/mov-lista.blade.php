@forelse($movs as $m)
  <article class="bg-white rounded-2xl border-l-4 shadow-md hover:shadow-lg transition-all p-4 mb-4
    {{ $m->tipo==='entrada' ? 'border-emerald-500' : ($m->tipo==='salida' ? 'border-amber-500' : 'border-indigo-500') }}"
    data-tipo="{{ $m->tipo }}">
    
    <div class="flex items-start justify-between gap-4 mb-4">
      {{-- Badge y fecha --}}
      <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg text-white text-xs font-bold uppercase tracking-wide
          {{ $m->tipo==='entrada' ? 'bg-emerald-600' : ($m->tipo==='salida' ? 'bg-amber-600' : 'bg-indigo-600') }}">
          @if($m->tipo === 'entrada')
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/>
            </svg>
          @elseif($m->tipo === 'salida')
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/>
            </svg>
          @else
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
          @endif
          {{ $m->tipo }}
        </span>
        
        <span class="text-sm text-slate-600 font-medium">
          {{ $m->created_at->timezone(config('app.timezone'))->format('d/m/Y') }}
        </span>
        
        <span class="text-sm text-slate-500">
          {{ $m->created_at->timezone(config('app.timezone'))->format('h:i A') }}
        </span>
      </div>
      
      {{-- Cantidad --}}
      <div class="text-right">
        <span class="text-3xl font-black
          {{ $m->tipo==='entrada' ? 'text-emerald-600' : ($m->tipo==='salida' ? 'text-amber-600' : 'text-indigo-600') }}">
          {{ $m->tipo==='salida' ? '-' : '' }}{{ number_format($m->cantidad_cajas, 1) }}
        </span>
        <span class="text-sm text-slate-500 ml-1">cajas</span>
      </div>
    </div>
    
    {{-- Nombre del producto --}}
    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $m->producto->nombre }}</h3>
    
    <p class="text-sm text-slate-600 mb-4">
      Código: <span class="font-semibold text-slate-800">{{ $m->producto->codigo }}</span>
    </p>
    
    {{-- Información adicional en grid --}}
    <div class="grid grid-cols-2 gap-4">
      {{-- Usuario --}}
      <div class="bg-slate-50 rounded-xl p-3">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1 flex items-center gap-1">
          <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
          </svg>
          Usuario
        </p>
        <p class="font-bold text-slate-800">{{ $m->usuario ?? '—' }}</p>
      </div>
      
      {{-- Motivo --}}
      <div class="bg-amber-50 rounded-xl p-3">
        <p class="text-xs font-bold text-amber-600 uppercase tracking-wide mb-1 flex items-center gap-1">
          <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
          </svg>
          Motivo
        </p>
        <p class="font-bold text-slate-800">{{ $m->motivo ?? '—' }}</p>
      </div>
    </div>
  </article>
@empty
  <div class="text-center py-16 bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl border-2 border-dashed border-slate-300">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-200 mb-4">
      <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
      </svg>
    </div>
    <p class="text-slate-600 text-xl font-bold mb-2">Sin movimientos</p>
    <p class="text-slate-400">No hay movimientos registrados aún</p>
  </div>
@endforelse

{{-- Paginación --}}
@if(method_exists($movs, 'links') && $movs->hasPages())
  <div class="mt-6">
    {{ $movs->appends(['q' => $q ?? ''])->links() }}
  </div>
@endif