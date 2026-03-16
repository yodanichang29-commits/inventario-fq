{{-- Modal de Producto --}}
<dialog id="dlg-prod" class="rounded-xl p-0 w-11/12 max-w-md">
  <form method="POST" action="{{ route('inv.producto.guardar') }}" class="p-4 space-y-2">
    @csrf
    <input type="hidden" name="id" id="prod_id">

    <div class="font-semibold text-lg" id="prod_titulo">Nuevo/Editar producto</div>

    <div class="grid grid-cols-2 gap-2">
      <input name="codigo"    id="prod_codigo"    class="border rounded-xl px-3 py-2" placeholder="Código" required>
      <input name="nombre"    id="prod_nombre"    class="border rounded-xl px-3 py-2" placeholder="Nombre" required>
      <input name="proveedor" id="prod_proveedor" class="border rounded-xl px-3 py-2" placeholder="Proveedor">
      <input name="categoria" id="prod_categoria" class="border rounded-xl px-3 py-2" placeholder="Categoría">
      <input name="stock_min_kg" type="number" step="0.1" id="prod_stock_min" class="border rounded-xl px-3 py-2" placeholder="Stock mínimo (kg)">
      <input name="precio_kg"    type="number" step="0.01" id="prod_precio"    class="border rounded-xl px-3 py-2" placeholder="Precio/kg">
      <input name="ubicacion"    id="prod_ubicacion" class="border rounded-xl px-3 py-2" placeholder="Ubicación">
    </div>

    <textarea name="notas" id="prod_notas" class="border rounded-xl px-3 py-2 w-full" placeholder="Notas"></textarea>

    <div class="flex gap-2">
      <button type="submit" class="flex-1 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
        Guardar
      </button>
      <button type="button" onclick="document.getElementById('dlg-prod').close()" class="flex-1 py-3 rounded-xl border border-slate-300 hover:bg-slate-50 transition">
        Cancelar
      </button>
    </div>

    {{-- Botón ELIMINAR (solo visible al editar) --}}
    <button type="button" 
            id="btn_eliminar" 
            onclick="confirmarEliminar()"
            class="hidden w-full py-2 rounded-xl bg-rose-500 text-white text-sm font-semibold hover:bg-rose-600 transition">
      🗑️ Eliminar Producto
    </button>
  </form>
</dialog>

{{-- Modal de Confirmación para Eliminar --}}
<dialog id="dlg-confirmar-eliminar" class="rounded-xl p-0 w-11/12 max-w-sm">
  <div class="p-6">
    <div class="flex items-center gap-3 mb-4">
      <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center flex-shrink-0">
        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
      </div>
      <div>
        <h3 class="font-bold text-lg text-slate-800">¿Eliminar producto?</h3>
        <p class="text-sm text-slate-600">Esta acción no se puede deshacer</p>
      </div>
    </div>

    <div class="bg-amber-50 border-l-4 border-amber-500 p-3 mb-4 text-sm text-amber-800">
      <strong>⚠️ Advertencia:</strong> Si el producto tiene movimientos registrados, también se eliminarán del historial.
    </div>

    <div class="flex gap-3">
      <button type="button" 
              onclick="ejecutarEliminar()"
              class="flex-1 py-3 rounded-xl bg-rose-500 text-white font-semibold hover:bg-rose-600 transition">
        Sí, eliminar
      </button>
      <button type="button" 
              onclick="document.getElementById('dlg-confirmar-eliminar').close()"
              class="flex-1 py-3 rounded-xl border-2 border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
        Cancelar
      </button>
    </div>
  </div>
</dialog>

<script>
function confirmarEliminar() {
  const id = document.getElementById('prod_id').value;
  if (id) {
    document.getElementById('dlg-confirmar-eliminar').showModal();
  }
}

function ejecutarEliminar() {
  const id = document.getElementById('prod_id').value;
  if (!id) return;
  
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '{{ route("inv.producto.eliminar") }}';
  
  const csrfInput = document.createElement('input');
  csrfInput.type = 'hidden';
  csrfInput.name = '_token';
  csrfInput.value = '{{ csrf_token() }}';
  
  const idInput = document.createElement('input');
  idInput.type = 'hidden';
  idInput.name = 'id';
  idInput.value = id;
  
  form.appendChild(csrfInput);
  form.appendChild(idInput);
  document.body.appendChild(form);
  form.submit();
}
</script>