@extends('layouts.app-papel')
@section('title','Historial de Movimientos • Papel FQ')

@section('content')
<div class="space-y-4 p-4">
  {{-- Buscador con diseño moderno --}}
  <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-4">
    <form method="GET" action="{{ route('papel.movimientos') }}" onsubmit="return false;">
      <div class="relative">
        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>
        <input id="buscadorMov" name="q" value="{{ $q ?? '' }}" type="text"
               placeholder="Buscar por producto, código, tipo o motivo... (búsqueda automática)"
               class="w-full pl-12 pr-12 py-3 border-2 border-slate-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none text-base" />
        <div id="spinner-mov" class="absolute right-4 top-1/2 -translate-y-1/2 hidden">
          <svg class="animate-spin h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
        </div>
      </div>
    </form>
  </div>

  {{-- Filtros visuales por tipo --}}
  <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-4">
    <p class="text-sm font-bold text-slate-600 mb-3 uppercase tracking-wide">🔍 Filtrar por tipo:</p>
    <div class="grid grid-cols-4 gap-2">
      <button onclick="filtrarTipo('todos')" 
              data-filtro="todos"
              class="filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 bg-gradient-to-r from-slate-600 to-slate-700 text-white shadow-md">
        Todos
      </button>
      <button onclick="filtrarTipo('entrada')" 
              data-filtro="entrada"
              class="filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-emerald-300 text-emerald-700 hover:bg-emerald-50">
        ✅ Entradas
      </button>
      <button onclick="filtrarTipo('salida')" 
              data-filtro="salida"
              class="filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-amber-300 text-amber-700 hover:bg-amber-50">
        ⬇️ Salidas
      </button>
      <button onclick="filtrarTipo('ajuste')" 
              data-filtro="ajuste"
              class="filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-indigo-300 text-indigo-700 hover:bg-indigo-50">
        ⚙️ Ajustes
      </button>
    </div>
  </div>

  {{-- Lista de movimientos --}}
  <div id="zona-mov">
    @include('papel.partials.mov-lista', ['movs' => $movs, 'q' => $q ?? ''])
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const input = document.getElementById('buscadorMov');
  const zona = document.getElementById('zona-mov');
  const spinner = document.getElementById('spinner-mov');
  
  let timer = null;
  let filtroActivo = 'todos';
  
  function debounce(fn, ms = 600) {
    clearTimeout(timer);
    timer = setTimeout(fn, ms);
  }
  
  // Función para filtrar por tipo
  window.filtrarTipo = function(tipo) {
    filtroActivo = tipo;
    
    // Actualizar botones
    document.querySelectorAll('.filtro-btn').forEach(btn => {
      const esTipo = btn.dataset.filtro === tipo;
      
      if (esTipo) {
        // Botón activo
        if (tipo === 'todos') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 bg-gradient-to-r from-slate-600 to-slate-700 text-white shadow-md';
        } else if (tipo === 'entrada') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white shadow-md';
        } else if (tipo === 'salida') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-md';
        } else if (tipo === 'ajuste') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white shadow-md';
        }
      } else {
        // Botón inactivo
        if (btn.dataset.filtro === 'entrada') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-emerald-300 text-emerald-700 hover:bg-emerald-50';
        } else if (btn.dataset.filtro === 'salida') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-amber-300 text-amber-700 hover:bg-amber-50';
        } else if (btn.dataset.filtro === 'ajuste') {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-indigo-300 text-indigo-700 hover:bg-indigo-50';
        } else {
          btn.className = 'filtro-btn py-3 px-4 rounded-xl font-bold text-sm transition-all active:scale-95 border-2 border-slate-300 text-slate-700 hover:bg-slate-50';
        }
      }
    });
    
    // Filtrar movimientos visualmente
    const movimientos = zona.querySelectorAll('article');
    movimientos.forEach(mov => {
      const tipoMov = mov.dataset.tipo;
      if (tipo === 'todos' || tipoMov === tipo) {
        mov.style.display = 'block';
      } else {
        mov.style.display = 'none';
      }
    });
  };
  
  async function buscarMovimientos() {
    const q = input.value.trim();
    const url = `{{ route('papel.mov.buscar') }}?q=${encodeURIComponent(q)}`;
    
    spinner.classList.remove('hidden');
    zona.style.opacity = '0.6';
    
    try {
      const resp = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      
      if (!resp.ok) throw new Error('Error en búsqueda');
      
      const html = await resp.text();
      zona.innerHTML = html;
      
      // Reaplicar filtro después de buscar
      if (filtroActivo !== 'todos') {
        filtrarTipo(filtroActivo);
      }
      
      const newUrl = q ? `?q=${encodeURIComponent(q)}` : '{{ route('papel.movimientos') }}';
      history.replaceState({}, '', newUrl);
      
      // Reenganchar paginación
      zona.querySelectorAll('.pagination a, nav[role="navigation"] a').forEach(link => {
        link.addEventListener('click', async (e) => {
          e.preventDefault();
          const href = link.getAttribute('href');
          if (!href) return;
          
          const pageUrl = new URL(href, window.location.origin);
          pageUrl.searchParams.set('q', q);
          
          spinner.classList.remove('hidden');
          zona.style.opacity = '0.6';
          
          try {
            const resp = await fetch(pageUrl.pathname + pageUrl.search, {
              headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            zona.innerHTML = await resp.text();
            
            // Reaplicar filtro
            if (filtroActivo !== 'todos') {
              filtrarTipo(filtroActivo);
            }
            
            history.replaceState({}, '', pageUrl.pathname + pageUrl.search);
          } catch (err) {
            console.error('Error paginación:', err);
          } finally {
            spinner.classList.add('hidden');
            zona.style.opacity = '1';
          }
        });
      });
      
    } catch (error) {
      console.error('Error búsqueda:', error);
      zona.innerHTML = '<div class="text-center py-8 text-rose-500">⚠️ Error al buscar</div>';
    } finally {
      spinner.classList.add('hidden');
      zona.style.opacity = '1';
    }
  }
  
  input.addEventListener('input', () => debounce(buscarMovimientos, 600));
})();
</script>
@endpush