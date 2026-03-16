@extends('layouts.app-papel')

@section('title', 'Inventario Papel & Toallas • FQ')

@section('content')
  <!-- Buscador con búsqueda en tiempo real -->
  <section class="p-4 space-y-3">
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-4">
      <form method="GET" action="{{ route('papel.index') }}" onsubmit="return false;">
        <div class="relative">
          <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input id="buscador" name="q" value="{{ $q }}" type="text"
                 placeholder="Buscar por nombre, código o proveedor... (búsqueda automática)"
                 class="w-full pl-12 pr-12 py-3 border-2 border-slate-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all outline-none text-base" />
          <div id="spinner-busqueda" class="absolute right-4 top-1/2 -translate-y-1/2 hidden">
            <svg class="animate-spin h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
        </div>
      </form>
    </div>

    <button type="button"
            onclick="openNew()"
            class="w-full py-4 rounded-2xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold text-lg shadow-lg hover:shadow-xl hover:from-emerald-600 hover:to-emerald-700 transition-all active:scale-95 flex items-center justify-center gap-3">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
      </svg>
      Agregar Nuevo Producto
    </button>
  </section>

  <!-- Lista de productos -->
  <main class="p-4 pb-28 space-y-3">
    <div id="zona-lista">
      @include('papel.partials.lista', ['productos' => $productos, 'q' => $q ?? ''])
    </div>
  </main>

  {{-- Diálogos reutilizables --}}
  @include('papel.partials.dialog-prod')
  @include('papel.partials.dialog-mov')
@endsection

@push('scripts')
<script>
(function(){
  // === BÚSQUEDA EN TIEMPO REAL CON DEBOUNCE ===
  const input = document.getElementById('buscador');
  const zona = document.getElementById('zona-lista');
  const spinner = document.getElementById('spinner-busqueda');
  
  let timer = null;
  
  function debounce(fn, ms = 600) {
    clearTimeout(timer);
    timer = setTimeout(fn, ms);
  }
  
  async function buscarEnTiempoReal() {
    const q = input.value.trim();
    const url = `{{ route('papel.buscar') }}?q=${encodeURIComponent(q)}`;
    
    // Mostrar spinner
    spinner.classList.remove('hidden');
    zona.style.opacity = '0.6';
    
    try {
      const resp = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      
      if (!resp.ok) throw new Error('Error en búsqueda');
      
      const html = await resp.text();
      zona.innerHTML = html;
      
      // Actualizar URL
      const newUrl = q ? `?q=${encodeURIComponent(q)}` : '{{ route('papel.index') }}';
      history.replaceState({}, '', newUrl);
      
      // Reenganchar paginación AJAX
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
  
  // Activar búsqueda en tiempo real (espera 600ms después de dejar de escribir)
  input.addEventListener('input', () => debounce(buscarEnTiempoReal, 600));

  // === MODAL DE PRODUCTO ===
  const dlgProd = document.getElementById('dlg-prod');
  const frmProd = dlgProd ? dlgProd.querySelector('form') : null;

  window.openNew = function() {
    if (!dlgProd || !frmProd) return;
    frmProd.reset();
    document.getElementById('prod_id').value = '';
    document.getElementById('prod_titulo').textContent = 'Nuevo Producto';
    const btnEliminar = document.getElementById('btn_eliminar');
    if (btnEliminar) btnEliminar.classList.add('hidden');
    dlgProd.showModal();
  };

  window.openEdit = function(btn) {
    if (!dlgProd || !frmProd) return;
    const data = btn.dataset;
    
    document.getElementById('prod_id').value = data.id || '';
    document.getElementById('prod_codigo').value = data.codigo || '';
    document.getElementById('prod_nombre').value = data.nombre || '';
    document.getElementById('prod_proveedor').value = data.proveedor || '';
    document.getElementById('prod_categoria').value = data.categoria || '';
    document.getElementById('prod_stock_min').value = data.stock_min_cajas || '';
    document.getElementById('prod_precio').value = data.precio_caja || '';
    document.getElementById('prod_ubicacion').value = data.ubicacion || '';
    document.getElementById('prod_notas').value = data.notas || '';
    
    document.getElementById('prod_titulo').textContent = 'Editar Producto';
    const btnEliminar = document.getElementById('btn_eliminar');
    if (btnEliminar) btnEliminar.classList.remove('hidden');
    
    dlgProd.showModal();
  };

  if (dlgProd) {
    dlgProd.addEventListener('close', () => {
      if (frmProd) frmProd.reset();
    });
  }

  // === MODAL DE MOVIMIENTOS ===
  const dlgMov  = document.getElementById('dlg-mov');
  const frmMov  = dlgMov ? dlgMov.querySelector('form') : null;
  const inpCant = document.getElementById('mov_cantidad');
  const inpNvo  = document.getElementById('mov_nuevo');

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