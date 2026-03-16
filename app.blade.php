
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Inventario FQ')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">

@section('content')
  {{-- NAV SUPERIOR COMÚN --}}
  <header class="sticky top-0 z-10 bg-white border-b p-3 flex items-center gap-2">
    <img src="/img/logo.png" alt="Logo" class="w-8 h-8 mr-1">
    <div class="font-semibold">Aromas • Inventario FQ</div>

    <div class="ml-auto flex items-center gap-2">
      {{-- Inventario (Inicio) --}}
      <a href="{{ route('inv.index') }}"
         class="px-3 py-1.5 rounded-lg text-white text-sm font-medium transition
                {{ request()->routeIs('inv.index') ? 'bg-emerald-700' : 'bg-emerald-600 hover:bg-emerald-700' }}">
        Inventario
      </a>

      {{-- Historial --}}
      <a href="{{ route('inv.movimientos') }}"
         class="px-3 py-1.5 rounded-lg text-white text-sm font-medium transition
                {{ request()->routeIs('inv.movimientos') ? 'bg-[#0b3d91]' : 'bg-[#0b3d91] hover:bg-[#092f70]' }}">
        Historial
      </a>

      {{-- Bajo stock + contador --}}
      <a href="{{ route('inv.bajo') }}"
         class="px-3 py-1.5 rounded-lg text-white text-sm font-medium transition relative
                {{ request()->routeIs('inv.bajo') ? 'bg-[#c1121f]' : 'bg-[#c1121f] hover:bg-[#a00f1a]' }}">
        Bajo stock
        @isset($lowCount)
          @if($lowCount > 0)
            <span class="ml-1 px-2 py-0.5 rounded-full bg-white text-[#c1121f] text-xs font-bold">
              {{ $lowCount }}
            </span>
          @endif
        @endisset
      </a>
    </div>

    {{-- flashes --}}
    @if(session('ok'))
      <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded ml-2">{{ session('ok') }}</span>
    @endif
    @if($errors->any())
      <span class="text-xs bg-rose-100 text-rose-700 px-2 py-1 rounded ml-2">{{ $errors->first() }}</span>
    @endif
  </header>

  {{-- CONTENIDO DE CADA PÁGINA --}}
  @yield('content')




  {{-- OPCIONAL: NAV INFERIOR FIJA (móvil) --}}
  <nav class="fixed bottom-0 left-0 right-0 bg-white border-t p-2 grid grid-cols-3 gap-2 md:hidden">
    <a href="{{ route('inv.index') }}"
       class="text-center py-2 rounded-lg text-sm font-medium
              {{ request()->routeIs('inv.index') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}">
      Inventario
    </a>
    <a href="{{ route('inv.movimientos') }}"
       class="text-center py-2 rounded-lg text-sm font-medium
              {{ request()->routeIs('inv.movimientos') ? 'bg-[#0b3d91] text-white' : 'bg-slate-100 text-slate-700' }}">
      Historial
    </a>
    <a href="{{ route('inv.bajo') }}"
       class="text-center py-2 rounded-lg text-sm font-medium relative
              {{ request()->routeIs('inv.bajo') ? 'bg-[#c1121f] text-white' : 'bg-slate-100 text-slate-700' }}">
      Bajo stock
      @isset($lowCount)
        @if($lowCount > 0)
          <span class="absolute -top-1 -right-1 px-1.5 rounded-full bg-[#c1121f] text-white text-[10px]">
            {{ $lowCount }}
          </span>
        @endif
      @endisset
    </a>
  </nav>




  
  @stack('scripts')
</body>
</html>