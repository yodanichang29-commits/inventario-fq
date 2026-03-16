@forelse($clientes as $c)
  <article class="bg-gradient-to-br from-white to-purple-50 rounded-2xl border-2 border-purple-100 p-6 hover:shadow-2xl hover:border-purple-300 transition-all duration-300 hover:-translate-y-1">
    
    {{-- Header del cliente --}}
    <div class="flex items-center gap-4 mb-5">
      <div class="w-16 h-16 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
        {{ strtoupper(substr($c->nombre, 0, 1)) }}
      </div>
      <div class="flex-1">
        <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $c->nombre }}</h3>
        <p class="text-sm text-slate-500 flex items-center gap-1.5">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
          </svg>
          Cliente activo
        </p>
      </div>
      <button
        type="button"
        class="px-5 py-2.5 rounded-xl bg-white border-2 border-purple-200 text-purple-700 hover:bg-purple-50 hover:border-purple-400 transition-all duration-200 font-medium shadow-sm hover:shadow-md"
        onclick="openEditCliente(this)"
        data-id="{{ $c->id }}"
        data-nombre="{{ $c->nombre }}"
        data-notas="{{ $c->notas }}"
      >
        ✏️ Editar
      </button>
    </div>

    {{-- Preferencias --}}
    @if($c->notas)
      <div class="relative">
        <div class="absolute -left-1 top-0 bottom-0 w-1.5 bg-gradient-to-b from-purple-500 to-pink-500 rounded-full"></div>
        <div class="bg-white/80 backdrop-blur rounded-xl p-5 border border-purple-200 shadow-sm">
          <div class="flex items-center gap-2.5 text-base font-bold text-purple-700 mb-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
            <span>Preferencias del Cliente</span>
          </div>
          <div class="text-base text-slate-700 whitespace-pre-line leading-relaxed pl-2">{{ $c->notas }}</div>
        </div>
      </div>
    @else
      <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl p-8 text-center">
        <div class="text-slate-300 text-5xl mb-3">📋</div>
        <p class="text-base text-slate-400 font-medium">Sin preferencias registradas</p>
        <p class="text-sm text-slate-400 mt-1">Haz clic en "Editar" para agregar preferencias</p>
      </div>
    @endif

    {{-- Footer con fecha --}}
    <div class="mt-5 pt-4 border-t border-purple-100 flex items-center justify-between text-sm text-slate-500">
      <div class="flex items-center gap-2">
        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>Actualizado: {{ $c->updated_at->timezone(config('app.timezone'))->format('d/m/Y h:i A') }}</span>
      </div>
      <div class="px-3.5 py-1.5 rounded-full bg-purple-100 text-purple-700 font-semibold">
        ID: #{{ $c->id }}
      </div>
    </div>
  </article>
@empty
  <div class="text-center py-24">
    <div class="inline-block p-8 rounded-full bg-gradient-to-br from-purple-100 to-pink-100 mb-5">
      <svg class="w-20 h-20 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
      </svg>
    </div>
    <h3 class="text-3xl font-bold text-slate-700 mb-3">No hay clientes registrados</h3>
    <p class="text-lg text-slate-500 mb-8">Comienza agregando tu primer cliente usando el botón verde de arriba</p>
    <div class="inline-flex items-center gap-2.5 px-5 py-3 rounded-lg bg-purple-50 text-purple-600">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      Tip: Guarda las preferencias de etiquetas, empaques y más
    </div>
  </div>
@endforelse

@if(method_exists($clientes, 'links'))
  <div class="pt-2">
    {{ $clientes->appends(['q' => $q ?? ''])->links() }}
  </div>
@endif