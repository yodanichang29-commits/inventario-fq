@extends('layouts.app-papel')
@section('title','Alertas de Stock • Papel FQ')

@section('content')
<div class="space-y-4 p-4">
  {{-- Alerta informativa --}}
  @if($productos->total() > 0)
    <div class="bg-gradient-to-r from-rose-50 via-orange-50 to-rose-50 border-l-4 border-rose-500 rounded-2xl p-4 shadow-md">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-rose-500 flex items-center justify-center flex-shrink-0 shadow-lg animate-pulse">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
          </svg>
        </div>
        <div class="flex-1">
          <h3 class="font-black text-rose-800 text-lg">⚠️ {{ $productos->total() }} {{ Str::plural('producto', $productos->total()) }} con stock bajo</h3>
          <p class="text-rose-600 font-semibold">Revisa y repón el inventario cuando sea necesario</p>
        </div>
      </div>
    </div>
  @endif

  {{-- Buscador --}}
  <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-4">
    <form method="GET" action="{{ route('papel.bajo') }}" onsubmit="return false;">
      <div class="relative">
        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>
        <input id="buscadorBajo" name="q" value="{{ $q ?? '' }}" type="text"
               placeholder="Buscar por nombre, código o proveedor... (búsqueda automática)"
               class="w-full pl-12 pr-12 py-3 border-2 border-slate-200 rounded-xl focus:border-rose-500 focus:ring-4 focus:ring-rose-100 transition-all outline-none text-base" />
        <div id="spinner-bajo" class="absolute right-4 top-1/2 -translate-y-1/2 hidden">
          <svg class="animate-spin h-5 w-5 text-rose-500" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
        </div>
      </div>
    </form>
  </div>

  {{-- Lista de productos --}}
  <div id="zona-bajo">
    @include('papel.partials.bajo-lista', ['productos' => $productos, 'q' => $q ?? ''])
  </div>
</div>

{{-- Modal de movimientos --}}
@include('papel.partials.dialog-mov')
@endsection

@push('scripts')
<script>
(function(){
  // === BÚSQUEDA EN TIEMPO REAL ===
  const input = document.getElementById('buscadorBajo');
  const zona = document.getElementById('zona-bajo');
  const spinner = document.getElementById('spinner-bajo');
  
  let timer = null;
  
  function debounce(fn, ms = 600) {
    clearTimeout(timer);
    timer = setTimeout(fn, ms);
  }
  
  async function buscarBajoStock() {
    const q = input.value.trim();
    const url = `{{ route('papel.bajo.buscar') }}?q=${encodeURIComponent(q)}`;
    
    spinner.classList.remove('hidden');
    zona.style.opacity = '0.6';
    
    try {
      const resp = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      
      if (!resp.ok) throw new Error('Error en búsqueda');
      
      const html = await resp.text();
      zona.innerHTML = html;
      
      const newUrl = q ? `?q=${encodeURIComponent(q)}` : '{{ route('papel.bajo') }}';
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
  
  input.addEventListener('input', () => debounce(buscarBajoStock, 600));

  // === MODAL DE MOVIMIENTOS ===
  const dlgMov = document.getElementById('dlg-mov');
  const frmMov = dlgMov ? dlgMov.querySelector('form') : null;
  const inpCant = document.getElementById('mov_cantidad');
  const inpNvo = document.getElementById('mov_nuevo');

  window.openMov = function(tipo, id, nombre, stockActual = 0) {
    if (!dlgMov || !frmMov) return;
    
    frmMov.reset();
    
    document.getElementById('mov_tipo').value = tipo;
    document.getElementById('mov_producto_id').value = id;
    document.getElementById('mov_titulo').textContent = tipo.toUpperCase() + ' • ' + nombre;
    
    const esAjuste = (tipo === 'ajuste');
    
    // Mostrar/ocultar campos según tipo
    const campoCantidad = document.getElementById('campo_cantidad');
    const campoNuevo = document.getElementById('campo_nuevo');
    const campoStockActual = document.getElementById('campo_stock_actual');
    
    if (campoCantidad) {
      campoCantidad.classList.toggle('hidden', esAjuste);
    }
    if (campoNuevo) {
      campoNuevo.classList.toggle('hidden', !esAjuste);
    }
    if (campoStockActual) {
      campoStockActual.classList.toggle('hidden', !esAjuste);
      if (esAjuste) {
        document.getElementById('stock_actual_valor').innerHTML = 
          Number(stockActual).toFixed(0) + ' <span class="text-lg font-normal text-indigo-600">cajas</span>';
      }
    }
    
    if (inpCant) {
      inpCant.disabled = esAjuste;
    }
    
    if (inpNvo) {
      inpNvo.disabled = !esAjuste;
      if (esAjuste) {
        inpNvo.value = Number(stockActual).toFixed(0);
      }
    }
    
    dlgMov.showModal();
  };

  if (dlgMov) {
    dlgMov.addEventListener('close', () => {
      if (frmMov) frmMov.reset();
      if (inpCant) inpCant.value = '';
      if (inpNvo) inpNvo.value = '';
    });
  }
})();
</script>
@endpush