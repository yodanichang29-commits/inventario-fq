<div class="space-y-3 pb-20">
  @forelse($movs as $m)
    <article data-tipo="{{ $m->tipo }}" class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 border border-slate-100 overflow-hidden">
      {{-- Barra lateral de color según tipo --}}
      <div class="flex">
        <div class="w-2 {{ $m->tipo === 'entrada' ? 'bg-gradient-to-b from-emerald-400 to-emerald-600' : ($m->tipo === 'salida' ? 'bg-gradient-to-b from-amber-400 to-amber-600' : 'bg-gradient-to-b from-indigo-400 to-indigo-600') }}"></div>
        
        <div class="flex-1 p-4">
          {{-- Header con badge de tipo --}}
          <div class="flex items-start justify-between gap-3 mb-3">
            <div class="flex-1">
              <div class="flex items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-bold text-sm text-white shadow-md
                  {{ $m->tipo === 'entrada' ? 'bg-gradient-to-r from-emerald-500 to-emerald-600' : ($m->tipo === 'salida' ? 'bg-gradient-to-r from-amber-500 to-amber-600' : 'bg-gradient-to-r from-indigo-500 to-indigo-600') }}">
                  @if($m->tipo === 'entrada')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                  @elseif($m->tipo === 'salida')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                    </svg>
                  @else
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                  @endif
                  {{ strtoupper($m->tipo) }}
                </span>
                
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                  {{ $m->created_at->timezone(config('app.timezone'))->format('d/m/Y') }}
                </span>
                
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                  {{ $m->created_at->timezone(config('app.timezone'))->format('h:i A') }}
                </span>
              </div>
              
              <h3 class="font-bold text-lg text-slate-800 mb-1">{{ $m->producto->nombre }}</h3>
              <p class="text-sm text-slate-500">
                Código: <span class="font-mono font-semibold">{{ $m->producto->codigo }}</span>
              </p>
            </div>
            
            {{-- Cantidad destacada --}}
            <div class="text-right">
              <div class="text-3xl font-black 
                {{ $m->tipo === 'entrada' ? 'text-emerald-600' : ($m->tipo === 'salida' ? 'text-amber-600' : 'text-indigo-600') }}">
                {{ $m->tipo === 'salida' ? '-' : ($m->tipo === 'entrada' ? '+' : '=') }}{{ number_format($m->cantidad_kg, 1) }}
              </div>
              <div class="text-sm font-semibold text-slate-500">kilogramos</div>
            </div>
          </div>
          
          {{-- Información adicional --}}
          <div class="grid grid-cols-2 gap-3 text-sm">
            @if($m->usuario)
              <div class="bg-slate-50 rounded-xl p-3">
                <p class="text-slate-500 text-xs font-semibold mb-1 uppercase tracking-wide">Usuario</p>
                <p class="font-bold text-slate-800 truncate">{{ $m->usuario }}</p>
              </div>
            @endif
            
            @if($m->motivo)
              <div class="bg-amber-50 rounded-xl p-3 {{ $m->usuario ? '' : 'col-span-2' }}">
                <p class="text-amber-700 text-xs font-semibold mb-1 uppercase tracking-wide flex items-center gap-1">
                  <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                  </svg>
                  Motivo
                </p>
                <p class="font-semibold text-slate-800">{{ $m->motivo }}</p>
              </div>
            @endif
          </div>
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
      <p class="text-slate-600 text-xl font-bold mb-2">No hay movimientos</p>
      <p class="text-slate-400">Los movimientos de entrada/salida aparecerán aquí</p>
    </div>
  @endforelse
</div>

{{-- Paginación --}}
@if(method_exists($movs, 'links') && $movs->hasPages())
  <div class="mt-6 pb-20">
    {{ $movs->links() }}
  </div>
@endif