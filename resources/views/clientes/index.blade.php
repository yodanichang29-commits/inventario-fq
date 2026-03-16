@extends('layouts.app-clientes')
@section('title','Clientes • FQ')

@section('content')
<section class="p-3 space-y-2">
  <form class="flex gap-2" onsubmit="return false;">
    <input id="buscadorClientes" name="q" value="{{ $q ?? '' }}" type="text"
           placeholder="Buscar por NOMBRE o preferencias..."
           class="flex-1 border rounded-xl px-3 py-2" />
    <button id="btnBuscarClientes" type="button" class="px-4 py-2 rounded-xl bg-blue-600 text-white">Buscar</button>
  </form>

  <button type="button"
          onclick="document.getElementById('dlg-cliente').showModal()"
          class="w-full py-3 rounded-xl bg-emerald-600 text-white">
    + Agregar Cliente
  </button>
</section>

<main class="p-3 pb-28 space-y-2">
  <div id="zona-clientes">
    @include('clientes.partials.lista-cards', ['clientes' => $clientes, 'q' => $q ?? ''])
  </div>
</main>

@include('clientes.partials.dialog-cliente')
@endsection

@push('scripts')
<script>
(function(){
  const input = document.getElementById('buscadorClientes');
  const btn   = document.getElementById('btnBuscarClientes');
  const zona  = document.getElementById('zona-clientes');

  let timer = null;
  function debounce(fn, ms=300){
    clearTimeout(timer);
    timer = setTimeout(fn, ms);
  }

  async function cargar(url){
    zona.classList.add('opacity-60');
    try {
      const resp = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const html = await resp.text();
      zona.innerHTML = html;

      zona.querySelectorAll('.pagination a, nav[role="navigation"] a').forEach(a=>{
        a.addEventListener('click', (e)=>{
          e.preventDefault();
          const href = a.getAttribute('href');
          if (!href) return;
          const u = new URL(href, window.location.origin);
          u.searchParams.set('q', input.value || '');
          cargar(u.pathname + u.search);
          history.replaceState({}, '', '?q=' + encodeURIComponent(input.value || ''));
        });
      });

    } finally {
      zona.classList.remove('opacity-60');
    }
  }

  function buscarAhora(){
    const q = input.value || '';
    const url = `{{ route('clientes.buscar') }}?q=${encodeURIComponent(q)}`;
    cargar(url);
    history.replaceState({}, '', '?q=' + encodeURIComponent(q));
  }

  input.addEventListener('input', ()=> debounce(buscarAhora, 300));
  btn.addEventListener('click', buscarAhora);

  // Modal editar cliente
  const dlgCliente = document.getElementById('dlg-cliente');
  const frmCliente = dlgCliente.querySelector('form');

  window.openEditCliente = function(btn) {
    frmCliente.reset();
    document.getElementById('cliente_id').value = btn.dataset.id || '';
    document.getElementById('cliente_nombre').value = btn.dataset.nombre || '';
    document.getElementById('cliente_notas').value = btn.dataset.notas || '';
    document.getElementById('cliente_titulo').textContent = btn.dataset.id ? 'Editar Cliente' : 'Nuevo Cliente';
    dlgCliente.showModal();
  };

  dlgCliente.addEventListener('close', () => {
    frmCliente.reset();
  });
})();
</script>
@endpush