<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Papel • FQ')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">

  {{-- NAV SUPERIOR CON LOGO --}}
  <header class="bg-gradient-to-br from-slate-800 to-slate-900 p-4">
    <div class="flex flex-col md:flex-row items-start md:items-center md:justify-between gap-3 mb-4">
      <div class="flex items-center gap-3">
        <img src="/img/logo.png" alt="Logo" class="w-12 h-12 rounded-xl bg-blue-600 p-2">
        <div>
          <h1 class="text-white font-bold text-xl">Papel & Toallas FQ</h1>
          <p class="text-slate-400 text-sm">Sistema de Inventario</p>
        </div>
      </div>

      {{-- Botones de navegación entre sistemas - responsive --}}
      <div class="flex items-center gap-2 w-full md:w-auto">
        <a href="{{ route('inv.index') }}"
           class="flex-1 md:flex-none px-3 md:px-4 py-2 rounded-lg bg-gradient-to-r from-pink-500 to-pink-600 text-white text-xs md:text-sm font-medium hover:from-pink-600 hover:to-pink-700 hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-pink-500/50 text-center">
          <span class="hidden md:inline">🌸 </span>Aromas
        </a>
        <div class="flex-1 md:flex-none px-3 md:px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 text-white text-xs md:text-sm font-medium shadow-lg shadow-blue-500/50 text-center">
          <span class="hidden md:inline">📄 </span>Papel
        </div>
        <a href="{{ route('clientes.index') }}"
           class="flex-1 md:flex-none px-3 md:px-4 py-2 rounded-lg bg-gradient-to-r from-purple-500 to-purple-600 text-white text-xs md:text-sm font-medium hover:from-purple-600 hover:to-purple-700 hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-purple-500/50 text-center">
          <span class="hidden md:inline">👥 </span>Clientes
        </a>
      </div>
    </div>

  

    {{-- Tarjetas grandes de navegación --}}
    <div class="grid grid-cols-3 gap-2 md:gap-3">
      {{-- Inventario --}}
      <a href="{{ route('papel.index') }}" 
         class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl md:rounded-2xl p-4 md:p-6 text-white hover:shadow-xl transition group
                {{ request()->routeIs('papel.index') ? 'ring-4 ring-emerald-300' : '' }}">
        <div class="flex flex-col items-center text-center space-y-1 md:space-y-2">
          <div class="text-2xl md:text-4xl">📦</div>
          <h3 class="font-bold text-xs md:text-base">Inventario</h3>
        </div>
      </a>

      {{-- Historial --}}
      <a href="{{ route('papel.movimientos') }}"
         class="bg-gradient-to-br from-slate-600 to-slate-700 rounded-xl md:rounded-2xl p-4 md:p-6 text-white hover:shadow-xl transition group
                {{ request()->routeIs('papel.movimientos') ? 'ring-4 ring-slate-400' : '' }}">
        <div class="flex flex-col items-center text-center space-y-1 md:space-y-2">
          <div class="text-2xl md:text-4xl">📄</div>
          <h3 class="font-bold text-xs md:text-base">Historial</h3>
        </div>
      </a>

      {{-- Bajo Stock --}}
      <a href="{{ route('papel.bajo') }}"
         class="bg-gradient-to-br from-slate-600 to-slate-700 rounded-xl md:rounded-2xl p-4 md:p-6 text-white hover:shadow-xl transition group relative
                {{ request()->routeIs('papel.bajo') ? 'ring-4 ring-slate-400' : '' }}">
        <div class="flex flex-col items-center text-center space-y-1 md:space-y-2">
          <div class="text-2xl md:text-4xl">⚠️</div>
          <h3 class="font-bold text-xs md:text-base">Bajo Stock</h3>
        </div>
        @isset($lowCount)
          @if($lowCount > 0)
            <span class="absolute -top-1 -right-1 md:-top-2 md:-right-2 px-1.5 md:px-2.5 py-0.5 md:py-1 rounded-full bg-red-600 text-white text-[10px] md:text-xs font-bold">
              {{ $lowCount }}
            </span>
          @endif
        @endisset
      </a>
    </div>
  </header>

  {{-- Línea separadora decorativa --}}
  <div class="bg-gradient-to-r from-blue-500 via-cyan-500 to-blue-500 h-1"></div>

  {{-- Mensajes flash --}}
  @if(session('ok'))
    <div class="mx-4 mt-3 px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700 text-sm">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="mx-4 mt-3 px-4 py-2 rounded-lg bg-rose-100 text-rose-700 text-sm">{{ $errors->first() }}</div>
  @endif

  {{-- CONTENIDO DE CADA PÁGINA --}}
  @yield('content')

  @stack('scripts')
</body>
</html>