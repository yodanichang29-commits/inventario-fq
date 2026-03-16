<dialog id="dlg-cliente" class="rounded-xl p-0 w-11/12 max-w-md">
  <form method="POST" action="{{ route('clientes.guardar') }}" class="p-4 space-y-3">
    @csrf
    <input type="hidden" name="id" id="cliente_id">

    <div class="font-semibold text-lg" id="cliente_titulo">Nuevo Cliente</div>

    <input name="nombre" id="cliente_nombre" 
           class="border rounded-xl px-3 py-2 w-full" 
           placeholder="Nombre del cliente (ej: Alcoteq)" 
           required>

    <textarea name="notas" id="cliente_notas" 
              class="border rounded-xl px-3 py-2 w-full h-32" 
              placeholder="Preferencias del cliente:&#10;&#10;Etiqueta: Cortada&#10;Empaque: Caja de 50&#10;Entrega: Martes"></textarea>

    <div class="text-xs text-slate-500">
      💡 Escribe las preferencias libremente. Ejemplo:
      <div class="mt-1 bg-slate-50 p-2 rounded">
        <div>• Etiqueta: Cortada</div>
        <div>• Empaque: Caja de 50 unidades</div>
        <div>• Entrega: Los martes antes de las 10 AM</div>
      </div>
    </div>

    <div class="flex gap-2">
      <button class="flex-1 py-3 rounded-xl bg-blue-600 text-white">Guardar</button>
      <button type="button" onclick="document.getElementById('dlg-cliente').close()" 
              class="flex-1 py-3 rounded-xl border">Cancelar</button>
    </div>
  </form>
</dialog>
