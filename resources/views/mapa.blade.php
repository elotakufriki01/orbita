<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Órbita — mapa en vivo de parches, bares y eventos en Cali.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mapa en Vivo — Órbita</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="/vendor/leaflet/leaflet.css">
    <link rel="stylesheet" href="/vendor/maplibre/maplibre-gl.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-dvh flex-col overflow-hidden bg-[#080e1b] antialiased">

    {{-- ============================================================
         PANTALLA DE CARGA — Figma node 109:2 (Pantalal de Carga)
         ============================================================ --}}
    <div id="pantalla-carga" class="fixed inset-0 z-[9999] overflow-hidden bg-[#080e1b] transition-opacity duration-700" data-node-id="109:2" data-name="Pantalal de Carga">
        {{-- Halo rosa difuminado (Ellipse 1) --}}
        <img src="/assets/figma/imgEllipse1.svg" alt=""
             class="pointer-events-none absolute left-1/2 top-[44.9%] size-[1026px] max-w-none -translate-x-1/2 -translate-y-1/2 select-none">

        {{-- Logo + barra de progreso --}}
        <div class="absolute inset-0 flex translate-y-[50px] flex-col items-center justify-center" data-node-id="109:3">
            <div class="relative h-[75px] w-[375px]" data-node-id="111:13">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="absolute inset-0 size-full object-contain">
                <img src="/assets/figma/imgProyectoNuevo172.png" alt=""
                     class="absolute left-[20px] top-[-17px] h-[46px] w-[39px] object-contain" data-node-id="361:39">
            </div>
            <div class="relative mt-[10px] h-[27px] w-[383px] max-w-[90vw]" data-node-id="111:19">
                <div class="absolute inset-x-[4px] top-[7px] h-[15px] overflow-hidden rounded-[10px] border border-white/80 bg-white/5">
                    <div id="barra-progreso" class="h-full rounded-[10px] bg-[linear-gradient(90deg,#9e0b4c,#ff4991)] transition-[width] duration-200 ease-linear" style="width:0%"></div>
                </div>
            </div>
        </div>

        {{-- Pie: línea + copyright --}}
        <div class="absolute bottom-0 left-0 h-[137px] w-full" data-node-id="111:14">
            <img src="/assets/figma/imgLine1Carga.svg" alt=""
                 class="absolute bottom-[61px] left-1/2 h-px w-[992px] max-w-[90%] -translate-x-1/2">
            <p class="absolute bottom-[23px] left-1/2 -translate-x-1/2 whitespace-nowrap text-[11.3px] font-bold tracking-[0.36px] text-[#ffb95f]" data-node-id="111:16">
                <span class="font-mono">©</span> 2026 ÓRBITA. Todos los derechos reservados.
            </p>
        </div>
    </div>

    {{-- ============================================================
         PÁGINA DEL MAPA — Figma node 119:26 (Pagina principal)
         ============================================================ --}}

    {{-- Header --}}
    <header class="relative z-[1400] w-full shrink-0 border-b-2 border-[#ff4991] bg-[#080e1b] min-[900px]:min-h-[100px]" data-node-id="119:32">
        <div class="flex min-h-[72px] items-center gap-3 px-3 py-2 min-[900px]:min-h-[100px] min-[900px]:px-0 min-[900px]:py-0">
            <a href="{{ route('landing') }}" aria-label="Volver a la página principal" class="flex shrink-0 items-center gap-1 min-[900px]:absolute min-[900px]:left-[36px] min-[900px]:top-[-6px] min-[900px]:z-10 min-[900px]:h-[120px] min-[900px]:w-[120px]">
                <img src="/assets/figma/landing-astronauta.svg" alt="Órbita" class="h-14 w-14 object-contain min-[900px]:h-full min-[900px]:w-full" data-node-id="360:37">
            </a>
            <a href="{{ route('landing') }}" aria-label="Volver a la página principal" class="min-w-0 flex-1 min-[900px]:absolute min-[900px]:left-[max(124px,calc(8.33%+4px))] min-[900px]:top-[24px] min-[900px]:z-10 min-[900px]:flex-none">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="h-8 w-auto max-w-[160px] object-contain drop-shadow-[4px_2px_4px_rgba(255,255,255,0.37)] min-[420px]:max-w-[190px] min-[900px]:h-[52px] min-[900px]:max-w-none min-[900px]:w-[263px]" data-node-id="119:33">
            </a>

            {{-- Botón Menú --}}
            <div class="relative z-[1500] ml-auto h-[40px] w-[44px] shrink-0 min-[900px]:absolute min-[900px]:right-[26px] min-[900px]:top-[28px] min-[900px]:h-[42px] min-[900px]:w-[138px]" data-node-id="119:67">
                <button id="btn-menu" type="button" aria-expanded="false" aria-controls="menu-panel"
                        class="group absolute inset-0 flex h-full w-full cursor-pointer items-center justify-center gap-2 rounded-[14px] border border-[#ffb95f]/45 bg-[linear-gradient(135deg,rgba(255,73,145,0.18),rgba(255,185,95,0.14))] text-white shadow-[0_8px_24px_rgba(0,0,0,0.25),inset_0_1px_0_rgba(255,255,255,0.08)] backdrop-blur-md transition-all duration-250 hover:border-[#ffb95f]/80 hover:shadow-[0_10px_28px_rgba(255,73,145,0.2)] active:scale-[0.98] min-[900px]:gap-2.5">
                    <span class="flex size-7 items-center justify-center transition-transform duration-250 group-hover:scale-105">
                        <i data-lucide="menu" class="size-4 text-white"></i>
                    </span>
                    <span class="hidden text-[17px] font-bold tracking-[-0.4px] text-[#f3f5ff] min-[900px]:inline">Menú</span>
                    <i data-lucide="chevron-down" class="menu-chevron hidden size-4 text-[#ffb95f]/80 transition-transform duration-250 min-[900px]:inline"></i>
                </button>
                <div id="menu-panel" class="absolute right-0 top-[46px] z-[1500] hidden w-[min(236px,calc(100vw-24px))] overflow-hidden rounded-[18px] border border-white/10 bg-[rgba(22,27,41,0.96)] shadow-[0_18px_50px_rgba(0,0,0,0.55)] backdrop-blur-xl">
                    <div class="flex items-center gap-3 px-4 py-4">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-[linear-gradient(135deg,#ff4991,#ffb95f)] shadow-[0_8px_18px_rgba(255,73,145,0.3)]">
                            <i data-lucide="sparkles" class="size-5 text-white"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">¡Que más ve!</p>
                            <p class="text-[11px] text-white/45">Bienvenido a Órbita</p>
                        </div>
                    </div>
                    <div class="h-px bg-white/10"></div>
                    <div class="p-2">
                        @auth
                            @if(Auth::user()->is_admin)
                                <div class="px-3 py-2 text-xs text-white/50">Sesión iniciada como <span class="text-white/80">{{ Auth::user()->email }}</span></div>
                                <a href="{{ route('admin.dashboard') }}" class="menu-item group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-[#dde2f5] transition hover:bg-white/8 hover:text-white">
                                    <span class="flex size-8 items-center justify-center rounded-lg bg-white/6 text-[#ffb95f] transition group-hover:bg-[#ffb95f]/15">
                                        <i data-lucide="shield" class="size-4"></i>
                                    </span>
                                    Administración
                                </a>
                            @else
                                <button type="button" data-open-favorites class="menu-item group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-[#dde2f5] transition hover:bg-white/8 hover:text-white">
                                    <span class="flex size-8 items-center justify-center rounded-lg bg-white/6 text-[#ff4991] transition group-hover:bg-[#ff4991]/15">
                                        <i data-lucide="heart" class="size-4"></i>
                                    </span>
                                    Favoritos
                                </button>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="menu-item group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-[#dde2f5] transition hover:bg-white/8 hover:text-white">
                                    <span class="flex size-8 items-center justify-center rounded-lg bg-white/6 text-[#ff4991] transition group-hover:bg-[#ff4991]/15">
                                        <i data-lucide="log-out" class="size-4"></i>
                                    </span>
                                    Cerrar sesión
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="menu-item group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-[#dde2f5] transition hover:bg-white/8 hover:text-white">
                                <span class="flex size-8 items-center justify-center rounded-lg bg-white/6 text-[#ffb95f] transition group-hover:bg-[#ffb95f]/15">
                                    <i data-lucide="log-in" class="size-4"></i>
                                </span>
                                Iniciar sesión
                            </a>
                            <a href="{{ route('register') }}" class="menu-item group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-[#dde2f5] transition hover:bg-white/8 hover:text-white">
                                <span class="flex size-8 items-center justify-center rounded-lg bg-white/6 text-[#00e5ff] transition group-hover:bg-[#00e5ff]/15">
                                    <i data-lucide="user-plus" class="size-4"></i>
                                </span>
                                Crear cuenta
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- Controles de búsqueda/categorías --}}
        <div class="relative z-10 bg-[#080e1b] px-3 pb-3 pt-1 min-[900px]:static min-[900px]:z-auto min-[900px]:h-0 min-[900px]:overflow-visible min-[900px]:bg-transparent min-[900px]:p-0">
            <div class="flex gap-2 min-[900px]:contents">
                {{-- Buscador de texto --}}
                <div class="group relative h-[42px] min-w-0 flex-1 min-[900px]:absolute min-[900px]:left-[calc(25%+56px)] min-[900px]:top-[28px] min-[900px]:block min-[900px]:h-[42px] min-[900px]:w-[345px] min-[900px]:flex-none" data-node-id="119:50">
                    <div id="buscador-bg" class="pointer-events-none absolute inset-0 rounded-[14px] border border-white/12 bg-[rgba(22,27,41,0.72)] shadow-[0_8px_24px_rgba(0,0,0,0.2),inset_0_1px_0_rgba(255,255,255,0.05)] backdrop-blur-md transition-all duration-250 group-focus-within:border-[#ff4991]/70 group-focus-within:shadow-[0_10px_28px_rgba(255,73,145,0.16)]"></div>
                    <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 size-[20px] -translate-y-1/2 text-[#ffb95f]/80 transition-colors duration-250 group-focus-within:text-[#ff4991]"></i>
                    <input id="buscador" type="search" placeholder="Buscar lugar..." autocomplete="off"
                           class="absolute inset-0 h-full w-full rounded-[14px] bg-transparent pl-[46px] pr-10 text-[15px] tracking-[-0.3px] text-white outline-none placeholder:text-white/35 min-[900px]:pr-11 min-[900px]:text-[17px]">
                    <button type="button" id="buscador-clear" aria-label="Limpiar búsqueda" class="absolute right-2 top-1/2 hidden size-7 -translate-y-1/2 items-center justify-center rounded-lg text-white/45 transition hover:bg-white/10 hover:text-white">
                        <i data-lucide="x" class="size-4"></i>
                    </button>
                </div>

                {{-- Selector de categorías --}}
                <div class="relative h-[42px] w-[46%] min-w-[150px] max-w-[220px] min-[900px]:absolute min-[900px]:left-[calc(50%+61px)] min-[900px]:top-[28px] min-[900px]:h-[42px] min-[900px]:w-[226px] min-[900px]:max-w-none" data-node-id="119:42" id="categorias-wrap">
                    <div id="categorias-bg" class="pointer-events-none absolute inset-0 rounded-[14px] border border-[#ffb95f]/35 bg-[rgba(22,27,41,0.72)] shadow-[0_8px_24px_rgba(0,0,0,0.2),inset_0_1px_0_rgba(255,255,255,0.05)] backdrop-blur-md transition-all duration-250"></div>
                    <button type="button" id="categorias-btn" aria-haspopup="listbox" aria-expanded="false" aria-controls="categorias-panel"
                        class="absolute inset-0 flex h-full w-full cursor-pointer items-center gap-2 rounded-[14px] bg-transparent pl-3 pr-9 text-left text-[14px] tracking-[-0.3px] text-white/65 outline-none transition-colors min-[900px]:pl-4 min-[900px]:pr-11 min-[900px]:text-[17px]">
                        <span id="categorias-icon" class="flex size-[18px] shrink-0 items-center justify-center text-[#ffb95f]/85"><i data-lucide="layout-grid" class="size-[18px]"></i></span>
                        <span id="categorias-label" class="truncate">Categorías</span>
                    </button>
                    <i data-lucide="chevron-down" id="categorias-chevron" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[#ffb95f]/85 transition-transform duration-250 min-[900px]:right-4"></i>
                    <div id="categorias-panel" role="listbox" class="absolute left-0 top-[46px] z-50 hidden w-full overflow-hidden rounded-[14px] border border-white/10 bg-[rgba(22,27,41,0.96)] p-1.5 shadow-[0_18px_50px_rgba(0,0,0,0.55)] backdrop-blur-xl">
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="" data-label="Categorías" data-icon="layout-grid"><i data-lucide="layout-grid" class="size-4 text-[#ffb95f]/85"></i><span>Categorías</span></button>
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="música" data-label="Música" data-icon="music"><i data-lucide="music" class="size-4 text-[#ff4991]"></i><span>Música</span></button>
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="bares" data-label="Bares" data-icon="martini"><i data-lucide="martini" class="size-4 text-[#ffb95f]"></i><span>Bares</span></button>
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="comida" data-label="Comida" data-icon="utensils-crossed"><i data-lucide="utensils-crossed" class="size-4 text-[#ff8a5b]"></i><span>Comida</span></button>
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="arte" data-label="Arte" data-icon="palette"><i data-lucide="palette" class="size-4 text-[#c084fc]"></i><span>Arte</span></button>
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="eventos" data-label="Eventos" data-icon="calendar-days"><i data-lucide="calendar-days" class="size-4 text-[#60a5fa]"></i><span>Eventos</span></button>
                        <button type="button" class="categoria-opt flex w-full items-center gap-2.5 rounded-[10px] px-3 py-2 text-left text-[14px] text-[#dde2f5] transition hover:bg-white/8" data-value="naturaleza" data-label="Naturaleza" data-icon="leaf"><i data-lucide="leaf" class="size-4 text-[#4ade80]"></i><span>Naturaleza</span></button>
                    </div>
                    <input type="hidden" id="categorias" value="">
                </div>
            </div>
        </div>
    </header>

    @if(auth()->check() && auth()->user()->is_admin)
    <div id="admin-places-modal" class="fixed inset-0 z-[1600] hidden items-center justify-center bg-black/55 p-4 backdrop-blur-sm">
        <div class="w-full max-w-3xl overflow-hidden rounded-[24px] border border-white/10 bg-[rgba(13,18,34,0.98)] shadow-[0_24px_70px_rgba(0,0,0,0.6)]">
            <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4">
                <div>
                    <p class="text-lg font-extrabold tracking-[0.2px] text-[#ffcf7a]">Gestionar lugares</p>
                    <p class="text-xs text-white/45">Agrega lugares nuevos o quita lugares del mapa.</p>
                </div>
                <button type="button" id="admin-places-close" class="inline-flex size-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white/70 transition hover:bg-white/10 hover:text-white" aria-label="Cerrar">
                    <i data-lucide="x" class="size-4"></i>
                </button>
            </div>
            <div class="grid gap-0 md:grid-cols-[1.05fr_0.95fr]">
                <form id="admin-place-form" class="space-y-3 border-b border-white/10 p-5 md:border-b-0 md:border-r">
                    <p class="text-sm font-semibold text-white">Agregar nuevo lugar</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs text-[#cbd5e1]">Nombre
                            <input name="name" required maxlength="120" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="Nombre del lugar">
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Categoría
                            <select name="category" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50">
                                <option value="música">Música</option>
                                <option value="bares">Bares</option>
                                <option value="comida">Comida</option>
                                <option value="arte">Arte</option>
                                <option value="eventos">Eventos</option>
                                <option value="naturaleza">Naturaleza</option>
                            </select>
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs text-[#cbd5e1]">Latitud
                            <input name="lat" required type="number" step="any" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="3.4516">
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Longitud
                            <input name="lng" required type="number" step="any" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="-76.5320">
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs text-[#cbd5e1]">Tipo/color
                            <select name="type" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50">
                                <option value="pink">Rosa</option>
                                <option value="orange">Naranja</option>
                                <option value="dark">Oscuro</option>
                            </select>
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Icono
                            <select name="icon" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50">
                                <option value="music">Música</option>
                                <option value="martini">Bares</option>
                                <option value="utensils-crossed">Comida</option>
                                <option value="palette">Arte</option>
                                <option value="calendar-days">Eventos</option>
                                <option value="leaf">Naturaleza</option>
                            </select>
                        </label>
                    </div>
                    <label class="block text-xs text-[#cbd5e1]">Descripción
                        <textarea name="description" required maxlength="500" rows="3" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="Descripción corta del lugar"></textarea>
                    </label>
                    <label class="block text-xs text-[#cbd5e1]">Horario
                        <input name="hours" required maxlength="255" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="Ej: Lun-Dom: 10:00 a. m. – 8:00 p. m.">
                    </label>
                    <label class="block text-xs text-[#cbd5e1]">Entrada
                        <select name="entry" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50">
                            <option value="gratis">Gratis</option>
                            <option value="pago">Con costo</option>
                            <option value="variable">Según evento</option>
                            <option value="consultar">Consultar</option>
                        </select>
                    </label>
                    <label class="block text-xs text-[#cbd5e1]">Cómo llegar (MIO)
                        <input name="mio" required maxlength="255" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="Ej: MIO: estación ... rutas ...">
                    </label>
                    <label class="block text-xs text-[#cbd5e1]">Imagen (URL opcional)
                        <input name="image_url" type="url" maxlength="2048" class="mt-1 w-full rounded-xl border border-white/10 bg-[#131b2e] px-3 py-2.5 text-sm text-white outline-none focus:border-[#ffb95f]/50" placeholder="https://...">
                    </label>
                    <div class="flex items-center justify-between gap-3 pt-1">
                        <p id="admin-place-hint" class="text-xs text-white/45">Solo visible para administradores.</p>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-[#ffb95f] px-4 py-2.5 text-sm font-bold text-[#1a1208] transition hover:brightness-105">
                            <i data-lucide="plus" class="size-4"></i>
                            Agregar lugar
                        </button>
                    </div>
                </form>
                <div class="p-5">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-white">Lugares administrados</p>
                        <span id="admin-places-count" class="rounded-full bg-white/5 px-2.5 py-1 text-[11px] text-white/55">0</span>
                    </div>
                    <div id="admin-places-list" class="max-h-[420px] space-y-2 overflow-y-auto pr-1">
                        <p class="text-xs text-white/45">Cargando...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Panel MIO --}}
    <aside id="mio-panel" role="dialog" aria-labelledby="mio-titulo" aria-hidden="true"
        class="absolute left-0 top-0 z-[1450] hidden h-full w-[372px] max-w-[calc(100vw-20px)] flex-col overflow-hidden border-r border-white/10 bg-[linear-gradient(180deg,rgba(18,24,44,0.98)_0%,rgba(13,18,34,0.98)_100%)] shadow-[24px_0_60px_rgba(0,0,0,0.5)] backdrop-blur-xl max-[639px]:inset-0 max-[639px]:w-full max-[639px]:max-w-full max-[639px]:border-r-0">
        <div class="pointer-events-none absolute -right-16 -top-16 size-40 rounded-full bg-[#ff4991]/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-12 top-24 size-36 rounded-full bg-[#ffb95f]/10 blur-3xl"></div>

        <div class="relative flex shrink-0 items-center justify-between border-b border-white/10 px-5 py-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2.5">
                    <span class="mio-header-icon inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-[linear-gradient(135deg,rgba(255,185,95,0.22),rgba(255,73,145,0.16))] text-[#ffb95f] ring-1 ring-[#ffb95f]/20 shadow-[0_8px_20px_rgba(255,185,95,0.12)]">
                        <i data-lucide="bus-front" class="size-4"></i>
                    </span>
                    <div class="min-w-0">
                        <p id="mio-titulo" class="truncate text-[15px] font-extrabold tracking-[0.8px] text-[#ffcf7a]">RUTAS MIO</p>
                        <p id="mio-subtitulo" class="text-[11px] text-white/45">Cargando rutas...</p>
                    </div>
                </div>
            </div>
            <button type="button" id="mio-cerrar" class="inline-flex size-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white/70 transition hover:border-[#ff4991]/35 hover:bg-[#ff4991]/10 hover:text-white" aria-label="Cerrar panel MIO">
                <i data-lucide="x" class="size-4"></i>
            </button>
        </div>

        <div class="relative shrink-0 border-b border-white/10 px-4 py-4">
            <div class="group relative">
                <div class="pointer-events-none absolute inset-0 rounded-xl bg-[linear-gradient(135deg,rgba(255,185,95,0.08),rgba(255,73,145,0.04))] opacity-0 transition duration-300 group-focus-within:opacity-100"></div>
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 z-[1] size-4 -translate-y-1/2 text-white/35 transition group-focus-within:text-[#ffb95f]"></i>
                <input id="mio-buscar" type="search" placeholder="Buscar ruta o nombre..." autocomplete="off"
                    class="relative h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] pl-9 pr-10 text-sm text-white outline-none transition placeholder:text-white/30 focus:border-[#ffb95f]/45 focus:bg-white/[0.06]">
                <button type="button" id="mio-buscar-clear" aria-label="Limpiar búsqueda MIO"
                    class="absolute right-2 top-1/2 hidden size-7 -translate-y-1/2 items-center justify-center rounded-lg text-white/45 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="x" class="size-3.5"></i>
                </button>
            </div>
            <div class="mio-chips mt-3 flex flex-wrap gap-2">
                <button type="button" class="mio-chip is-active" data-tipo=""><span class="mio-chip-dot" style="--dot:#ffb95f"></span><span>Todas</span><span class="mio-chip-count" data-count-tipo="">—</span></button>
                <button type="button" class="mio-chip" data-tipo="Troncal"><span class="mio-chip-dot" style="--dot:#d8232a"></span><span>Troncal</span><span class="mio-chip-count" data-count-tipo="Troncal">—</span></button>
                <button type="button" class="mio-chip" data-tipo="Pretroncal"><span class="mio-chip-dot" style="--dot:#2e26ce"></span><span>Pretroncal</span><span class="mio-chip-count" data-count-tipo="Pretroncal">—</span></button>
                <button type="button" class="mio-chip" data-tipo="Expreso"><span class="mio-chip-dot" style="--dot:#dad600"></span><span>Expreso</span><span class="mio-chip-count" data-count-tipo="Expreso">—</span></button>
                <button type="button" class="mio-chip" data-tipo="Alimentadora"><span class="mio-chip-dot" style="--dot:#08a300"></span><span>Alimentadora</span><span class="mio-chip-count" data-count-tipo="Alimentadora">—</span></button>
            </div>
            <p class="mio-hint"><i data-lucide="mouse-pointer-click" class="size-3.5"></i>Toca una ruta para verla en el mapa</p>
        </div>

        <ul id="mio-lista" class="mio-lista min-h-0 flex-1 overflow-y-auto p-3" aria-live="polite"></ul>
    </aside>

    {{-- Panel de lugares --}}
    <aside id="lugares-panel" role="dialog" aria-labelledby="lugares-titulo" aria-hidden="true"
        class="absolute left-0 top-0 z-[1500] hidden h-full w-[427px] max-w-[calc(100vw-20px)] flex-col border-r border-white/10 bg-[rgba(22,27,41,0.96)] shadow-[20px_0_50px_rgba(0,0,0,0.45)] backdrop-blur-xl max-[639px]:inset-0 max-[639px]:h-full max-[639px]:w-full max-[639px]:max-w-full max-[639px]:border-r-0">
        <div class="flex shrink-0 items-center justify-between border-b border-white/10 px-5 py-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2.5">
                    <span id="lugares-titulo-icon" class="inline-flex size-8 shrink-0 items-center justify-center rounded-xl bg-[rgba(255,185,95,0.14)] text-[#ffb95f] transition-all duration-300">
                        <i data-lucide="map-pinned" class="size-4"></i>
                    </span>
                    <p id="lugares-titulo" class="truncate text-[15px] font-extrabold tracking-[0.8px] text-[#ffb95f] transition-all duration-300">LUGARES EN EL MAPA</p>
                </div>
                <p id="lugares-sub" class="mt-1 pl-[42px] text-[11px] text-white/45 transition-all duration-300">Explora los parches de Cali</p>
            </div>
            <button type="button" id="lugares-cerrar" class="inline-flex size-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white/70 transition hover:bg-white/10 hover:text-white" aria-label="Cerrar panel de lugares">
                <i data-lucide="x" class="size-4"></i>
            </button>
        </div>
        <div id="lugares-lista" class="min-h-0 flex-1 overflow-y-auto p-3"></div>
    </aside>

    {{-- Chat Orbitito --}}
    <aside id="orbitito-panel" role="dialog" aria-labelledby="orbitito-titulo" aria-hidden="true"
        class="absolute bottom-[90px] right-[20px] z-[1300] hidden w-[min(360px,calc(100vw-40px))] overflow-visible max-[639px]:bottom-0 max-[639px]:left-0 max-[639px]:right-0 max-[639px]:w-full max-[639px]:px-0">
        <img id="orbitito-mascota-superior" src="/assets/figma/orbitito-chat-header.png" alt="" aria-hidden="true" class="pointer-events-none absolute bottom-full left-[-24px] z-0 mb-[-58px] w-[220px] max-w-none select-none drop-shadow-[0_12px_24px_rgba(0,0,0,0.45)] opacity-0 translate-y-3 scale-95 transition-all duration-500 max-[639px]:left-4 max-[639px]:mb-[-34px] max-[639px]:w-[120px] max-[420px]:left-3 max-[420px]:mb-[-30px] max-[420px]:w-[108px]">
        <div id="orbitito-shell" class="relative z-[1] overflow-visible rounded-[24px] border border-[#ffb95f]/30 bg-[linear-gradient(180deg,rgba(17,24,45,0.98)_0%,rgba(10,14,28,0.98)_100%)] shadow-[0_24px_60px_rgba(0,0,0,0.6),0_0_0_1px_rgba(255,185,95,0.08),0_0_30px_rgba(255,185,95,0.06)] backdrop-blur-xl max-[639px]:rounded-b-none max-[639px]:rounded-t-[28px]">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-px overflow-hidden rounded-t-[24px] bg-[linear-gradient(90deg,transparent,rgba(255,185,95,0.7),transparent)] max-[639px]:rounded-t-[28px]"></div>
            <div class="flex items-center justify-between gap-3 rounded-t-[24px] border-b border-[#ffb95f]/15 bg-[linear-gradient(180deg,rgba(255,185,95,0.08),transparent)] px-4 py-3 max-[639px]:rounded-t-[28px]">
                <div class="flex items-center gap-3">
                    <div class="relative flex size-11 items-center justify-center rounded-2xl bg-[linear-gradient(145deg,#1d2742,#11192f)] ring-1 ring-[#ffb95f]/45 shadow-[0_8px_20px_rgba(0,0,0,0.35),inset_0_1px_0_rgba(255,255,255,0.08)]">
                        <div class="absolute inset-0 rounded-2xl bg-[radial-gradient(circle_at_30%_20%,rgba(255,185,95,0.28),transparent_60%)]"></div>
                        <i data-lucide="bot" class="relative size-6 text-[#ffb95f]"></i>
                    </div>
                    <div>
                        <p id="orbitito-titulo" class="text-sm font-extrabold tracking-[0.3px] text-[#fff3d8]">Orbitito</p>
                        <p class="flex items-center gap-1.5 text-[11px] text-[#ffb95f]/70"><span class="size-1.5 rounded-full bg-[#4ade80] shadow-[0_0_8px_rgba(74,222,128,0.8)]"></span>Tu copiloto caleño en Órbita</p>
                    </div>
                </div>
                <button type="button" id="orbitito-cerrar" class="inline-flex size-9 items-center justify-center rounded-xl border border-[#ffb95f]/20 bg-white/[0.03] text-[#ffb95f]/70 transition hover:border-[#ffb95f]/45 hover:bg-[#ffb95f]/10 hover:text-[#ffb95f]" aria-label="Cerrar chat">
                    <i data-lucide="x" class="size-4"></i>
                </button>
            </div>

            <div id="orbitito-mensajes" class="flex max-h-[360px] min-h-[280px] flex-col gap-3 overflow-y-auto px-4 py-4 pb-2 max-[639px]:max-h-[45vh] max-[639px]:min-h-[220px]" aria-live="polite"></div>

            <div id="orbitito-mascota-wrap" class="pointer-events-none relative z-[2] h-0 transition-all duration-300">
                <img id="orbitito-mascota" src="/assets/figma/orbitito-senalando.png" alt="Orbitito señalando el campo de mensaje"
                     class="orbitito-mascota-img pointer-events-auto absolute bottom-[-15px] right-[12px] w-[92px] max-w-none select-none drop-shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-all duration-300 max-[639px]:w-[76px]">
            </div>

            <form id="orbitito-form" class="relative border-t border-[#ffb95f]/15 bg-[linear-gradient(180deg,rgba(255,185,95,0.03),transparent)] p-3 pt-4">
                <div class="flex items-end gap-2 rounded-2xl border border-[#ffb95f]/20 bg-[rgba(255,255,255,0.03)] p-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] transition focus-within:border-[#ffb95f]/55 focus-within:shadow-[0_0_0_3px_rgba(255,185,95,0.08)]">
                    <textarea id="orbitito-input" rows="1" maxlength="2000" placeholder="Pregúntale lo que quieras..." class="max-h-28 min-h-[42px] flex-1 resize-none bg-transparent px-2 py-2 text-sm text-white outline-none placeholder:text-white/35"></textarea>
                    <button type="submit" id="orbitito-enviar" class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-[linear-gradient(135deg,#ffb95f,#ff8a4c)] text-[#1a1208] shadow-[0_8px_18px_rgba(255,185,95,0.28)] transition hover:brightness-110 active:scale-[0.97] disabled:cursor-not-allowed disabled:opacity-45" aria-label="Enviar mensaje">
                        <i data-lucide="send" class="size-4"></i>
                    </button>
                </div>
                <p class="mt-2 px-1 text-[10px] text-[#ffb95f]/40">Orbitito puede equivocarse. Verifica info importante.</p>
            </form>
        </div>

    </aside>

    {{-- Mapa + controles flotantes --}}
    <main class="relative z-10 min-h-0 flex-1">
        <div id="mapa" class="absolute inset-0"></div>
        <div id="mapa3d" class="absolute inset-0 hidden" aria-hidden="true"></div>

        @guest
            {{-- Bienvenida para invitados --}}
            <div id="guest-welcome" class="guest-welcome" role="status" aria-live="polite">
                <div class="guest-welcome-card">
                    <button type="button" class="guest-welcome-close" data-close-welcome aria-label="Cerrar bienvenida">✕</button>
                    <div class="guest-welcome-art" aria-hidden="true">
                        <span class="guest-welcome-glow"></span>
                        <img src="/assets/figma/orbitito-bienvenida.png" alt="" class="guest-welcome-img" width="560" height="750">
                    </div>
                    <div class="guest-welcome-body">
                        <p class="guest-welcome-eyebrow"><span class="guest-welcome-dot" aria-hidden="true"></span>Tu viaje empieza aquí</p>
                        <h2 class="guest-welcome-title">¡Bienvenido a Órbita!</h2>
                        <p class="guest-welcome-text">Crea una cuenta o inicia sesión para disfrutar de más beneficios.</p>
                        <div class="guest-welcome-actions">
                            <a class="guest-welcome-btn is-primary" href="{{ route('register') }}">Crear cuenta</a>
                            <a class="guest-welcome-btn is-ghost" href="{{ route('login') }}">Iniciar sesión</a>
                        </div>
                    </div>
                    <span class="guest-welcome-countdown" aria-hidden="true"><span class="guest-welcome-countdown-fill"></span></span>
                </div>
            </div>
        @endguest

        {{-- Cargador de la vista 3D --}}
        <div id="mapa3d-loader" class="hidden">
            <span class="mapa3d-loader-ring" aria-hidden="true"></span>
            <p class="mapa3d-loader-title">Construyendo Cali en 3D</p>
            <p class="mapa3d-loader-sub">Edificios, relieve y rutas MIO</p>
        </div>

        {{-- Indicador de vista 3D --}}
        <div id="hud-3d" class="pointer-events-none absolute left-1/2 top-[10px] z-[1150] max-w-[calc(100vw-24px)] -translate-x-1/2 items-center gap-2 rounded-full border border-white/15 bg-[#0d1426]/92 px-2.5 py-1.5 text-[11px] font-semibold text-white/85 shadow-[0_8px_24px_rgba(0,0,0,0.45)] backdrop-blur min-[640px]:top-[16px] min-[640px]:px-3">
            <span class="hud3d-dot shrink-0" aria-hidden="true"></span>
            <span>Vista 3D · Cali</span>
            <span class="hidden text-white/40 min-[900px]:inline">· arrastra con clic derecho para girar</span>
            <button type="button" id="hud-3d-2d" class="hud3d-btn pointer-events-auto" aria-label="Volver a la vista 2D">
                <i data-lucide="map" class="size-3.5"></i>
                <span>2D</span>
            </button>
        </div>

        {{-- Atribución de la vista 3D --}}
        <p id="atrib-3d" class="absolute bottom-[7px] left-1/2 z-[1050] -translate-x-1/2 whitespace-nowrap rounded-full bg-[#0a1020]/75 px-3 py-1 text-[9.5px] text-white/40 backdrop-blur">
            © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener" class="underline decoration-white/20 transition-colors hover:text-white/70">OpenStreetMap</a>
            · <a href="https://openfreemap.org" target="_blank" rel="noopener" class="underline decoration-white/20 transition-colors hover:text-white/70">OpenFreeMap</a>
            · Relieve <a href="https://www.mapzen.com/" target="_blank" rel="noopener" class="underline decoration-white/20 transition-colors hover:text-white/70">Mapzen · SRTM</a>
        </p>

        {{-- Botones flotantes derecha (Figma 170:49 / 178:63 / 175:52) --}}
        <div class="absolute bottom-[14px] right-[14px] z-[1100] flex flex-col items-end gap-[10px] min-[640px]:bottom-[20px] min-[640px]:right-[20px] min-[640px]:gap-[11px]">
            <button type="button" class="fbtn" data-accion="ubicacion" title="Mi ubicación" aria-label="Ver mi ubicación" aria-pressed="false">
                <i data-lucide="locate-fixed" class="size-6 text-white"></i>
            </button>
            <button type="button" class="fbtn" data-accion="3d" title="Vista 3D" aria-pressed="false" aria-label="Vista 3D de Cali">
                <i data-lucide="box" class="size-6 text-white"></i>
            </button>
            <button type="button" class="fbtn" data-accion="orbitito" title="Hablar con Orbitito" aria-label="Abrir chat de Orbitito" aria-expanded="false" aria-controls="orbitito-panel">
                <i data-lucide="bot" class="size-7 text-white"></i>
            </button>
        </div>

        {{-- Botones flotantes izquierda (Figma 188:81 / 185:77) --}}
        <div class="absolute bottom-[14px] left-[14px] z-[1100] flex flex-col gap-[10px] min-[640px]:bottom-[20px] min-[640px]:left-[20px] min-[640px]:gap-[11px]">
            <button type="button" class="fbtn" data-accion="lugares" title="Ver lugares" aria-label="Ver todos los lugares" aria-expanded="false" aria-controls="lugares-panel">
                <i data-lucide="list" class="size-6 text-white"></i>
            </button>
            <button type="button" class="fbtn" data-accion="mio" title="Rutas MIO" aria-expanded="false" aria-controls="mio-panel">
                <i data-lucide="bus" class="size-6 text-white"></i>
            </button>
        </div>

        {{-- Aviso emergente --}}
        <div id="aviso" class="pointer-events-none absolute bottom-[80px] left-1/2 z-[1200] -translate-x-1/2 translate-y-3 whitespace-nowrap rounded-full border border-[#ff4991] bg-[#161b29] px-5 py-2 text-sm font-semibold text-[#dde2f5] opacity-0 shadow-[0_10px_30px_rgba(0,0,0,0.5)] transition-all duration-300"></div>
    </main>

    @auth
        @if(!Auth::user()->is_admin)
            {{-- Menú flotante para calificar un lugar --}}
            <div id="review-modal" class="mp-modal" hidden>
                <div class="mp-modal-backdrop" data-close-review-modal></div>
                <div class="mp-modal-card" role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
                    <button type="button" class="mp-modal-close" data-close-review-modal aria-label="Cerrar">✕</button>
                    <p class="mp-modal-eyebrow"><span class="mp-modal-eyebrow-dot" aria-hidden="true"></span>Tu opinión</p>
                    <h2 class="mp-modal-title" id="review-modal-title">Calificar <span data-review-place-name>este lugar</span></h2>
                    <p class="mp-modal-subtitle">Cuéntanos cómo fue tu experiencia para ayudar a otros orbitantes.</p>
                    <form class="mp-modal-form" data-review-form data-place-key="" data-place-name="">
                        <div class="mp-rate-pick" data-rate-pick role="group" aria-label="Calificación de 1 a 5 estrellas">
                            <button type="button" class="mp-rate-btn" data-rate-value="1" aria-label="1 estrella" aria-pressed="false">★</button>
                            <button type="button" class="mp-rate-btn" data-rate-value="2" aria-label="2 estrellas" aria-pressed="false">★</button>
                            <button type="button" class="mp-rate-btn" data-rate-value="3" aria-label="3 estrellas" aria-pressed="false">★</button>
                            <button type="button" class="mp-rate-btn" data-rate-value="4" aria-label="4 estrellas" aria-pressed="false">★</button>
                            <button type="button" class="mp-rate-btn" data-rate-value="5" aria-label="5 estrellas" aria-pressed="false">★</button>
                        </div>
                        <textarea class="mp-review-input" name="comment" maxlength="500" rows="3" placeholder="Escribe tu comentario (opcional)"></textarea>
                        <div class="mp-review-foot">
                            <span class="mp-review-hint" data-review-hint>Elige de 1 a 5 estrellas.</span>
                            <div class="mp-modal-actions">
                                <button type="button" class="mp-modal-cancel" data-close-review-modal>Cancelar</button>
                                <button type="submit" class="mp-review-submit">Enviar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Menú flotante de favoritos --}}
            <div id="favorites-modal" class="mp-modal" hidden>
                <div class="mp-modal-backdrop" data-close-favorites></div>
                <div class="mp-modal-card mp-favorites-card" role="dialog" aria-modal="true" aria-labelledby="favorites-modal-title">
                    <button type="button" class="mp-modal-close" data-close-favorites aria-label="Cerrar">✕</button>
                    <p class="mp-modal-eyebrow"><span class="mp-modal-eyebrow-dot" aria-hidden="true"></span>Tus lugares</p>
                    <h2 class="mp-modal-title" id="favorites-modal-title">Favoritos</h2>
                    <p class="mp-modal-subtitle" data-fav-summary>Los lugares que guardaste para volver.</p>
                    <div class="mp-fav-list" data-fav-list aria-live="polite"></div>
                </div>
            </div>
        @endif
    @endauth

    <script src="/vendor/leaflet/leaflet.js"></script>
    <script src="/vendor/lucide/lucide.min.js"></script>
    <script>
        (function () {
            var barra = document.getElementById('barra-progreso');
            var overlay = document.getElementById('pantalla-carga');
            var inicio = performance.now();
            var dur = 2400;
            var oculta = false;
            function ocultar() {
                if (oculta) { return; }
                oculta = true;
                if (barra) { barra.style.width = '100%'; }
                if (!overlay) { return; }
                setTimeout(function () {
                    overlay.classList.add('opacity-0');
                    setTimeout(function () { overlay.classList.add('hidden'); overlay.style.display = 'none'; }, 700);
                }, 220);
            }
            function animar(now) {
                if (oculta) { return; }
                var p = Math.min(0.92, ((now - inicio) / dur) * 0.92);
                if (barra) { barra.style.width = (p * 100) + '%'; }
                if (p < 0.92) { requestAnimationFrame(animar); }
            }
            requestAnimationFrame(animar);
            window.addEventListener('load', function () { setTimeout(ocultar, 1200); }, { once: true });
            setTimeout(ocultar, 5000);
        })();
    </script>
    <script>
        (function () {
            'use strict';

            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            try { if (window.lucide) { lucide.createIcons(); } } catch (e) { console.warn('lucide', e); }

            /* ----------------------------------------------------------
               Lugares reales de Cali (30)
               ---------------------------------------------------------- */
            var ICONOS = {
                musica: 'music',
                bares: 'martini',
                comida: 'utensils-crossed',
                arte: 'palette',
                eventos: 'calendar-days',
                naturaleza: 'leaf',
                ubicacion: 'map-pin'
            };

            var LUCIDE_NOMBRES = {
                music: 'Music',
                martini: 'Martini',
                'utensils-crossed': 'UtensilsCrossed',
                palette: 'Palette',
                'calendar-days': 'CalendarDays',
                leaf: 'Leaf',
                'map-pin': 'MapPin',
                clock: 'Clock',
                bus: 'Bus'
            };

            function lucideSVG(nombre, tamano) {
                var pascal = LUCIDE_NOMBRES[nombre] || 'MapPin';
                try {
                    if (window.lucide && window.lucide.icons && window.lucide.createElement && window.lucide.icons[pascal]) {
                        return window.lucide.createElement(window.lucide.icons[pascal], {
                            width: tamano || 16,
                            height: tamano || 16,
                            'stroke-width': 2,
                            'aria-hidden': 'true'
                        }).outerHTML;
                    }
                } catch (e) { /* usa el respaldo */ }
                return svgIcono(nombre);
            }

            function iconoDeCategoria(cat) {
                var c = String(cat || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                return ({ musica: 'music', bares: 'martini', comida: 'utensils-crossed', arte: 'palette', eventos: 'calendar-days', naturaleza: 'leaf' })[c] || 'map-pin';
            }

            function colorDeCategoria(cat) {
                var c = String(cat || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                return ({
                    musica: '#c94f86',
                    bares: '#c39a52',
                    comida: '#c07a52',
                    arte: '#9b6fd0',
                    eventos: '#5b8fd6',
                    naturaleza: '#5aab7b'
                })[c] || '#c39a52';
            }

            var AUTH = {
                loggedIn: {{ auth()->check() ? 'true' : 'false' }},
                name: @json(auth()->user()?->name),
                isAdmin: {{ auth()->check() && auth()->user()->is_admin ? 'true' : 'false' }},
                csrf: @json(csrf_token()),
                loginUrl: @json(route('login')),
                registerUrl: @json(route('register')),
                interactionsUrl: @json(route('places.interactions.show')),
                reviewUrl: @json(route('places.reviews.store')),
                reviewDeleteUrl: @json(route('places.reviews.destroy', ['review' => '__REVIEW__'])),
                favoriteUrl: @json(route('places.favorites.toggle')),
                favoritesUrl: @json(route('places.favorites.index')),
                adminPlacesUrl: @json(route('places.catalog')),
                adminPlaceStoreUrl: @json(route('admin.places.store')),
                adminPlaceBlockUrl: @json(route('admin.places.block')),
                adminPlaceUnblockUrl: @json(route('admin.places.unblock'))
            };

            function placeKey(nombre) {
                return String(nombre || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            }

            
            var PARCHES_BASE = @json($parchesBase);

            var ENTRADAS_BASE = {
                'Zoológico de Cali': 'pago',
                'Cristo Rey': 'gratis',
                'Museo La Tertulia': 'pago',
                'Iglesia La Ermita': 'gratis',
                'Plaza de Cayzedo': 'gratis',
                'Boulevard del Río Cali': 'gratis',
                'Barrio San Antonio': 'gratis',
                'Iglesia de San Antonio': 'gratis',
                'El Gato del Río y Gatas': 'gratis',
                'Parque del Perro': 'gratis',
                'Museo del Oro Calima': 'gratis',
                'Museo Arqueológico La Merced': 'pago',
                'Complejo religioso La Merced': 'gratis',
                'Mercado Alameda': 'gratis',
                'Plazoleta Jairo Varela': 'gratis',
                'Catedral Metropolitana de San Pedro': 'gratis',
                'Teatro Municipal Enrique Buenaventura': 'variable',
                'Estadio Olímpico Pascual Guerrero': 'variable',
                'Unidad Deportiva Panamericana': 'gratis',
                'Estadio Deportivo Cali': 'variable',
                'Coliseo El Pueblo': 'variable',
                'Jardín Botánico de Cali': 'gratis',
                'Cerro de las Tres Cruces': 'gratis',
                'Ecoparque de las Garzas': 'gratis',
                'Biblioteca Departamental Jorge Garcés Borrero': 'gratis',
                'Centro Cultural de Cali': 'gratis',
                'La Topa Tolondra': 'pago',
                'Tin Tin Deo': 'pago',
                'Centro Comercial Chipichape': 'gratis',
                'Barrio Granada': 'gratis',
                'MalaMaña Salsa Bar': 'pago',
                'Zaperoco Bar': 'pago',
                'Bourbon St. Cali': 'pago',
                'Rayuela Cervecería': 'gratis',
                'El Peñón - Bar District': 'gratis'
            };

            var PARCHES = PARCHES_BASE.slice();
            var adminDbPlaces = [];
            var blockedBaseKeys = new Set();
            var puntos = [];

            var CALI_BOUNDS = [[3.30, -76.66], [3.59, -76.39]];
            var map = L.map('mapa', {
                zoomControl: false,
                preferCanvas: true,
                maxBounds: CALI_BOUNDS,
                maxBoundsViscosity: 1.0,
                minZoom: 12
            }).setView([3.4516, -76.5320], 13);
            L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 16,
                maxZoom: 19,
                attribution: 'Tiles &copy; Esri'
            }).addTo(map);

            function escHtml(s) {
                return String(s == null ? '' : s)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function aviso(msg) {
                var el = document.getElementById('aviso');
                if (!el) return;
                el.textContent = msg;
                el.classList.remove('opacity-0', 'translate-y-3');
                el.classList.add('opacity-100', 'translate-y-0');
                clearTimeout(aviso._t);
                aviso._t = setTimeout(function () {
                    el.classList.add('opacity-0', 'translate-y-3');
                    el.classList.remove('opacity-100', 'translate-y-0');
                }, 2200);
            }

            async function fetchJSON(url, opts) {
                opts = opts || {};
                var headers = Object.assign({
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': AUTH.csrf
                }, opts.headers || {});
                var res = await fetch(url, Object.assign({}, opts, { headers: headers }));
                var data = await res.json().catch(function () { return {}; });
                if (!res.ok) {
                    var err = new Error((data && (data.message || data.error)) || 'Error en la solicitud.');
                    err.data = data;
                    err.status = res.status;
                    throw err;
                }
                return data;
            }

            function svgIcono(nombre) {
                var iconos = {
                    music: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
                    martini: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 22h8"/><path d="M12 11v11"/><path d="m19 3-7 8-7-8Z"/></svg>',
                    'utensils-crossed': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 2-2.3 2.3a3 3 0 0 0 0 4.2l1.8 1.8a3 3 0 0 0 4.2 0L22 8"/><path d="M15 15 3.3 3.3a4.2 4.2 0 0 0 0 6l7.3 7.3c.7.7 2 .7 2.8 0L15 15Zm0 0 7 7"/><path d="m2.1 21.8 6.4-6.3"/><path d="m19 5-7 7"/></svg>',
                    palette: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>',
                    'calendar-days': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>',
                    leaf: '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
                    'map-pin': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>'
                };
                return iconos[nombre] || iconos['map-pin'];
            }

            function marcadorHTML(p) {
                var color = colorDeCategoria(p.c);
                return '<div class="mp-marker" style="--m:' + color + '">' +
                    '<span class="mp-marker-pin">' + lucideSVG(iconoDeCategoria(p.c), 16) + '</span>' +
                '</div>';
            }

            function iconoMarcador(tipo, iconName, categoria) {
                var color = colorDeCategoria(categoria || '');
                var html = '<div class="mp-marker" style="--m:' + color + '">' +
                    '<span class="mp-marker-pin">' + lucideSVG(iconName || 'map-pin', 16) + '</span>' +
                '</div>';
                return L.divIcon({ className: 'mp-marker-wrap', html: html, iconSize: [38, 38], iconAnchor: [19, 19], popupAnchor: [0, -16] });
            }

            function popupOpciones() {
                return { className: 'mp-popup-shell', closeButton: false, maxWidth: 460, minWidth: 300, autoPanPadding: [30, 60] };
            }

            function estrellasHTML(valor) {
                var v = Math.max(0, Math.min(5, Number(valor) || 0));
                var out = '';
                for (var i = 1; i <= 5; i++) {
                    out += '<span class="' + (i <= Math.round(v) ? 'is-on' : '') + '">★</span>';
                }
                return out;
            }

            function popupLugar(raw) {
                var p = normalizarLugar(raw);
                var key = placeKey(p.n);
                var direccion = p.a || 'Cali, Valle del Cauca';
                var mio = p.m || 'Consulta rutas MIO cercanas en la app.';

                function filaInfo(icono, etiqueta, valor) {
                    return '<li class="mp-popup-fact">' +
                        '<span class="mp-popup-fact-ico">' + lucideSVG(icono, 15) + '</span>' +
                        '<span class="mp-popup-fact-body">' +
                            '<span class="mp-popup-fact-label">' + escHtml(etiqueta) + '</span>' +
                            '<span class="mp-popup-fact-value">' + escHtml(valor) + '</span>' +
                        '</span>' +
                    '</li>';
                }

                return '<div class="mp-popup-wrap">' +
                    '<div class="mp-popup-card">' +
                        '<button type="button" class="mp-popup-close" data-close-popup aria-label="Cerrar">✕</button>' +
                        '<h3 class="mp-popup-title">' + escHtml(p.n) + '</h3>' +
                        '<p class="mp-popup-desc">' + escHtml(p.d) + '</p>' +
                        '<ul class="mp-popup-facts">' +
                            filaInfo('clock', 'Horario', p.h || 'Horario no disponible') +
                            filaInfo('map-pin', 'Dirección', direccion) +
                            filaInfo('bus', 'Rutas MIO', mio) +
                        '</ul>' +
                        '<div class="mp-popup-interactions" data-place-key="' + escHtml(key) + '" data-place-name="' + escHtml(p.n) + '">' +
                            '<div class="mp-social-top">' +
                                '<div class="mp-rating">' +
                                    '<div class="mp-stars" data-stars>' + estrellasHTML(0) + '</div>' +
                                    '<span class="mp-rating-text" data-rating-text>Sin calificaciones</span>' +
                                '</div>' +
                                (AUTH.loggedIn && !AUTH.isAdmin
                                    ? '<button type="button" class="mp-fav-btn" data-fav-btn data-place-key="' + escHtml(key) + '" data-place-name="' + escHtml(p.n) + '" aria-pressed="false" aria-label="Guardar en favoritos">' +
                                        '<span class="mp-fav-icon" aria-hidden="true">♡</span><span data-fav-label>Guardar</span>' +
                                    '</button>'
                                    : '') +
                            '</div>' +
                            (AUTH.loggedIn && !AUTH.isAdmin
                                ? '<button type="button" class="mp-rate-open" data-open-review data-place-key="' + escHtml(key) + '" data-place-name="' + escHtml(p.n) + '">' +
                                    '<span class="mp-rate-open-icon" aria-hidden="true">★</span><span data-rate-open-label>Calificar</span>' +
                                '</button>'
                                : '') +
                            '<div class="mp-reviews" data-reviews></div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="mp-popup-decor"><img class="mp-popup-decor-img" src="/assets/figma/lugar-popup-decor.png" alt="" loading="lazy"></div>' +
                '</div>';
            }

            async function cargarInteraccionLugar(nombreLugar) {
                var key = placeKey(nombreLugar);
                var el = document.querySelector('.mp-popup-interactions[data-place-key="' + CSS.escape(key) + '"]');
                if (!el) return;
                try {
                    var url = AUTH.interactionsUrl + '?place_key=' + encodeURIComponent(key) + '&place_name=' + encodeURIComponent(nombreLugar);
                    var data = await fetchJSON(url, { method: 'GET', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    renderInteraccionLugar(el, data);
                } catch (e) {
                    // silencioso
                }
            }

            var reviewModal = document.getElementById('review-modal');
            var reviewModalForm = reviewModal ? reviewModal.querySelector('[data-review-form]') : null;
            var reviewModalTimer = null;

            function abrirModalCalificar(container) {
                if (!reviewModal || !reviewModalForm || !container) { return; }
                if (reviewModalTimer) { clearTimeout(reviewModalTimer); reviewModalTimer = null; }

                var data = container._data || {};
                var myReview = data.my_review || null;
                var placeKey = container.getAttribute('data-place-key') || '';
                var placeName = container.getAttribute('data-place-name') || '';

                reviewModalForm.setAttribute('data-place-key', placeKey);
                reviewModalForm.setAttribute('data-place-name', placeName);
                reviewModalForm._rating = Number(myReview ? myReview.rating : 0);

                var nameEl = reviewModal.querySelector('[data-review-place-name]');
                if (nameEl) { nameEl.textContent = placeName || 'este lugar'; }

                var textarea = reviewModalForm.querySelector('textarea[name="comment"]');
                if (textarea) {
                    textarea.value = myReview ? (myReview.comment || '') : '';
                    textarea.dataset.touched = '';
                }

                syncRatePick(reviewModalForm);

                var hint = reviewModalForm.querySelector('[data-review-hint]');
                if (hint) {
                    hint.textContent = myReview ? 'Ya calificaste este lugar. Puedes actualizar tu reseña.' : 'Elige de 1 a 5 estrellas.';
                    hint.className = 'mp-review-hint' + (myReview ? ' is-ok' : '');
                }

                var submit = reviewModalForm.querySelector('.mp-review-submit');
                if (submit) { submit.textContent = myReview ? 'Actualizar' : 'Enviar'; }

                reviewModal.hidden = false;
                void reviewModal.offsetWidth;
                reviewModal.classList.add('is-open');
                document.body.classList.add('mp-modal-open');

                setTimeout(function () {
                    if (textarea) { textarea.focus({ preventScroll: true }); }
                }, reduceMotion ? 0 : 140);
            }

            function cerrarModalCalificar() {
                if (!reviewModal || reviewModal.hidden) { return; }
                reviewModal.classList.remove('is-open');
                document.body.classList.remove('mp-modal-open');
                if (reviewModalTimer) { clearTimeout(reviewModalTimer); }
                reviewModalTimer = setTimeout(function () {
                    reviewModal.hidden = true;
                    reviewModalTimer = null;
                }, reduceMotion ? 0 : 240);
            }

            var favoritesModal = document.getElementById('favorites-modal');
            var favoritesList = favoritesModal ? favoritesModal.querySelector('[data-fav-list]') : null;
            var favoritesTimer = null;

            function abrirFavoritos() {
                if (!favoritesModal || !favoritesList) { return; }
                cerrarMenu();
                if (favoritesTimer) { clearTimeout(favoritesTimer); favoritesTimer = null; }
                favoritesList.innerHTML = '<p class="mp-fav-loading">Cargando tus favoritos…</p>';
                var summary = favoritesModal.querySelector('[data-fav-summary]');
                if (summary) { summary.textContent = 'Los lugares que guardaste para volver.'; }
                favoritesModal.hidden = false;
                void favoritesModal.offsetWidth;
                favoritesModal.classList.add('is-open');
                document.body.classList.add('mp-modal-open');

                fetchJSON(AUTH.favoritesUrl, { method: 'GET' })
                    .then(function (data) { pintarFavoritos((data && data.favorites) || []); })
                    .catch(function () {
                        if (!favoritesList) { return; }
                        favoritesList.innerHTML = '<p class="mp-fav-loading is-error">No pudimos cargar tus favoritos. Intenta de nuevo.</p>';
                    });
            }

            function pintarFavoritos(favs) {
                if (!favoritesList) { return; }
                var summary = favoritesModal.querySelector('[data-fav-summary]');
                if (summary) {
                    summary.textContent = favs.length
                        ? favs.length + (favs.length === 1 ? ' lugar guardado' : ' lugares guardados')
                        : 'Los lugares que guardaste para volver.';
                }
                if (!favs.length) {
                    favoritesList.innerHTML = '<div class="mp-fav-empty">' +
                        '<span class="mp-fav-empty-icon" aria-hidden="true"><i data-lucide="heart" class="size-5"></i></span>' +
                        '<p class="mp-fav-empty-title">Aún no tienes favoritos</p>' +
                        '<p class="mp-fav-empty-text">Toca el corazón de un lugar para guardarlo aquí.</p>' +
                    '</div>';
                } else {
                    favoritesList.innerHTML = favs.map(function (f) {
                        var p = PARCHES.find(function (x) { return placeKey(x.n) === f.place_key; });
                        var nombre = p ? p.n : f.place_name;
                        var categoria = p ? (p.c || '') : '';
                        var direccion = p ? (p.a || '') : '';
                        var icono = iconoDeCategoria(categoria);
                        var color = colorDeCategoria(categoria);
                        var meta = [categoria, direccion].filter(function (v) { return !!v; }).join(' · ') || 'Lugar favorito';
                        return '<button type="button" class="mp-fav-item" data-fav-name="' + escHtml(nombre) + '">' +
                            '<span class="mp-fav-item-icon" style="color:' + color + '" aria-hidden="true"><i data-lucide="' + icono + '" class="size-4"></i></span>' +
                            '<span class="mp-fav-item-body">' +
                                '<span class="mp-fav-item-name">' + escHtml(nombre) + '</span>' +
                                '<span class="mp-fav-item-meta">' + escHtml(meta) + '</span>' +
                            '</span>' +
                            '<span class="mp-fav-item-arrow" aria-hidden="true">→</span>' +
                        '</button>';
                    }).join('');
                }
                try { if (window.lucide) { lucide.createIcons({ nodes: [favoritesList] }); } } catch (e) {}
            }

            function cerrarFavoritos() {
                if (!favoritesModal || favoritesModal.hidden) { return; }
                favoritesModal.classList.remove('is-open');
                document.body.classList.remove('mp-modal-open');
                if (favoritesTimer) { clearTimeout(favoritesTimer); }
                favoritesTimer = setTimeout(function () {
                    favoritesModal.hidden = true;
                    favoritesTimer = null;
                }, reduceMotion ? 0 : 240);
            }

            function renderInteraccionLugar(container, data) {
                if (!container || !data) return;
                container._data = data;

                var stars = container.querySelector('[data-stars]');
                var ratingText = container.querySelector('[data-rating-text]');
                if (stars) stars.innerHTML = estrellasHTML(data.average_rating || 0);
                if (ratingText) {
                    var count = Number(data.reviews_count || 0);
                    ratingText.textContent = count > 0 ? (Number(data.average_rating || 0).toFixed(1) + ' · ' + count + (count === 1 ? ' reseña' : ' reseñas')) : 'Sin calificaciones';
                }

                var favBtn = container.querySelector('[data-fav-btn]');
                if (favBtn) {
                    favBtn.classList.toggle('is-active', !!data.is_favorite);
                    favBtn.setAttribute('aria-pressed', data.is_favorite ? 'true' : 'false');
                    var favLabel = favBtn.querySelector('[data-fav-label]');
                    if (favLabel) favLabel.textContent = data.is_favorite ? 'Guardado' : 'Guardar';
                    var icon = favBtn.querySelector('.mp-fav-icon');
                    if (icon) icon.textContent = data.is_favorite ? '♥' : '♡';
                }

                var rateLabel = container.querySelector('[data-rate-open-label]');
                if (rateLabel) { rateLabel.textContent = data.my_review ? 'Editar reseña' : 'Calificar'; }

                var list = container.querySelector('[data-reviews]');
                if (list) {
                    var reviews = data.reviews || [];
                    if (!reviews.length) {
                        var emptyMsg = (AUTH.loggedIn && !AUTH.isAdmin)
                            ? 'Aún no hay reseñas. ¡Sé la primera persona en calificar!'
                            : 'Aún no hay reseñas de este lugar.';
                        list.innerHTML = '<p class="mp-reviews-empty">' + emptyMsg + '</p>';
                    } else {
                        list.innerHTML = reviews.map(function (r) {
                            var canDelete = !!r.can_delete;
                            var initial = String(r.user_name || 'U').trim().charAt(0).toUpperCase() || 'U';
                            return '<article class="mp-review-item">' +
                                '<div class="mp-review-avatar" aria-hidden="true">' + escHtml(initial) + '</div>' +
                                '<div class="mp-review-body">' +
                                    '<div class="mp-review-head">' +
                                        '<span class="mp-review-name">' + escHtml(r.user_name || 'Usuario') + (r.is_mine ? ' <span class="mp-review-you">Tú</span>' : '') + '</span>' +
                                        '<span class="mp-review-stars" aria-label="' + Number(r.rating || 0) + ' de 5 estrellas">' + estrellasHTML(r.rating) + '</span>' +
                                        (canDelete ? '<button type="button" class="mp-review-remove" data-delete-review-id="' + escHtml(r.id) + '" data-place-key="' + escHtml(data.place_key || '') + '" data-place-name="' + escHtml(data.place_name || '') + '" aria-label="Eliminar reseña" title="Eliminar reseña">×</button>' : '') +
                                    '</div>' +
                                    (r.comment ? '<p class="mp-review-comment">' + escHtml(r.comment) + '</p>' : '') +
                                    '<div class="mp-review-meta">' +
                                        '<span>' + escHtml(r.created_at || '') + '</span>' +
                                    '</div>' +
                                '</div>' +
                            '</article>';
                        }).join('');
                    }
                }
                try { if (window.lucide) { lucide.createIcons({ nodes: [container.closest('.leaflet-popup-content') || container] }); } } catch(e) {}
                try {
                    if (map && map._popup && map._popup.isOpen && map._popup.isOpen() && typeof map._popup._adjustPan === 'function') {
                        map._popup._adjustPan();
                    }
                } catch (e) {}
            }

            function syncRatePick(form) {
                var rating = Number(form._rating || 0);
                Array.prototype.forEach.call(form.querySelectorAll('[data-rate-value]'), function (btn) {
                    var v = Number(btn.getAttribute('data-rate-value') || 0);
                    var isOn = v <= rating;
                    btn.classList.toggle('is-active', isOn);
                    btn.setAttribute('aria-pressed', isOn ? 'true' : 'false');
                });
            }

            document.addEventListener('click', async function (e) {
                var closeBtn = e.target.closest('[data-close-popup]');
                if (closeBtn) {
                    var popupEl = closeBtn.closest('.leaflet-popup');
                    if (popupEl && map && map.closePopup) { map.closePopup(); return; }
                    var popup3d = closeBtn.closest('.maplibregl-popup');
                    if (popup3d && mapa3d) {
                        marcadores3d.forEach(function (m) {
                            try { var pop = m.marcador.getPopup(); if (pop && pop.isOpen()) { pop.remove(); } } catch (err) {}
                        });
                        try { if (marcadorUbicacion3d) { var popU = marcadorUbicacion3d.getPopup(); if (popU && popU.isOpen()) { popU.remove(); } } } catch (err) {}
                    }
                    return;
                }

                var openFavoritesBtn = e.target.closest('[data-open-favorites]');
                if (openFavoritesBtn) {
                    e.preventDefault();
                    abrirFavoritos();
                    return;
                }

                var closeFavoritesBtn = e.target.closest('[data-close-favorites]');
                if (closeFavoritesBtn) {
                    e.preventDefault();
                    cerrarFavoritos();
                    return;
                }

                var favItem = e.target.closest('[data-fav-name]');
                if (favItem) {
                    e.preventDefault();
                    var favName = favItem.getAttribute('data-fav-name') || '';
                    var favPlace = PARCHES.find(function (x) { return x.n === favName; });
                    cerrarFavoritos();
                    cerrarMenu();
                    if (favPlace) { enfocarLugar(favPlace.lat, favPlace.lng, favPlace.n, true); }
                    return;
                }

                var openReviewBtn = e.target.closest('[data-open-review]');
                if (openReviewBtn) {
                    e.preventDefault();
                    if (!AUTH.loggedIn) { window.location.href = AUTH.loginUrl; return; }
                    abrirModalCalificar(openReviewBtn.closest('.mp-popup-interactions'));
                    return;
                }

                var closeReviewBtn = e.target.closest('[data-close-review-modal]');
                if (closeReviewBtn) {
                    e.preventDefault();
                    cerrarModalCalificar();
                    return;
                }

                var rateBtn = e.target.closest('[data-rate-value]');
                if (rateBtn) {
                    var form = rateBtn.closest('[data-review-form]');
                    if (!form) return;
                    form._rating = Number(rateBtn.getAttribute('data-rate-value') || 0);
                    syncRatePick(form);
                    var hint = form.querySelector('[data-review-hint]');
                    if (hint) { hint.textContent = 'Calificación: ' + form._rating + '/5'; hint.className = 'mp-review-hint'; }
                    return;
                }

                var favBtn = e.target.closest('[data-fav-btn]');
                if (favBtn) {
                    e.preventDefault();
                    if (!AUTH.loggedIn) { window.location.href = AUTH.loginUrl; return; }
                    favBtn.disabled = true;
                    try {
                        var data = await fetchJSON(AUTH.favoriteUrl, { method: 'POST', body: JSON.stringify({ place_key: favBtn.getAttribute('data-place-key'), place_name: favBtn.getAttribute('data-place-name') }) });
                        favBtn.classList.toggle('is-active', !!data.is_favorite);
                        favBtn.setAttribute('aria-pressed', data.is_favorite ? 'true' : 'false');
                        var favLabel = favBtn.querySelector('[data-fav-label]');
                        if (favLabel) favLabel.textContent = data.is_favorite ? 'Guardado' : 'Guardar';
                        var icon = favBtn.querySelector('.mp-fav-icon');
                        if (icon) icon.textContent = data.is_favorite ? '♥' : '♡';
                        favBtn.classList.remove('is-pop');
                        void favBtn.offsetWidth;
                        favBtn.classList.add('is-pop');
                        aviso(data.message || (data.is_favorite ? 'Guardado.' : 'Quitado.'));
                    } catch (err) { aviso(err.message || 'No se pudo guardar.'); }
                    finally { favBtn.disabled = false; }
                    return;
                }

                var delReview = e.target.closest('[data-delete-review-id]');
                if (delReview) {
                    e.preventDefault();
                    if (!confirm('¿Eliminar esta reseña?')) return;
                    delReview.disabled = true;
                    try {
                        var reviewId = delReview.getAttribute('data-delete-review-id');
                        var deleteUrl = AUTH.isAdmin
                            ? '/admin/reviews/' + encodeURIComponent(reviewId)
                            : AUTH.reviewDeleteUrl.replace('__REVIEW__', encodeURIComponent(reviewId));
                        var d = await fetchJSON(deleteUrl, { method: 'DELETE' });
                        aviso(d.message || 'Reseña eliminada.');
                        if (d && typeof d.reviews !== 'undefined') {
                            var container = document.querySelector('.mp-popup-interactions[data-place-key="' + CSS.escape(delReview.getAttribute('data-place-key') || '') + '"]');
                            if (container) { renderInteraccionLugar(container, d); }
                        } else {
                            await cargarInteraccionLugar(delReview.getAttribute('data-place-name') || '');
                        }
                    } catch (err) { aviso(err.message || 'No se pudo eliminar la reseña.'); }
                    finally { delReview.disabled = false; }
                    return;
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    cerrarModalCalificar();
                    cerrarFavoritos();
                }
            });

            document.addEventListener('submit', async function (e) {
                var form = e.target.closest('[data-review-form]');
                if (!form) return;
                e.preventDefault();
                if (!AUTH.loggedIn) { window.location.href = AUTH.loginUrl; return; }
                var rating = Number(form._rating || 0);
                var hint = form.querySelector('[data-review-hint]');
                if (rating < 1 || rating > 5) {
                    if (hint) { hint.textContent = 'Selecciona una calificación de 1 a 5 estrellas.'; hint.className = 'mp-review-hint is-error'; }
                    return;
                }
                var btn = form.querySelector('.mp-review-submit');
                if (btn) btn.disabled = true;
                if (hint) { hint.textContent = 'Guardando...'; hint.className = 'mp-review-hint'; }
                try {
                    var payload = {
                        place_key: form.getAttribute('data-place-key'),
                        place_name: form.getAttribute('data-place-name'),
                        rating: rating,
                        comment: (form.querySelector('textarea[name="comment"]') || {}).value || ''
                    };
                    var data = await fetchJSON(AUTH.reviewUrl, { method: 'POST', body: JSON.stringify(payload) });
                    var ta = form.querySelector('textarea[name="comment"]');
                    if (ta) ta.dataset.touched = '1';
                    var container = document.querySelector('.mp-popup-interactions[data-place-key="' + CSS.escape(payload.place_key || '') + '"]');
                    if (container) { renderInteraccionLugar(container, data); }
                    cerrarModalCalificar();
                    aviso(data.message || 'Reseña guardada.');
                } catch (err) {
                    if (hint) { hint.textContent = err.message || 'No se pudo guardar la reseña.'; hint.className = 'mp-review-hint is-error'; }
                } finally {
                    if (btn) btn.disabled = false;
                }
            });

            function normalizarLugar(raw) {
                return {
                    id: raw.id || null,
                    source: raw.source || 'base',
                    n: raw.n || raw.name,
                    c: raw.c || raw.category,
                    lat: Number(raw.lat),
                    lng: Number(raw.lng),
                    t: raw.t || raw.type || 'pink',
                    i: raw.i || raw.icon || 'music',
                    d: raw.d || raw.description || '',
                    h: raw.h || raw.hours || '',
                    a: raw.a || raw.address || '',
                    m: raw.m || raw.mio || '',
                    e: raw.e || raw.entry || 'consultar',
                    img: raw.img || raw.image_url || ''
                };
            }
            function lugarKey(p) { return p.source === 'db' ? ('db-' + p.id) : placeKey(p.n); }
            function construirParches() {
                var base = PARCHES_BASE.map(function (p) {
                    return normalizarLugar(Object.assign({ source: 'base', e: p.e || ENTRADAS_BASE[p.n] || 'consultar' }, p));
                }).filter(function (p) { return !blockedBaseKeys.has(placeKey(p.n)); });
                var db = adminDbPlaces.map(function (p) { return normalizarLugar(Object.assign({source:'db'}, p)); });
                PARCHES = base.concat(db);
            }
            var limitesVuelo = null;
            var vueloTiempo = null;

            function restaurarLimitesVuelo() {
                if (!limitesVuelo) return;
                clearTimeout(vueloTiempo);
                vueloTiempo = null;
                map.options.maxBounds = limitesVuelo;
                limitesVuelo = null;
                if (!map.listens('moveend', map._panInsideMaxBounds)) {
                    map.on('moveend', map._panInsideMaxBounds);
                }
            }

            function volarLugar(lat, lng, zoomDestino) {
                var referencia = map.options.maxBounds || limitesVuelo;
                var destino = L.latLng(lat, lng);
                if (referencia) {
                    destino = map._limitCenter(destino, zoomDestino, referencia);
                }

                if (reduceMotion) {
                    map.setView(destino, zoomDestino, { animate: false });
                    return;
                }

                if (!limitesVuelo && map.options.maxBounds) {
                    limitesVuelo = map.options.maxBounds;
                    map.off('moveend', map._panInsideMaxBounds);
                    map.options.maxBounds = null;
                }

                map.off('moveend', restaurarLimitesVuelo);
                map.once('moveend', restaurarLimitesVuelo);
                clearTimeout(vueloTiempo);
                vueloTiempo = setTimeout(restaurarLimitesVuelo, 1400);

                map.flyTo(destino, zoomDestino, { duration: 0.8, easeLinearity: 0.25 });
            }

            function crearPuntos() {
                if (puntos && puntos.length) {
                    puntos.forEach(function (pt) { if (map && pt.marker) { map.removeLayer(pt.marker); } });
                }
                puntos = PARCHES.map(function (p) {
                    var marker = L.marker([p.lat, p.lng], { icon: iconoMarcador(p.t, iconoDeCategoria(p.c), p.c) });
                    marker.bindPopup(popupLugar(p), popupOpciones());
                    marker.on('popupopen', function () { cargarInteraccionLugar(p.n); });
                    marker.on('click', function () {
                        marker.setPopupContent(popupLugar(p));
                        cargarInteraccionLugar(p.n);
                        var zoomDestino = map.getZoom() < 15 ? 15 : map.getZoom();
                        volarLugar(p.lat, p.lng, zoomDestino);
                    });
                    marker.addTo(map);
                    return { marker: marker, datos: p };
                });
            }

            construirParches();
            crearPuntos();

            /* ----------------------------------------------------------
               Filtros: buscador + categorías
               ---------------------------------------------------------- */

            function normalizarBusqueda(texto) {
                return String(texto == null ? '' : texto)
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '');
            }

            function coincideParche(p, q, cat) {
                var nombre = normalizarBusqueda(p.n);
                var termino = normalizarBusqueda(q);
                return (!cat || p.c === cat) && (!termino || nombre.indexOf(termino) !== -1);
            }

            function cargarLugaresAdmin() {
                return fetchJSON(AUTH.adminPlacesUrl, { method: 'GET', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (data) {
                        adminDbPlaces = (data.places || []).map(function (p) { return Object.assign({}, p, { source: 'db' }); });
                        blockedBaseKeys = new Set((data.blocked || []).map(function (b) { return b.place_key; }));
                        construirParches();
                        crearPuntos();
                        aplicarFiltros(true);
                        renderAdminPlacesList(data);
                    })
                    .catch(function (e) { console.warn('No se pudieron cargar lugares admin', e); });
            }

            function renderAdminPlacesList(data) {
                var list = document.getElementById('admin-places-list');
                var count = document.getElementById('admin-places-count');
                if (!list) { return; }
                var db = (data && data.places) || adminDbPlaces;
                var blocked = (data && data.blocked) || Array.from(blockedBaseKeys).map(function (k) { return { place_key: k, place_name: k }; });
                var base = PARCHES_BASE.map(function (p) { return { key: placeKey(p.n), name: p.n, blocked: blockedBaseKeys.has(placeKey(p.n)) }; });
                var total = db.length + blocked.length;
                if (count) { count.textContent = total + ' cambios'; }
                var html = '';
                if (db.length) {
                    html += '<p class="text-[11px] uppercase tracking-[0.8px] text-[#ffb95f]/80">Agregados por admin</p>';
                    html += db.map(function (p) {
                        return '<div class="flex items-center justify-between gap-3 rounded-xl border border-white/8 bg-white/[0.03] px-3 py-2">' +
                            '<div class="min-w-0"><p class="truncate text-sm text-white">' + escHtml(p.name) + '</p><p class="text-[11px] text-white/40">' + escHtml(p.category) + '</p></div>' +
                            '<button type="button" class="admin-delete-place shrink-0 rounded-lg border border-red-400/25 bg-red-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-red-200 hover:bg-red-500/20" data-delete-place-id="' + escHtml(p.id) + '">Quitar</button>' +
                        '</div>';
                    }).join('');
                }
                if (blocked.length) {
                    html += '<p class="mt-2 text-[11px] uppercase tracking-[0.8px] text-white/45">Lugares base ocultos</p>';
                    html += blocked.map(function (p) {
                        return '<div class="flex items-center justify-between gap-3 rounded-xl border border-white/8 bg-white/[0.03] px-3 py-2">' +
                            '<p class="truncate text-sm text-white/70 line-through">' + escHtml(p.place_name || p.place_key) + '</p>' +
                            '<button type="button" class="admin-unblock-place shrink-0 rounded-lg border border-emerald-400/25 bg-emerald-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-emerald-200 hover:bg-emerald-500/20" data-unblock-key="' + escHtml(p.place_key) + '">Restaurar</button>' +
                        '</div>';
                    }).join('');
                }
                html += '<p class="mt-2 text-[11px] uppercase tracking-[0.8px] text-white/45">Ocultar lugar base</p>';
                html += '<div class="max-h-44 space-y-1 overflow-auto pr-1">' + base.filter(function(p){return !p.blocked;}).map(function (p) {
                    return '<div class="flex items-center justify-between gap-2 rounded-lg px-1 py-1">' +
                        '<p class="truncate text-sm text-white/75">' + escHtml(p.name) + '</p>' +
                        '<button type="button" class="admin-block-place shrink-0 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-[11px] font-semibold text-white/75 hover:bg-white/10" data-block-key="' + escHtml(p.key) + '" data-block-name="' + escHtml(p.name) + '">Quitar</button>' +
                    '</div>';
                }).join('') + '</div>';
                list.innerHTML = html || '<p class="text-sm text-white/45">Sin cambios.</p>';
            }

            function refrescarMarcadores3d() {
                if (!mapa3d || !marcadores3d.length) { return; }
                var q = (buscador ? buscador.value : '').trim().toLowerCase();
                var cat = categorias ? categorias.value : '';
                marcadores3d.forEach(function (m) {
                    var visible = coincideParche(m.datos, q, cat);
                    if (visible && !m.enMapa) { m.marcador.addTo(mapa3d); m.enMapa = true; }
                    else if (!visible && m.enMapa) { m.marcador.remove(); m.enMapa = false; }
                });
            }
            function construirMarcadores3d() {
                if (!mapa3d || !window.maplibregl) return;
                marcadores3d.forEach(function (m) { try { m.marcador.remove(); } catch(e) {} });
                marcadores3d = PARCHES.map(function (p) {
                    var el = document.createElement('div');
                    el.innerHTML = marcadorHTML(p);
                    var marker = new maplibregl.Marker({ element: el.firstChild, anchor: 'bottom' })
                        .setLngLat([p.lng, p.lat])
                        .setPopup(new maplibregl.Popup({ offset: 18, closeButton: false, className: 'orbita-popup mp-popup-shell-3d', maxWidth: '460px' }).setHTML(popupLugar(p)));
                    el.firstChild.addEventListener('click', function () { setTimeout(function () { cargarInteraccionLugar(p.n); }, 0); });
                    return { marcador: marker, enMapa: false, datos: p };
                });
            }

            /* Estilo vectorial oscuro con edificios extruidos y relieve de Cali */
            function estiloCali3d() {
                var fuenteOsm = {
                    type: 'vector',
                    url: 'https://tiles.openfreemap.org/planet',
                    maxzoom: 14,
                    attribution: '© OpenStreetMap · OpenFreeMap'
                };
                var fuenteTerreno = {
                    type: 'raster-dem',
                    tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                    tileSize: 256,
                    encoding: 'terrarium',
                    minzoom: 0,
                    maxzoom: 14,
                    attribution: 'Relieve: Mapzen · SRTM'
                };
                var filtroViaMenor = ['match', ['get', 'class'], ['minor', 'service', 'track'], true, false];
                var filtroViaMayor = ['match', ['get', 'class'], ['primary', 'secondary', 'tertiary', 'trunk'], true, false];
                var filtroAutopista = ['==', ['get', 'class'], 'motorway'];
                return {
                    version: 8,
                    name: 'Órbita · Cali 3D',
                    glyphs: 'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',
                    sources: { openmaptiles: fuenteOsm, terrain: fuenteTerreno },
                    light: { anchor: 'viewport', color: '#e6efff', intensity: 0.4, position: [1.4, 205, 40] },
                    sky: {
                        'sky-color': '#060b1a',
                        'sky-horizon-blend': 0.85,
                        'horizon-color': '#332a55',
                        'horizon-fog-blend': 0.55,
                        'fog-color': '#101a32',
                        'fog-ground-blend': 0.72
                    },
                    layers: [
                        { id: 'fondo', type: 'background', paint: { 'background-color': '#080e1c' } },
                        {
                            id: 'relieve', type: 'hillshade', source: 'terrain',
                            paint: {
                                'hillshade-shadow-color': '#02040a',
                                'hillshade-highlight-color': '#4b6397',
                                'hillshade-accent-color': '#16223d',
                                'hillshade-exaggeration': 0.45
                            }
                        },
                        {
                            id: 'uso-residencial', type: 'fill', source: 'openmaptiles', 'source-layer': 'landuse',
                            filter: ['==', ['get', 'class'], 'residential'],
                            paint: { 'fill-color': '#0e1730', 'fill-opacity': 0.92 }
                        },
                        {
                            id: 'uso-comercial', type: 'fill', source: 'openmaptiles', 'source-layer': 'landuse',
                            filter: ['==', ['get', 'class'], 'commercial'],
                            paint: { 'fill-color': '#141f3b', 'fill-opacity': 0.88 }
                        },
                        {
                            id: 'uso-industrial', type: 'fill', source: 'openmaptiles', 'source-layer': 'landuse',
                            filter: ['==', ['get', 'class'], 'industrial'],
                            paint: { 'fill-color': '#101c33', 'fill-opacity': 0.88 }
                        },
                        {
                            id: 'uso-verde', type: 'fill', source: 'openmaptiles', 'source-layer': 'landuse',
                            filter: ['match', ['get', 'class'], ['park', 'grass', 'garden', 'playground', 'cemetery'], true, false],
                            paint: { 'fill-color': '#0d2a23', 'fill-opacity': 0.92 }
                        },
                        {
                            id: 'uso-deportivo', type: 'fill', source: 'openmaptiles', 'source-layer': 'landuse',
                            filter: ['match', ['get', 'class'], ['pitch', 'stadium'], true, false],
                            paint: { 'fill-color': '#0f2533', 'fill-opacity': 0.92 }
                        },
                        {
                            id: 'bosque', type: 'fill', source: 'openmaptiles', 'source-layer': 'landcover',
                            filter: ['==', ['get', 'class'], 'wood'],
                            paint: { 'fill-color': '#0b241f', 'fill-opacity': 0.78 }
                        },
                        {
                            id: 'arena', type: 'fill', source: 'openmaptiles', 'source-layer': 'landcover',
                            filter: ['==', ['get', 'class'], 'sand'],
                            paint: { 'fill-color': '#1a1a28', 'fill-opacity': 0.7 }
                        },
                        {
                            id: 'agua', type: 'fill', source: 'openmaptiles', 'source-layer': 'water',
                            filter: ['match', ['geometry-type'], ['MultiPolygon', 'Polygon'], true, false],
                            paint: { 'fill-color': '#08203e', 'fill-opacity': 0.96 }
                        },
                        {
                            id: 'agua-borde', type: 'line', source: 'openmaptiles', 'source-layer': 'water',
                            paint: {
                                'line-color': '#2a5a96',
                                'line-width': ['interpolate', ['linear'], ['zoom'], 12, 0.4, 17, 1.3],
                                'line-opacity': 0.7
                            }
                        },
                        {
                            id: 'rio', type: 'line', source: 'openmaptiles', 'source-layer': 'waterway',
                            paint: {
                                'line-color': '#0c2a50',
                                'line-width': ['interpolate', ['linear'], ['zoom'], 12, 1, 18, 3.5],
                                'line-opacity': 0.9
                            }
                        },
                        {
                            id: 'aeropuerto-area', type: 'fill', source: 'openmaptiles', 'source-layer': 'aeroway',
                            filter: ['match', ['get', 'class'], ['runway', 'taxiway', 'apron'], true, false],
                            paint: { 'fill-color': '#151d31' }
                        },
                        {
                            id: 'via-menor-casing', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 12, filter: filtroViaMenor,
                            layout: { 'line-cap': 'round', 'line-join': 'round' },
                            paint: {
                                'line-color': '#070c18',
                                'line-width': ['interpolate', ['exponential', 1.5], ['zoom'], 13, 1.8, 20, 15]
                            }
                        },
                        {
                            id: 'via-menor', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 12, filter: filtroViaMenor,
                            layout: { 'line-cap': 'round', 'line-join': 'round' },
                            paint: {
                                'line-color': '#1c2546',
                                'line-width': ['interpolate', ['exponential', 1.5], ['zoom'], 13, 1, 20, 10]
                            }
                        },
                        {
                            id: 'via-mayor-casing', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 11, filter: filtroViaMayor,
                            layout: { 'line-cap': 'round', 'line-join': 'round' },
                            paint: {
                                'line-color': '#090f1e',
                                'line-width': ['interpolate', ['exponential', 1.35], ['zoom'], 11, 2.5, 20, 26]
                            }
                        },
                        {
                            id: 'via-mayor', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 11, filter: filtroViaMayor,
                            layout: { 'line-cap': 'round', 'line-join': 'round' },
                            paint: {
                                'line-color': '#2e3a69',
                                'line-width': ['interpolate', ['exponential', 1.35], ['zoom'], 11, 1.5, 20, 20]
                            }
                        },
                        {
                            id: 'autopista-casing', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 9, filter: filtroAutopista,
                            layout: { 'line-cap': 'round', 'line-join': 'round' },
                            paint: {
                                'line-color': '#0a0817',
                                'line-width': ['interpolate', ['exponential', 1.4], ['zoom'], 9, 3, 20, 34]
                            }
                        },
                        {
                            id: 'autopista', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 9, filter: filtroAutopista,
                            layout: { 'line-cap': 'round', 'line-join': 'round' },
                            paint: {
                                'line-color': '#493c7e',
                                'line-width': ['interpolate', ['exponential', 1.4], ['zoom'], 9, 2, 20, 28]
                            }
                        },
                        {
                            id: 'ferrocarril', type: 'line', source: 'openmaptiles', 'source-layer': 'transportation',
                            minzoom: 13, filter: ['==', ['get', 'class'], 'rail'],
                            paint: {
                                'line-color': '#243052',
                                'line-dasharray': [2, 2],
                                'line-width': ['interpolate', ['linear'], ['zoom'], 13, 1, 18, 2.4]
                            }
                        },
                        {
                            id: 'edificios-3d', type: 'fill-extrusion', source: 'openmaptiles', 'source-layer': 'building',
                            minzoom: 12.2,
                            paint: {
                                'fill-extrusion-color': ['interpolate', ['linear'], ['coalesce', ['get', 'render_height'], ['get', 'height'], 8],
                                    0, '#343c68',
                                    10, '#3d4070',
                                    25, '#4d4176',
                                    50, '#66457c',
                                    90, '#8a4f80',
                                    130, '#ab5c82'
                                ],
                                'fill-extrusion-height': ['min', ['max', ['*', ['coalesce', ['get', 'render_height'], ['get', 'height'], 6], 1.35], 6], 170],
                                'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], ['get', 'min_height'], 0],
                                'fill-extrusion-opacity': 0.97,
                                'fill-extrusion-vertical-gradient': true
                            }
                        },
                        {
                            id: 'ciudad', type: 'symbol', source: 'openmaptiles', 'source-layer': 'place',
                            minzoom: 10, maxzoom: 13.5,
                            filter: ['==', ['get', 'class'], 'city'],
                            layout: {
                                'text-field': ['coalesce', ['get', 'name'], ''],
                                'text-font': ['Noto Sans Regular'],
                                'text-size': ['interpolate', ['linear'], ['zoom'], 10, 13, 13.5, 17],
                                'text-letter-spacing': 0.18,
                                'text-transform': 'uppercase',
                                'text-max-width': 8
                            },
                            paint: {
                                'text-color': '#c9d3ee',
                                'text-halo-color': '#070c18',
                                'text-halo-width': 1.4,
                                'text-opacity': 0.7
                            }
                        },
                        {
                            id: 'barrios', type: 'symbol', source: 'openmaptiles', 'source-layer': 'place',
                            minzoom: 13,
                            filter: ['match', ['get', 'class'], ['suburb', 'neighbourhood', 'quarter'], true, false],
                            layout: {
                                'text-field': ['coalesce', ['get', 'name'], ''],
                                'text-font': ['Noto Sans Regular'],
                                'text-size': ['interpolate', ['linear'], ['zoom'], 13, 10, 17, 13],
                                'text-letter-spacing': 0.08,
                                'text-transform': 'uppercase',
                                'text-max-width': 9,
                                'text-padding': 4
                            },
                            paint: {
                                'text-color': '#c3cde8',
                                'text-halo-color': '#070c18',
                                'text-halo-width': 1.2,
                                'text-halo-blur': 0.6,
                                'text-opacity': 0.72
                            }
                        },
                        {
                            id: 'nombres-vias', type: 'symbol', source: 'openmaptiles', 'source-layer': 'transportation_name',
                            minzoom: 14,
                            filter: ['match', ['get', 'class'], ['primary', 'secondary', 'tertiary', 'trunk', 'motorway'], true, false],
                            layout: {
                                'symbol-placement': 'line',
                                'text-field': ['coalesce', ['get', 'name'], ['get', 'ref'], ''],
                                'text-font': ['Noto Sans Regular'],
                                'text-size': ['interpolate', ['linear'], ['zoom'], 14, 9, 18, 12],
                                'text-rotation-alignment': 'map',
                                'text-pitch-alignment': 'viewport',
                                'text-max-angle': 30,
                                'symbol-spacing': 300
                            },
                            paint: {
                                'text-color': '#aab6d8',
                                'text-halo-color': '#070c18',
                                'text-halo-width': 1,
                                'text-opacity': 0.62
                            }
                        },
                        {
                            id: 'sitios', type: 'symbol', source: 'openmaptiles', 'source-layer': 'poi',
                            minzoom: 15,
                            filter: ['match', ['get', 'class'], ['park', 'museum', 'attraction', 'monument', 'stadium', 'theatre', 'zoo'], true, false],
                            layout: {
                                'text-field': ['coalesce', ['get', 'name'], ''],
                                'text-font': ['Noto Sans Regular'],
                                'text-size': 10.5,
                                'text-offset': [0, 0.6],
                                'text-anchor': 'top',
                                'text-max-width': 8
                            },
                            paint: {
                                'text-color': '#ffce8a',
                                'text-halo-color': '#070c18',
                                'text-halo-width': 1.1,
                                'text-opacity': 0.75
                            }
                        }
                    ]
                };
            }

            function datosRutas3d() {
                return {
                    type: 'FeatureCollection',
                    features: (datosMio || []).map(function (r) {
                        return {
                            type: 'Feature',
                            properties: {
                                id: r.id,
                                tipo: r.type,
                                color: colorRutaMio(r),
                                sel: seleccionMio === r.id ? 1 : 0
                            },
                            geometry: {
                                type: 'LineString',
                                coordinates: (r.path || []).map(function (c) { return [c[1], c[0]]; })
                            }
                        };
                    })
                };
            }
            function sincronizarRutas3d() {
                if (!mapa3d || !mapa3dListo || !window.maplibregl) return;
                var data = datosRutas3d();
                var src = null;
                try { src = mapa3d.getSource('mio-rutas-3d'); } catch (e) {}
                if (src && src.setData) {
                    src.setData(data);
                } else {
                    try {
                        mapa3d.addSource('mio-rutas-3d', { type: 'geojson', data: data });
                        var antesDe = mapa3d.getLayer('barrios') ? 'barrios' : undefined;
                        mapa3d.addLayer({
                            id: 'mio-rutas-3d-casing', type: 'line', source: 'mio-rutas-3d',
                            layout: { 'line-cap': 'round', 'line-join': 'round', 'visibility': 'none' },
                            paint: {
                                'line-color': '#050912',
                                'line-width': ['interpolate', ['linear'], ['zoom'], 12, 3, 15, 5, 18, 7],
                                'line-opacity': 0.55
                            }
                        }, antesDe);
                        mapa3d.addLayer({
                            id: 'mio-rutas-3d-line', type: 'line', source: 'mio-rutas-3d',
                            layout: { 'line-cap': 'round', 'line-join': 'round', 'visibility': 'none' },
                            paint: {
                                'line-color': ['get', 'color'],
                                'line-width': ['interpolate', ['linear'], ['zoom'], 12, 1.6, 15, 2.6, 18, 4],
                                'line-opacity': 0.82
                            }
                        }, antesDe);
                        mapa3d.addLayer({
                            id: 'mio-rutas-3d-activa-halo', type: 'line', source: 'mio-rutas-3d',
                            filter: ['==', ['get', 'sel'], 1],
                            layout: { 'line-cap': 'round', 'line-join': 'round', 'visibility': 'none' },
                            paint: {
                                'line-color': '#fff3d8',
                                'line-width': ['interpolate', ['linear'], ['zoom'], 12, 5, 15, 8, 18, 11],
                                'line-opacity': 0.5,
                                'line-blur': 2
                            }
                        }, antesDe);
                        mapa3d.addLayer({
                            id: 'mio-rutas-3d-activa', type: 'line', source: 'mio-rutas-3d',
                            filter: ['==', ['get', 'sel'], 1],
                            layout: { 'line-cap': 'round', 'line-join': 'round', 'visibility': 'none' },
                            paint: {
                                'line-color': ['get', 'color'],
                                'line-width': ['interpolate', ['linear'], ['zoom'], 12, 2.6, 15, 4.4, 18, 6.5],
                                'line-opacity': 1
                            }
                        }, antesDe);
                        if (!listenersRutas3d) {
                            listenersRutas3d = true;
                            ['mio-rutas-3d-line', 'mio-rutas-3d-activa'].forEach(function (capaId) {
                                mapa3d.on('mouseenter', capaId, function () { mapa3d.getCanvas().style.cursor = 'pointer'; });
                                mapa3d.on('mouseleave', capaId, function () { mapa3d.getCanvas().style.cursor = ''; });
                                mapa3d.on('click', capaId, function (e) {
                                    if (e.features && e.features[0]) { seleccionarRutaMio(e.features[0].properties.id); }
                                });
                            });
                        }
                    } catch (e) {}
                }
                var panelAbierto = !!(panelMio && panelMio.classList.contains('is-open'));
                var verBase = panelAbierto ? 'visible' : 'none';
                var verActiva = seleccionMio ? 'visible' : 'none';
                [['mio-rutas-3d-casing', verBase], ['mio-rutas-3d-line', verBase], ['mio-rutas-3d-activa-halo', verActiva], ['mio-rutas-3d-activa', verActiva]].forEach(function (par) {
                    try { if (mapa3d.getLayer(par[0])) mapa3d.setLayoutProperty(par[0], 'visibility', par[1]); } catch (e) {}
                });
            }
            function zoomInicial3d() {
                var movil = (typeof esMovil !== 'undefined' && esMovil && esMovil.matches);
                return Math.min(Math.max(map.getZoom() + 2.9, movil ? 15.6 : 15.8), movil ? 16 : 16.2);
            }
            var intro3dHecha = false;
            function sincronizarCamara3d() {
                if (!mapa3d) return;
                var movil = (typeof esMovil !== 'undefined' && esMovil && esMovil.matches);
                var centro = [map.getCenter().lng, map.getCenter().lat];
                var zoom = zoomInicial3d();
                var pitch = movil ? 52 : 60;
                var sinRelleno = { top: 0, bottom: 0, left: 0, right: 0 };
                if (!intro3dHecha && !reduceMotion) {
                    intro3dHecha = true;
                    mapa3d.jumpTo({ center: centro, zoom: Math.max(zoom - 1.15, 13.6), pitch: 16, bearing: 0, padding: sinRelleno });
                    mapa3d.easeTo({
                        center: centro,
                        zoom: zoom,
                        pitch: pitch,
                        bearing: -18,
                        padding: sinRelleno,
                        duration: 1200,
                        easing: function (t) { return 1 - Math.pow(1 - t, 3); }
                    });
                } else {
                    mapa3d.jumpTo({ center: centro, zoom: zoom, pitch: pitch, bearing: -18, padding: sinRelleno });
                }
            }
            function crearMapa3d() {
                if (!window.maplibregl || mapa3d) return;
                var movil = (typeof esMovil !== 'undefined' && esMovil && esMovil.matches);
                mapa3d = new maplibregl.Map({
                    container: 'mapa3d',
                    style: estiloCali3d(),
                    center: [map.getCenter().lng, map.getCenter().lat],
                    zoom: zoomInicial3d(),
                    pitch: movil ? 52 : 60,
                    bearing: -18,
                    minZoom: 12,
                    maxZoom: 19.5,
                    maxPitch: 75,
                    maxBounds: [[-76.66, 3.30], [-76.39, 3.59]],
                    attributionControl: false,
                    antialias: true,
                    fadeDuration: 180
                });
                mapa3d.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-right');
                mapa3d.addControl(new maplibregl.ScaleControl({ maxWidth: 90, unit: 'metric' }), 'top-left');
                /* El evento 'load' espera a que TODAS las fuentes terminen; si un tile
                   del relieve (DEM) se cuelga, la vista nunca aparecía. 'style.load'
                   confirma que el estilo ya está listo y los tiles siguen llegando. */
                function alListo3d() {
                    if (!mapa3d || mapa3dListo) return;
                    mapa3dListo = true;
                    construirMarcadores3d();
                    refrescarMarcadores3d();
                    sincronizarRutas3d();
                    if (cargando3d) finalizarActivacion3d();
                }
                mapa3d.on('style.load', alListo3d);
                mapa3d.on('load', alListo3d);
            }
            function cargarMaplibre() {
                if (window.maplibregl) return Promise.resolve();
                if (promesaMaplibre) return promesaMaplibre;
                promesaMaplibre = new Promise(function (resolve, reject) {
                    var s = document.createElement('script');
                    s.src = '/vendor/maplibre/maplibre-gl.js';
                    s.onload = function(){ resolve(); };
                    s.onerror = function(){ reject(new Error('No se pudo cargar MapLibre')); };
                    document.head.appendChild(s);
                });
                return promesaMaplibre;
            }

            /* UI helpers */
            function infoEntrada(valor) {
                switch (valor) {
                    case 'gratis':
                        return { label: 'Entrada gratis', icon: 'circle-check', cls: 'is-free' };
                    case 'pago':
                        return { label: 'Entrada con costo', icon: 'ticket', cls: 'is-paid' };
                    case 'variable':
                        return { label: 'Pago según evento', icon: 'ticket', cls: 'is-variable' };
                    default:
                        return { label: 'Consultar entrada', icon: 'circle-help', cls: 'is-consult' };
                }
            }
            function cardLugar(p, q) {
                var img = p.img || '';
                var entrada = infoEntrada(p.e);
                var horario = p.h
                    ? '<span class="lugar-card-fact"><i data-lucide="clock" class="lugar-card-fact-icon"></i><span>' + escHtml(p.h) + '</span></span>'
                    : '';
                return '<article class="lugar-card" data-lat="' + p.lat + '" data-lng="' + p.lng + '" data-nombre="' + escHtml(p.n) + '">' +
                    '<img class="lugar-card-img" src="' + escHtml(img) + '" alt="' + escHtml(p.n) + '" loading="lazy" onerror="this.style.display=\'none\'">' +
                    '<div class="lugar-card-body">' +
                        '<div class="lugar-card-top"><h3 class="lugar-card-name">' + resaltarTexto(p.n, q) + '</h3><span class="lugar-card-cat">' + escHtml(p.c) + '</span></div>' +
                        '<p class="lugar-card-desc">' + escHtml(p.d) + '</p>' +
                        '<div class="lugar-card-facts">' +
                            horario +
                            '<span class="lugar-card-entry ' + entrada.cls + '"><i data-lucide="' + entrada.icon + '" class="lugar-card-fact-icon"></i><span>' + entrada.label + '</span></span>' +
                        '</div>' +
                    '</div></article>';
            }
            function configTituloLugares(cat) {
                var titulos = { '': {t:'LUGARES EN EL MAPA',i:'map-pinned'}, 'música':{t:'MÚSICA EN EL MAPA',i:'music'}, 'bares':{t:'BARES EN EL MAPA',i:'martini'}, 'comida':{t:'COMIDA EN EL MAPA',i:'utensils-crossed'}, 'arte':{t:'ARTE EN EL MAPA',i:'palette'}, 'eventos':{t:'EVENTOS EN EL MAPA',i:'calendar-days'}, 'naturaleza':{t:'NATURALEZA EN EL MAPA',i:'leaf'} };
                return titulos[cat] || titulos[''];
            }
            function actualizarTituloLugares(cat, count) {
                var cfg = configTituloLugares(cat);
                if (lugaresSub) lugaresSub.textContent = count + (count === 1 ? ' lugar encontrado' : ' lugares encontrados');
                if (!lugaresTitulo) return;
                if (lugaresTitulo.textContent !== cfg.t) {
                    lugaresTitulo.textContent = cfg.t;
                    lugaresTitulo.classList.remove('is-swap');
                    void lugaresTitulo.offsetWidth;
                    lugaresTitulo.classList.add('is-swap');
                    if (lugaresTituloIcon) {
                        lugaresTituloIcon.innerHTML = '<i data-lucide="' + cfg.i + '" class="size-[18px]"></i>';
                        try{ if(window.lucide) lucide.createIcons({nodes:[lugaresTituloIcon]}); }catch(e){}
                        lugaresTituloIcon.classList.remove('is-swap');
                        void lugaresTituloIcon.offsetWidth;
                        lugaresTituloIcon.classList.add('is-swap');
                    }
                }
            }
            function escapeRegExp(str){ return String(str).replace(/[.*+?^${}()|[\]\\]/g,'\\$&'); }
            var ACENTOS_BUSQUEDA = { a:'[aáàäâã]', e:'[eéèëê]', i:'[iíìïî]', o:'[oóòöôõ]', u:'[uúùüû]', n:'[nñ]', c:'[cç]', y:'[yýÿ]' };
            function regexBusqueda(q) {
                var base = normalizarBusqueda(q);
                var patron = base.split('').map(function (ch) {
                    return ACENTOS_BUSQUEDA[ch] || escapeRegExp(ch);
                }).join('');
                return new RegExp('(' + patron + ')', 'ig');
            }
            function resaltarTexto(texto, q) {
                var plano = String(texto == null ? '' : texto);
                var termino = String(q == null ? '' : q).trim();
                if (!termino) return escHtml(plano);
                var re = regexBusqueda(termino);
                var salida = '';
                var ultimo = 0;
                var match;
                while ((match = re.exec(plano)) !== null) {
                    salida += escHtml(plano.slice(ultimo, match.index));
                    salida += '<mark class="lugar-highlight">' + escHtml(match[0]) + '</mark>';
                    ultimo = match.index + match[0].length;
                    if (!match[0].length) re.lastIndex++;
                }
                return salida + escHtml(plano.slice(ultimo));
            }
            function pintarLugares(opciones) {
                if (!listaLugares) return;
                var q = buscador ? buscador.value.trim() : '';
                var cat = categorias ? categorias.value : '';
                var filtrados = PARCHES.filter(function(p){ return coincideParche(p,q,cat); });
                actualizarTituloLugares(cat, filtrados.length);
                var filtrando = !!(opciones && opciones.busqueda) && q.length > 0;
                listaLugares.classList.toggle('is-filtering', filtrando);
                if (!filtrados.length) {
                    listaLugares.innerHTML = '<div class="lugares-empty"><div class="lugares-empty-icon"><i data-lucide="search-x" class="size-6"></i></div><p class="lugares-empty-title">No encontramos lugares para “' + escHtml(q) + '”</p><p class="lugares-empty-hint">Prueba con otro nombre o cambia la categoría.</p></div>';
                } else {
                    listaLugares.innerHTML = filtrados.map(function(p){ return cardLugar(p, q); }).join('');
                }
                try { if(window.lucide) lucide.createIcons({nodes:[listaLugares]}); } catch(e){}
                if (!opciones || opciones.reiniciarScroll !== false) listaLugares.scrollTop = 0;
            }
            function abrirLugares() {
                if (!panelLugares) return;
                if (panelMio && panelMio.classList.contains('is-open')) cerrarMio(false);
                cerrarMenu();
                panelLugares.classList.remove('hidden');
                void panelLugares.offsetWidth;
                panelLugares.setAttribute('aria-hidden','false');
                panelLugares.classList.add('is-open');
                if (btnLugares) { btnLugares.classList.add('is-active'); btnLugares.setAttribute('aria-expanded','true'); }
                pintarLugares();
            }
            function cerrarLugares() {
                if (!panelLugares) return;
                panelLugares.classList.remove('is-open');
                panelLugares.setAttribute('aria-hidden','true');
                if (btnLugares) { btnLugares.classList.remove('is-active'); btnLugares.setAttribute('aria-expanded','false'); }
                setTimeout(function(){ if(panelLugares && !panelLugares.classList.contains('is-open')) panelLugares.classList.add('hidden'); }, 340);
            }
            function toggleLugares(){ if(panelLugares && panelLugares.classList.contains('is-open')) cerrarLugares(); else abrirLugares(); }
            function cerrarMenu(){ if(!menuPanel) return; menuPanel.classList.add('hidden'); menuPanel.classList.remove('menu-open','menu-closing'); if(btnMenu) btnMenu.setAttribute('aria-expanded','false'); }
            function abrirCategorias(){ if(!catPanel) return; catPanel.classList.remove('hidden','is-closing'); void catPanel.offsetWidth; catPanel.classList.add('is-open'); if(catBtn) catBtn.setAttribute('aria-expanded','true'); var ch=document.getElementById('categorias-chevron'); if(ch) ch.style.transform='rotate(180deg)'; }
            function cerrarCategorias(){ if(!catPanel) return; catPanel.classList.remove('is-open'); if(catBtn) catBtn.setAttribute('aria-expanded','false'); var ch=document.getElementById('categorias-chevron'); if(ch) ch.style.transform=''; if(!catPanel.classList.contains('hidden')){ catPanel.classList.add('is-closing'); setTimeout(function(){ if(catPanel && !catPanel.classList.contains('is-open')){ catPanel.classList.add('hidden'); catPanel.classList.remove('is-closing'); } }, 160); } }
            function enfocarLugar(lat,lng,nombre,abrirPopup){
                if (activo3d && mapa3d) {
                    var movil3d = !!(esMovil && esMovil.matches);
                    mapa3d.flyTo({center:[lng,lat], zoom:16, pitch:movil3d?48:58, bearing:-18, duration: reduceMotion?0:1300, padding: movil3d ? { top: 190, bottom: 0, left: 0, right: 0 } : { top: 0, bottom: 0, left: 0, right: 0 }});
                    if (abrirPopup!==false) { var m3 = marcadores3d.find(function(m){return m.datos.n===nombre;}); if(m3){ setTimeout(function(){ if(!m3.enMapa){m3.marcador.addTo(mapa3d); m3.enMapa=true;} m3.marcador.togglePopup(); cargarInteraccionLugar(nombre); }, reduceMotion?0:450);} }
                } else {
                    map.flyTo([lat,lng], 16, {duration: reduceMotion?0:1.1});
                    if (abrirPopup!==false) { var p2=puntos.find(function(pt){return pt.datos.n===nombre;}); if(p2){ setTimeout(function(){ p2.marker.openPopup(); cargarInteraccionLugar(nombre); }, reduceMotion?0:350);} }
                }
                if (esMovil && esMovil.matches) cerrarLugares();
            }

            /* Orbitito */
            var orbititoPanel=document.getElementById('orbitito-panel');
            var orbititoForm=document.getElementById('orbitito-form');
            var orbititoInput=document.getElementById('orbitito-input');
            var orbititoMensajes=document.getElementById('orbitito-mensajes');
            var orbititoCerrar=document.getElementById('orbitito-cerrar');
            var orbititoEnviar=document.getElementById('orbitito-enviar');
            var btnOrbitito=document.querySelector('.fbtn[data-accion="orbitito"]');
            var orbititoMascota=document.getElementById('orbitito-mascota');
            var orbititoMascotaWrap=document.getElementById('orbitito-mascota-wrap');
            var orbititoMascotaSuperior=document.getElementById('orbitito-mascota-superior');
            var orbititoHistorial=[]; var orbititoOcupado=false; var orbititoPrimerMensajeEnviado=false;
            function orbititoAgregar(texto, rol, esTyping){ if(!orbititoMensajes) return null; var b=document.createElement('div'); b.className='orb-msg '+(rol==='user'?'orb-msg-user':'orb-msg-bot'); if(esTyping){ b.classList.add('orb-typing'); b.innerHTML='<span></span><span></span><span></span>'; } else { b.textContent=texto; } orbititoMensajes.appendChild(b); orbititoMensajes.scrollTop=orbititoMensajes.scrollHeight; return b; }
            var saludosOrbitito=['¡Qué más ve, parcero! ¿En qué te puedo dar la mano? 😎','¡Oís, mi llave! Bienvenido, contame qué andás buscando.','¡Qué hubo, parce! Listo pa\' echarle lumbre, ¿qué necesitás?','¡Quiubo, mijo! Aquí está Orbitito pa\' lo que se te ofrezca. 🚀'];
            function abrirOrbitito(){ if(!orbititoPanel) return; orbititoPanel.classList.remove('hidden'); orbititoPanel.classList.add('is-open'); orbititoPanel.setAttribute('aria-hidden','false'); if(btnOrbitito){btnOrbitito.classList.add('is-active'); btnOrbitito.setAttribute('aria-expanded','true');} if(orbititoHistorial.length===0){ var saludo=saludosOrbitito[Math.floor(Math.random()*saludosOrbitito.length)]; orbititoHistorial.push({role:'assistant',content:saludo}); orbititoAgregar(saludo,'assistant'); } setTimeout(function(){ if(orbititoInput) orbititoInput.focus(); },120); sincronizarMascotasOrbitito(); }
            function cerrarOrbitito(){ if(!orbititoPanel) return; orbititoPanel.classList.add('hidden'); orbititoPanel.classList.remove('is-open'); orbititoPanel.setAttribute('aria-hidden','true'); if(btnOrbitito){btnOrbitito.classList.remove('is-active'); btnOrbitito.setAttribute('aria-expanded','false');} }
            function toggleOrbitito(){ if(orbititoPanel && orbititoPanel.classList.contains('is-open')) cerrarOrbitito(); else abrirOrbitito(); }
            function mostrarOrbititoSuperior(){ if(!orbititoMascotaSuperior) return; orbititoMascotaSuperior.classList.remove('opacity-0','translate-y-3','scale-95'); orbititoMascotaSuperior.classList.add('opacity-100','translate-y-0','scale-100'); }
            function ocultarOrbititoSuperior(){ if(!orbititoMascotaSuperior) return; orbititoMascotaSuperior.classList.add('opacity-0','translate-y-3','scale-95'); orbititoMascotaSuperior.classList.remove('opacity-100','translate-y-0','scale-100'); }
            function mostrarOrbititoInferior(){ if(orbititoMascotaWrap) orbititoMascotaWrap.classList.remove('is-hidden'); if(orbititoMascota) orbititoMascota.classList.remove('is-hidden'); }
            function ocultarOrbititoInferior(){ if(orbititoMascotaWrap) orbititoMascotaWrap.classList.add('is-hidden'); if(orbititoMascota) orbititoMascota.classList.add('is-hidden'); }
            function sincronizarMascotasOrbitito(){
                if (orbititoPrimerMensajeEnviado) { ocultarOrbititoInferior(); mostrarOrbititoSuperior(); }
                else { mostrarOrbititoInferior(); ocultarOrbititoSuperior(); }
            }
            if (orbititoCerrar) orbititoCerrar.addEventListener('click', cerrarOrbitito);
            if (orbititoInput) orbititoInput.addEventListener('keydown', function(ev){
                if (ev.key !== 'Enter' || ev.shiftKey || ev.isComposing) return;
                ev.preventDefault();
                if (orbititoForm) orbititoForm.requestSubmit();
            });
            if (orbititoForm) orbititoForm.addEventListener('submit', async function(ev){
                ev.preventDefault(); if(orbititoOcupado) return; var mensaje=(orbititoInput.value||'').trim(); if(!mensaje) return;
                orbititoInput.value=''; orbititoAgregar(mensaje,'user'); orbititoHistorial.push({role:'user',content:mensaje});
                if(!orbititoPrimerMensajeEnviado){ orbititoPrimerMensajeEnviado=true; sincronizarMascotasOrbitito(); }
                orbititoOcupado=true; if(orbititoEnviar) orbititoEnviar.disabled=true;
                var typing=orbititoAgregar('', 'assistant', true);
                try{
                    var res=await fetch('{{ route('chat') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':AUTH.csrf},body:JSON.stringify({messages:orbititoHistorial.slice(-20)})});
                    var data=await res.json().catch(function(){return {};}); if(typing) typing.remove();
                    var reply=(data && data.reply) ? data.reply : 'Uy, se me enredó. Intenta de nuevo, parcero.';
                    orbititoHistorial.push({role:'assistant',content:reply}); orbititoAgregar(reply,'assistant');
                }catch(err){ if(typing) typing.remove(); var fail='Uy, no pude responder ahora. Intenta otra vez.'; orbititoHistorial.push({role:'assistant',content:fail}); orbititoAgregar(fail,'assistant'); }
                finally{ orbititoOcupado=false; if(orbititoEnviar) orbititoEnviar.disabled=false; if(orbititoInput) orbititoInput.focus(); }
            });

            /* MIO panel */
            var panelMio=document.getElementById('mio-panel'); var listaMio=document.getElementById('mio-lista'); var buscarMio=document.getElementById('mio-buscar'); var buscarMioClear=document.getElementById('mio-buscar-clear'); var subMio=document.getElementById('mio-subtitulo'); var btnMio=document.querySelector('.fbtn[data-accion="mio"]'); var chipsMio=Array.prototype.slice.call(document.querySelectorAll('.mio-chip'));
            var COLORES_MIO = { troncal: '#d8232a', pretroncal: '#2e26ce', alimentadora: '#08a300', complementaria: '#d97a00', expreso: '#dad600', Troncal: '#d8232a', Pretroncal: '#2e26ce', Alimentadora: '#08a300', Complementaria: '#d97a00', Expreso: '#dad600' };
            var grupoMio=null, capasMio={}, datosMio=null, seleccionMio=null, cajaMio=null, tipoMio='', promesaMio=null, boundsMio=null, mioCierreTimer=null;
            function escMio(t){ return String(t).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];}); }
            function colorRutaMio(ruta){ return COLORES_MIO[ruta.type] || ruta.color || '#ffb95f'; }
            function textoContrasteMio(color) {
                var h = String(color || '').replace('#', '');
                if (h.length === 3) h = h.split('').map(function(c){ return c + c; }).join('');
                if (h.length !== 6) return '#ffffff';
                var r = parseInt(h.slice(0, 2), 16), g = parseInt(h.slice(2, 4), 16), b = parseInt(h.slice(4, 6), 16);
                return ((0.2126 * r + 0.7152 * g + 0.0722 * b) > 150) ? '#10141f' : '#ffffff';
            }
            function contarRutasMio(tipo){ return (datosMio || []).filter(function(r){ return !tipo || r.type === tipo; }).length; }
            function actualizarContadoresMio(){ Array.prototype.forEach.call(document.querySelectorAll('.mio-chip-count'), function(el){ var tipo = el.getAttribute('data-count-tipo') || ''; el.textContent = datosMio ? String(contarRutasMio(tipo)) : '—'; }); }
            function syncMioChips(){ chipsMio.forEach(function(c){ c.classList.toggle('is-active', (c.getAttribute('data-tipo') || '') === tipoMio); }); }
            function pintarCargandoMio() {
                if (!listaMio) return;
                if (subMio) subMio.textContent = 'Cargando rutas MIO...';
                listaMio.classList.remove('is-filtering');
                listaMio.innerHTML = Array.from({ length: 6 }).map(function(_, i){
                    return '<li class="mio-skeleton" style="--delay:' + (i * 70) + 'ms"><span class="mio-skeleton-badge"></span><span class="mio-skeleton-info"><span class="mio-skeleton-line is-lg"></span><span class="mio-skeleton-line is-sm"></span></span></li>';
                }).join('');
            }
            function pintarListaMio() {
                if (!listaMio) return;
                if (!datosMio) { pintarCargandoMio(); return; }
                var q = (buscarMio ? buscarMio.value : '').trim();
                var qn = normalizarBusqueda(q);
                var visibles = datosMio.filter(function(r){
                    return (!tipoMio || r.type === tipoMio) && (!qn || normalizarBusqueda(r.id + ' ' + r.name + ' ' + r.type).indexOf(qn) !== -1);
                });
                if (subMio) subMio.textContent = visibles.length + (visibles.length === 1 ? ' ruta' : ' rutas') + ' · Cali';
                listaMio.classList.toggle('is-filtering', !!qn);
                if (!visibles.length) {
                    listaMio.innerHTML = '<li class="mio-empty"><div class="mio-empty-icon"><i data-lucide="bus-front" class="size-5"></i></div><p class="mio-empty-title">No encontramos rutas</p><p class="mio-empty-hint">Prueba con otro nombre o cambia la categoría.</p></li>';
                } else {
                    listaMio.innerHTML = visibles.map(function(r, i){
                        var color = colorRutaMio(r);
                        var activa = seleccionMio === r.id;
                        return '<li style="--delay:' + Math.min(i * 16, 320) + 'ms">' +
                            '<button type="button" class="mio-ruta' + (activa ? ' is-active' : '') + '" data-id="' + escMio(r.id) + '" aria-pressed="' + (activa ? 'true' : 'false') + '" aria-label="' + escMio(r.id + ' · ' + r.name + ' · ' + r.type) + '" title="' + escMio(r.id + ' · ' + r.name) + '">' +
                                '<span class="mio-badge" style="background:' + color + ';color:' + textoContrasteMio(color) + '">' + escMio(r.id) + '</span>' +
                                '<span class="mio-ruta-info">' +
                                    '<span class="mio-ruta-name">' + resaltarTexto(r.name, q) + '</span>' +
                                    '<span class="mio-ruta-meta"><span class="mio-tipo-dot" style="background:' + color + '"></span>' + escMio(r.type) + '</span>' +
                                '</span>' +
                                '<span class="mio-ruta-go" aria-hidden="true"><i data-lucide="chevron-right" class="size-4"></i></span>' +
                            '</button></li>';
                    }).join('');
                }
                try { if (window.lucide) lucide.createIcons({ nodes: [listaMio] }); } catch (e) {}
                actualizarContadoresMio();
                if (buscarMioClear) { buscarMioClear.classList.toggle('hidden', !q); buscarMioClear.classList.toggle('flex', !!q); }
            }
            function dibujarRutasMio(){ if(!datosMio) return; if(grupoMio && map.hasLayer(grupoMio)) map.removeLayer(grupoMio); grupoMio=L.layerGroup(); capasMio={}; datosMio.forEach(function(r){ var linea=L.polyline(r.path,{color:colorRutaMio(r),weight:3,opacity:0.72}); linea.on('click',function(){seleccionarRutaMio(r.id);}); capasMio[r.id]=linea; linea.addTo(grupoMio); }); grupoMio.addTo(map); sincronizarRutas3d(); }
            function cargarMio(){
                var panelAbierto = !!(panelMio && panelMio.classList.contains('is-open'));
                if (datosMio) {
                    pintarListaMio();
                    if (panelAbierto && (!grupoMio || !map.hasLayer(grupoMio))) dibujarRutasMio();
                    sincronizarRutas3d();
                    return;
                }
                if (promesaMio) return;
                pintarCargandoMio();
                promesaMio = fetch('/data/mio-rutas.json').then(function(r){ if(!r.ok) throw new Error('no'); return r.json(); }).then(function(data){
                    datosMio = data;
                    pintarListaMio();
                    if (panelMio && panelMio.classList.contains('is-open')) dibujarRutasMio();
                    sincronizarRutas3d();
                }).catch(function(){
                    if (listaMio) listaMio.innerHTML = '<li class="mio-empty"><div class="mio-empty-icon"><i data-lucide="wifi-off" class="size-5"></i></div><p class="mio-empty-title">No se pudieron cargar las rutas</p><p class="mio-empty-hint">Revisa tu conexión e intenta de nuevo.</p></li>';
                    try { if (window.lucide) lucide.createIcons({ nodes: [listaMio] }); } catch (e) {}
                }).finally(function(){ promesaMio = null; });
            }
            function marcarRutaActivaMio(id){
                if (!listaMio) return;
                Array.prototype.forEach.call(listaMio.querySelectorAll('.mio-ruta'), function(btn){
                    var on = btn.getAttribute('data-id') === id;
                    btn.classList.toggle('is-active', on);
                    btn.setAttribute('aria-pressed', on ? 'true' : 'false');
                });
            }
            function limpiarSeleccionMio(){ seleccionMio=null; if(cajaMio){ map.removeLayer(cajaMio); cajaMio=null; } Object.keys(capasMio).forEach(function(id){ capasMio[id].setStyle({weight:3,opacity:0.72}); }); marcarRutaActivaMio(null); sincronizarRutas3d(); }
            function seleccionarRutaMio(id){
                if (seleccionMio === id) { limpiarSeleccionMio(); return; }
                var ruta = (datosMio || []).find(function(r){ return r.id === id; });
                var capa = capasMio[id];
                if (!ruta || !capa) return;
                limpiarSeleccionMio();
                seleccionMio = id;
                Object.keys(capasMio).forEach(function(otra){ capasMio[otra].setStyle(otra === id ? {weight:6,opacity:1} : {weight:2,opacity:0.14}); });
                capa.bringToFront();
                cajaMio = L.polyline(ruta.path,{color:'#fff',weight:12,opacity:0.16}).addTo(map);
                cajaMio.bringToBack();
                if (activo3d && mapa3d) {
                    var b = capa.getBounds();
                    var centroRuta = b.getCenter();
                    mapa3d.flyTo({
                        center: [centroRuta.lng, centroRuta.lat],
                        zoom: Math.max(14.4, Math.min(mapa3d.getZoom(), 15.3)),
                        pitch: (esMovil && esMovil.matches) ? 48 : 56,
                        bearing: -18,
                        duration: reduceMotion ? 0 : 1100
                    });
                } else {
                    map.fitBounds(capa.getBounds(),{maxZoom:14,padding:[40,40]});
                }
                marcarRutaActivaMio(id);
                sincronizarRutas3d();
                if (esMovil && esMovil.matches) { cerrarMio(true); }
            }
            function abrirMio(){
                if (!panelMio) return;
                cerrarMenu();
                if (panelLugares && panelLugares.classList.contains('is-open')) cerrarLugares();
                clearTimeout(mioCierreTimer);
                panelMio.classList.remove('hidden', 'mio-closing');
                void panelMio.offsetWidth;
                panelMio.classList.add('is-open');
                panelMio.setAttribute('aria-hidden', 'false');
                if (btnMio) { btnMio.classList.add('is-active'); btnMio.setAttribute('aria-expanded', 'true'); }
                if (datosMio) pintarListaMio(); else pintarCargandoMio();
                cargarMio();
                sincronizarRutas3d();
                try { if (window.lucide) lucide.createIcons({ nodes: [panelMio] }); } catch (e) {}
            }
            function cerrarMio(conservarRuta){
                if (!panelMio) return;
                panelMio.classList.remove('is-open');
                panelMio.classList.add('mio-closing');
                panelMio.setAttribute('aria-hidden', 'true');
                if (btnMio) { btnMio.classList.remove('is-active'); btnMio.setAttribute('aria-expanded', 'false'); }
                if (!conservarRuta) {
                    limpiarSeleccionMio();
                    if (grupoMio && map.hasLayer(grupoMio)) map.removeLayer(grupoMio);
                    if (buscarMio) buscarMio.value = '';
                    tipoMio = '';
                    syncMioChips();
                    pintarListaMio();
                }
                clearTimeout(mioCierreTimer);
                mioCierreTimer = setTimeout(function(){
                    if (panelMio && !panelMio.classList.contains('is-open')) {
                        panelMio.classList.add('hidden');
                        panelMio.classList.remove('mio-closing');
                    }
                }, reduceMotion ? 0 : 230);
                sincronizarRutas3d();
            }
            function pulsoBuscadorMio(){ if(!buscarMio) return; buscarMio.classList.remove('is-typing'); void buscarMio.offsetWidth; buscarMio.classList.add('is-typing'); setTimeout(function(){ if(buscarMio) buscarMio.classList.remove('is-typing'); }, 420); }
            if (buscarMio) {
                buscarMio.addEventListener('input', function(){ pulsoBuscadorMio(); pintarListaMio(); });
                buscarMio.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ buscarMio.value=''; pintarListaMio(); buscarMio.blur(); } });
            }
            if (buscarMioClear && buscarMio) {
                buscarMioClear.addEventListener('click', function(){ buscarMio.value=''; pintarListaMio(); buscarMio.focus(); });
            }
            if (listaMio) listaMio.addEventListener('click', function(e){ var b=e.target.closest('.mio-ruta'); if(b) seleccionarRutaMio(b.getAttribute('data-id')); });
            var mioCerrar=document.getElementById('mio-cerrar'); if(mioCerrar) mioCerrar.addEventListener('click', function(){ cerrarMio(false); });
            chipsMio.forEach(function(chip){ chip.addEventListener('click', function(){ tipoMio=chip.getAttribute('data-tipo')||''; syncMioChips(); pintarListaMio(); }); });

            /* Admin modal helpers */
            function abrirAdminModal(){ if(!adminModal) return; adminModal.classList.remove('hidden'); adminModal.classList.add('flex'); cargarLugaresAdmin(); }
            function cerrarAdminModal(){ if(!adminModal) return; adminModal.classList.add('hidden'); adminModal.classList.remove('flex'); }

            /* 3D */
            var loader3d = null, loader3dTimer = null, timeout3d = null;
            function abortar3d(mensaje){
                cargando3d = false; activo3d = false;
                clearTimeout(timeout3d);
                ocultarLoader3d();
                if (mapa3d) { try { mapa3d.remove(); } catch (e) {} mapa3d = null; mapa3dListo = false; listenersRutas3d = false; intro3dHecha = false; }
                var cont3d = document.getElementById('mapa3d');
                if (cont3d) { cont3d.classList.add('hidden'); cont3d.classList.remove('is-fading-in'); cont3d.setAttribute('aria-hidden', 'true'); }
                var cont2d = document.getElementById('mapa');
                if (cont2d) cont2d.classList.remove('hidden');
                if (btn3d) { btn3d.classList.remove('is-active'); btn3d.setAttribute('aria-pressed', 'false'); }
                if (hud3d) hud3d.classList.remove('is-visible');
                if (atrib3d) atrib3d.classList.remove('is-visible');
                aviso(mensaje || 'No se pudo cargar la vista 3D');
            }
            function mostrarLoader3d(){
                loader3d = loader3d || document.getElementById('mapa3d-loader');
                if(!loader3d) return;
                clearTimeout(loader3dTimer);
                loader3d.classList.remove('hidden','is-hiding');
            }
            function ocultarLoader3d(){
                loader3d = loader3d || document.getElementById('mapa3d-loader');
                if(!loader3d) return;
                loader3d.classList.add('is-hiding');
                clearTimeout(loader3dTimer);
                loader3dTimer = setTimeout(function(){
                    if(loader3d){ loader3d.classList.add('hidden'); loader3d.classList.remove('is-hiding'); }
                }, reduceMotion ? 0 : 280);
            }
            function finalizarActivacion3d(){
                if(activo3d){ cargando3d = false; return; }
                clearTimeout(timeout3d);
                activo3d = true; cargando3d = false;
                var cont2d=document.getElementById('mapa'); var cont3d=document.getElementById('mapa3d');
                if(cont2d) cont2d.classList.add('hidden');
                if(cont3d){ cont3d.classList.remove('hidden'); cont3d.classList.add('is-fading-in'); cont3d.setAttribute('aria-hidden','false'); }
                if(btn3d){ btn3d.classList.add('is-active'); btn3d.setAttribute('aria-pressed','true'); }
                if(hud3d) hud3d.classList.add('is-visible');
                if(atrib3d) atrib3d.classList.add('is-visible');
                if(mapa3d){ try{ mapa3d.resize(); }catch(e){} }
                sincronizarCamara3d();
                sincronizarRutas3d();
                ocultarLoader3d();
                aviso('Vista 3D activa · Cali');
                setTimeout(function(){ if(activo3d && mapa3d){ try{ mapa3d.resize(); }catch(e){} } }, 80);
            }
            function activar3d(){
                if(activo3d||cargando3d) return;
                cargando3d=true;
                aviso('Cargando Cali en 3D...');
                var cont3d=document.getElementById('mapa3d');
                if(cont3d){ cont3d.classList.remove('hidden'); cont3d.classList.add('is-fading-in'); }
                mostrarLoader3d();
                clearTimeout(timeout3d);
                timeout3d = setTimeout(function(){
                    if (cargando3d && !activo3d) { abortar3d('La vista 3D tardó demasiado. Revisa tu conexión.'); }
                }, 24000);
                cargarMaplibre().then(function(){
                    crearMapa3d();
                    if(!mapa3d) throw new Error('No se pudo iniciar el mapa 3D');
                    cargarMio();
                    if(mapa3dListo){ finalizarActivacion3d(); }
                }).catch(function(err){
                    abortar3d(err && err.message ? err.message : 'No se pudo cargar la vista 3D');
                });
            }
            function desactivar3d(){
                if(!activo3d) return;
                activo3d=false;
                if(mapa3d){ try{ mapa3d.stop(); }catch(e){} }
                var cont2d=document.getElementById('mapa'); var cont3d=document.getElementById('mapa3d');
                if(cont2d) cont2d.classList.remove('hidden');
                if(cont3d){ cont3d.classList.add('hidden'); cont3d.classList.remove('is-fading-in'); cont3d.setAttribute('aria-hidden','true'); }
                if(btn3d){ btn3d.classList.remove('is-active'); btn3d.setAttribute('aria-pressed','false'); }
                if(hud3d) hud3d.classList.remove('is-visible');
                if(atrib3d) atrib3d.classList.remove('is-visible');
                ocultarLoader3d();
                if(mapa3d){ try{ map.invalidateSize(); map.setView([mapa3d.getCenter().lat, mapa3d.getCenter().lng], Math.round(mapa3d.getZoom())); }catch(e){} }
                aviso('Vista 2D');
            }


            function aplicarFiltros(silencioso) {
                var q = buscador ? buscador.value.trim().toLowerCase() : '';
                var cat = categorias ? categorias.value : '';
                var visibles = 0;
                puntos.forEach(function (pt) {
                    var ok = coincideParche(pt.datos, q, cat);
                    visibles += ok ? 1 : 0;
                    if (ok) {
                        if (!map.hasLayer(pt.marker)) pt.marker.addTo(map);
                    } else {
                        if (map.hasLayer(pt.marker)) map.removeLayer(pt.marker);
                    }
                });
                refrescarMarcadores3d();
                if (listaLugares && panelLugares && panelLugares.classList.contains('is-open')) pintarLugares({ busqueda: true });
                return visibles;
            }

            /* ----------------------------------------------------------
               DOM refs y wiring
               ---------------------------------------------------------- */
            var buscador = document.getElementById('buscador');
            var categorias = document.getElementById('categorias');
            var catBtn = document.getElementById('categorias-btn');
            var catPanel = document.getElementById('categorias-panel');
            var catLabel = document.getElementById('categorias-label');
            var btnMenu = document.getElementById('btn-menu');
            var menuPanel = document.getElementById('menu-panel');
            var btnLugares = document.querySelector('.fbtn[data-accion="lugares"]');
            var panelLugares = document.getElementById('lugares-panel');
            var listaLugares = document.getElementById('lugares-lista');
            var lugaresTitulo = document.getElementById('lugares-titulo');
            var lugaresSub = document.getElementById('lugares-sub');
            var lugaresTituloIcon = document.getElementById('lugares-titulo-icon');
            var lugaresCerrar = document.getElementById('lugares-cerrar');
            var btn3d = document.querySelector('.fbtn[data-accion="3d"]') || document.getElementById('btn-3d');
            var hud3d = document.getElementById('hud-3d');
            var atrib3d = document.getElementById('atrib-3d');
            var esMovil = window.matchMedia('(max-width: 900px)');
            var mapa3d = null;
            var marcadores3d = [];
            var activo3d = false;
            var cargando3d = false;
            var mapa3dListo = false;
            var intro3dHecha = false;
            var listenersRutas3d = false;
            var promesaMaplibre = null;
            var marcadorUbicacion3d = null;
            var marcadorUbicacion2d = null;
            var circuloUbicacion2d = null;
            var hud2dBtn = document.getElementById('hud-3d-2d');
            if (hud2dBtn) {
                hud2dBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    desactivar3d();
                });
            }

            /* Search / categorias */
            var buscadorClear = document.getElementById('buscador-clear');
            var buscadorBg = document.getElementById('buscador-bg');
            var buscadorPulsoTimer = null;
            function pulsoBuscador() {
                if (!buscadorBg) return;
                buscadorBg.classList.remove('is-typing');
                void buscadorBg.offsetWidth;
                buscadorBg.classList.add('is-typing');
                clearTimeout(buscadorPulsoTimer);
                buscadorPulsoTimer = setTimeout(function () { buscadorBg.classList.remove('is-typing'); }, 470);
            }
            function syncBuscadorClear() {
                if (!buscadorClear || !buscador) return;
                var has = buscador.value.trim().length > 0;
                buscadorClear.classList.toggle('hidden', !has);
                buscadorClear.classList.toggle('flex', has);
            }
            if (buscador) {
                buscador.addEventListener('input', function () { syncBuscadorClear(); pulsoBuscador(); aplicarFiltros(); });
                buscador.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') { buscador.value=''; syncBuscadorClear(); pulsoBuscador(); aplicarFiltros(); buscador.blur(); }
                });
            }
            if (buscadorClear && buscador) {
                buscadorClear.addEventListener('click', function () { buscador.value=''; syncBuscadorClear(); pulsoBuscador(); aplicarFiltros(); buscador.focus(); });
            }

            function syncCatLabel() {
                if (!catLabel || !categorias) return;
                var v = categorias.value;
                var labels = { '':'Categorías', 'música':'Música', 'bares':'Bares', 'comida':'Comida', 'arte':'Arte', 'eventos':'Eventos', 'naturaleza':'Naturaleza' };
                catLabel.textContent = labels[v] || 'Categorías';
                catLabel.classList.remove('is-swap');
                void catLabel.offsetWidth;
                catLabel.classList.add('is-swap');
                var iconMap = { '':'layout-grid', 'música':'music', 'bares':'martini', 'comida':'utensils-crossed', 'arte':'palette', 'eventos':'calendar-days', 'naturaleza':'leaf' };
                var iconEl = document.getElementById('categorias-icon');
                if (iconEl) {
                    iconEl.innerHTML = '<i data-lucide="' + (iconMap[v] || 'layout-grid') + '" class="size-[18px]"></i>';
                    try{ if(window.lucide) lucide.createIcons({nodes:[iconEl]}); }catch(e){}
                    iconEl.classList.remove('is-swap');
                    void iconEl.offsetWidth;
                    iconEl.classList.add('is-swap');
                }
                var chevron = document.getElementById('categorias-chevron');
                if (chevron) chevron.style.transform = '';
            }

            if (catBtn && catPanel) {
                catBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var abrir = catPanel.classList.contains('hidden');
                    if (abrir) abrirCategorias(); else cerrarCategorias();
                    var chevron = document.getElementById('categorias-chevron');
                    if (chevron) chevron.style.transform = abrir ? 'rotate(180deg)' : '';
                });
            }
            Array.prototype.forEach.call(document.querySelectorAll('.categoria-opt'), function (opt) {
                opt.addEventListener('click', function () {
                    var val = opt.getAttribute('data-value') || '';
                    var label = opt.getAttribute('data-label') || 'Categorías';
                    if (categorias) categorias.value = val;
                    Array.prototype.forEach.call(document.querySelectorAll('.categoria-opt'), function (o) { o.classList.toggle('is-active', o === opt); });
                    syncCatLabel();
                    cerrarCategorias();
                    aplicarFiltros();
                });
            });

            /* Menu */
            if (btnMenu && menuPanel) {
                btnMenu.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var abierto = !menuPanel.classList.contains('hidden');
                    if (abierto) { cerrarMenu(); }
                    else { menuPanel.classList.remove('hidden'); menuPanel.classList.add('menu-open'); btnMenu.setAttribute('aria-expanded','true'); }
                });
            }
            document.addEventListener('click', function (e) {
                if (menuPanel && !menuPanel.classList.contains('hidden') && !menuPanel.contains(e.target) && !(btnMenu && btnMenu.contains(e.target))) cerrarMenu();
                if (catPanel && !catPanel.classList.contains('hidden') && !catPanel.contains(e.target) && !(catBtn && catBtn.contains(e.target))) cerrarCategorias();
            });

            /* Lugares panel */
            if (lugaresCerrar) lugaresCerrar.addEventListener('click', cerrarLugares);
            if (listaLugares) {
                listaLugares.addEventListener('click', function (e) {
                    var card = e.target.closest('.lugar-card');
                    if (!card) return;
                    var lat = parseFloat(card.getAttribute('data-lat'));
                    var lng = parseFloat(card.getAttribute('data-lng'));
                    var nombre = card.getAttribute('data-nombre') || '';
                    if (!isNaN(lat) && !isNaN(lng)) enfocarLugar(lat, lng, nombre, true);
                });
            }

            /* Floating buttons */
            function mostrarUbicacion2d(lat, lng, precision) {
                if (!map) { return; }
                if (marcadorUbicacion2d) { map.removeLayer(marcadorUbicacion2d); marcadorUbicacion2d = null; }
                if (circuloUbicacion2d) { map.removeLayer(circuloUbicacion2d); circuloUbicacion2d = null; }

                var radio = Number(precision);
                if (isFinite(radio) && radio > 0) {
                    circuloUbicacion2d = L.circle([lat, lng], {
                        radius: Math.min(Math.max(radio, 10), 400),
                        color: '#4da3ff',
                        weight: 1,
                        opacity: 0.4,
                        fillColor: '#4da3ff',
                        fillOpacity: 0.08,
                        interactive: false
                    }).addTo(map);
                }

                var icono = L.divIcon({
                    className: 'ubicacion-2d',
                    html: '<span class="ubicacion-2d-pulse"></span><span class="ubicacion-2d-dot"></span>',
                    iconSize: [22, 22],
                    iconAnchor: [11, 11]
                });

                marcadorUbicacion2d = L.marker([lat, lng], { icon: icono, zIndexOffset: 1200, keyboard: false, title: 'Estás aquí' })
                    .addTo(map)
                    .bindPopup('<div class="ubicacion-popup-text"><span class="ubicacion-popup-dot" aria-hidden="true"></span>Estás aquí</div>', {
                        offset: [0, -10],
                        closeButton: true,
                        className: 'ubicacion-popup',
                        maxWidth: 220,
                        autoPanPadding: [28, 70]
                    });

                marcadorUbicacion2d.openPopup();
            }

            Array.prototype.forEach.call(document.querySelectorAll('.fbtn[data-accion]'), function (btn) {
                btn.addEventListener('click', function () {
                    var accion = btn.getAttribute('data-accion');
                    if (accion === 'ubicacion') {
                        if (!navigator.geolocation) { aviso('Tu navegador no soporta geolocalización.'); return; }
                        if (btn.classList.contains('is-locating')) { return; }
                        btn.classList.add('is-locating');
                        btn.setAttribute('aria-busy', 'true');
                        aviso('Buscando tu ubicación...');
                        navigator.geolocation.getCurrentPosition(function (pos) {
                            var lat = pos.coords.latitude, lng = pos.coords.longitude, precision = pos.coords.accuracy;
                            if (activo3d && mapa3d) {
                                mapa3d.flyTo({ center: [lng, lat], zoom: 16, pitch: (esMovil && esMovil.matches) ? 48 : 56, bearing: -18, duration: reduceMotion ? 0 : 1200 });
                                if (marcadorUbicacion3d) { try { marcadorUbicacion3d.remove(); } catch (e) {} }
                                var elUbi = document.createElement('div');
                                elUbi.className = 'ubicacion-3d';
                                elUbi.innerHTML = '<span class="ubicacion-3d-pulse"></span><span class="ubicacion-3d-dot"></span>';
                                marcadorUbicacion3d = new maplibregl.Marker({ element: elUbi, anchor: 'center' })
                                    .setLngLat([lng, lat])
                                    .setPopup(new maplibregl.Popup({ offset: 14, closeButton: false, className: 'orbita-popup' }).setHTML('<div style="padding:2px 4px;font-size:12px;font-weight:700;color:#fff3d8">Estás aquí</div>'))
                                    .addTo(mapa3d);
                                marcadorUbicacion3d.togglePopup();
                            } else {
                                mostrarUbicacion2d(lat, lng, precision);
                                volarLugar(lat, lng, 16);
                            }
                            btn.classList.remove('is-locating');
                            btn.classList.add('is-active');
                            btn.setAttribute('aria-busy', 'false');
                            btn.setAttribute('aria-pressed', 'true');
                            aviso('Estás aquí.');
                        }, function () {
                            btn.classList.remove('is-locating');
                            btn.setAttribute('aria-busy', 'false');
                            aviso('No pudimos obtener tu ubicación.');
                        }, { enableHighAccuracy: true, timeout: 8000 });
                        return;
                    }
                    if (accion === '3d') { if (activo3d) desactivar3d(); else activar3d(); return; }
                    if (accion === 'lugares') { toggleLugares(); return; }
                    if (accion === 'mio') { if (panelMio && panelMio.classList.contains('is-open')) cerrarMio(); else abrirMio(); return; }
                    if (accion === 'orbitito') { toggleOrbitito(); return; }
                });
            });

            /* Admin modal */
            var adminModal = document.getElementById('admin-places-modal');
            var adminOpen = document.getElementById('admin-places-open');
            var adminClose = document.getElementById('admin-places-close');
            var adminCancel = null;
            var adminForm = document.getElementById('admin-place-form');
            var adminMsg = document.getElementById('admin-place-hint');
            function adminSetMsg(msg, isErr) { if(!adminMsg) return; adminMsg.textContent = msg || ''; adminMsg.className = 'text-xs ' + (isErr ? 'text-red-300' : 'text-emerald-300'); }
            if (adminOpen) adminOpen.addEventListener('click', function (e) { e.preventDefault(); cerrarMenu(); abrirAdminModal(); });
            if (adminClose) adminClose.addEventListener('click', cerrarAdminModal);
            if (adminCancel) adminCancel.addEventListener('click', cerrarAdminModal);
            if (adminModal) adminModal.addEventListener('click', function (e) { if (e.target === adminModal) cerrarAdminModal(); });

            if (adminForm) adminForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!AUTH.isAdmin) return;
                var fd = new FormData(adminForm);
                var payload = {};
                fd.forEach(function (v, k) { payload[k] = v; });
                adminSetMsg('Guardando...', false);
                try {
                    var data = await fetchJSON(AUTH.adminPlaceStoreUrl, { method: 'POST', body: JSON.stringify(payload) });
                    adminSetMsg(data.message || 'Lugar agregado.', false);
                    adminForm.reset();
                    await cargarLugaresAdmin();
                } catch (err) {
                    adminSetMsg(err.message || 'No se pudo agregar.', true);
                }
            });

            document.addEventListener('click', async function (e) {
                var delBtn = e.target.closest('[data-delete-place-id]');
                if (delBtn && AUTH.isAdmin) {
                    e.preventDefault();
                    if (!confirm('¿Quitar este lugar agregado?')) return;
                    delBtn.disabled = true;
                    try {
                        var d = await fetchJSON('/admin/places/' + encodeURIComponent(delBtn.getAttribute('data-delete-place-id')), { method: 'DELETE' });
                        adminSetMsg(d.message || 'Lugar quitado.', false);
                        await cargarLugaresAdmin();
                    } catch (err) { adminSetMsg(err.message || 'No se pudo quitar.', true); delBtn.disabled = false; }
                    return;
                }
                var blockBtn = e.target.closest('[data-block-key]');
                if (blockBtn && AUTH.isAdmin) {
                    e.preventDefault();
                    if (!confirm('¿Quitar este lugar del mapa?')) return;
                    blockBtn.disabled = true;
                    try {
                        var b = await fetchJSON(AUTH.adminPlaceBlockUrl, { method: 'POST', body: JSON.stringify({ place_key: blockBtn.getAttribute('data-block-key'), place_name: blockBtn.getAttribute('data-block-name') }) });
                        adminSetMsg(b.message || 'Lugar ocultado.', false);
                        await cargarLugaresAdmin();
                    } catch (err) { adminSetMsg(err.message || 'No se pudo ocultar.', true); blockBtn.disabled = false; }
                    return;
                }
                var unblockBtn = e.target.closest('[data-unblock-key]');
                if (unblockBtn && AUTH.isAdmin) {
                    e.preventDefault();
                    unblockBtn.disabled = true;
                    try {
                        var u = await fetchJSON(AUTH.adminPlaceUnblockUrl, { method: 'POST', body: JSON.stringify({ place_key: unblockBtn.getAttribute('data-unblock-key') }) });
                        adminSetMsg(u.message || 'Lugar restaurado.', false);
                        await cargarLugaresAdmin();
                    } catch (err) { adminSetMsg(err.message || 'No se pudo restaurar.', true); unblockBtn.disabled = false; }
                    return;
                }
            });

            /* Escape closes panels */
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                if (adminModal && !adminModal.classList.contains('hidden')) { cerrarAdminModal(); return; }
                if (orbititoPanel && orbititoPanel.classList.contains('is-open')) { cerrarOrbitito(); return; }
                if (panelMio && panelMio.classList.contains('is-open')) { cerrarMio(); return; }
                if (panelLugares && panelLugares.classList.contains('is-open')) { cerrarLugares(); return; }
                cerrarMenu(); cerrarCategorias();
            });

            /* Bienvenida para invitados */
            var bienvenidaInvitado = document.getElementById('guest-welcome');
            if (bienvenidaInvitado) {
                var bienvenidaTimer = null;
                var bienvenidaVisible = false;
                var cerrarBienvenida = function () {
                    if (bienvenidaInvitado.classList.contains('is-leaving')) { return; }
                    clearTimeout(bienvenidaTimer);
                    bienvenidaInvitado.classList.add('is-leaving');
                    setTimeout(function () {
                        if (bienvenidaInvitado && bienvenidaInvitado.parentNode) { bienvenidaInvitado.remove(); }
                    }, reduceMotion ? 0 : 480);
                };
                var programarBienvenida = function (ms) {
                    clearTimeout(bienvenidaTimer);
                    bienvenidaTimer = setTimeout(cerrarBienvenida, ms);
                };
                var mostrarBienvenida = function () {
                    if (bienvenidaVisible) { return; }
                    bienvenidaVisible = true;
                    bienvenidaInvitado.classList.add('is-visible');
                    programarBienvenida(10000);
                };
                if (document.documentElement.getAttribute('data-orbita-listo') === '1') {
                    mostrarBienvenida();
                } else {
                    document.addEventListener('orbita:mapa-listo', mostrarBienvenida, { once: true });
                }
                var pausarBienvenida = function () {
                    if (!bienvenidaVisible) { return; }
                    clearTimeout(bienvenidaTimer);
                    bienvenidaInvitado.classList.add('is-paused');
                };
                var reanudarBienvenida = function () {
                    if (!bienvenidaVisible || bienvenidaInvitado.classList.contains('is-leaving')) { return; }
                    bienvenidaInvitado.classList.remove('is-paused');
                    programarBienvenida(4000);
                };
                bienvenidaInvitado.addEventListener('mouseenter', pausarBienvenida);
                bienvenidaInvitado.addEventListener('mouseleave', reanudarBienvenida);
                bienvenidaInvitado.addEventListener('focusin', pausarBienvenida);
                bienvenidaInvitado.addEventListener('focusout', function (ev) {
                    if (!bienvenidaInvitado.contains(ev.relatedTarget)) { reanudarBienvenida(); }
                });
                var cerrarBienvenidaBtn = bienvenidaInvitado.querySelector('[data-close-welcome]');
                if (cerrarBienvenidaBtn) { cerrarBienvenidaBtn.addEventListener('click', cerrarBienvenida); }
            }

            /* Init */
            try { if (window.lucide) { lucide.createIcons(); } } catch (e) {}
            syncCatLabel();
            cargarLugaresAdmin();

        })();

        /* ==========================================================
           Pantalla de carga
           ========================================================== */
        (function () {
            var barra = document.getElementById('barra-progreso');
            var loader = document.getElementById('pantalla-carga');
            var anunciarMapaListo = function () {
                document.documentElement.setAttribute('data-orbita-listo', '1');
                document.dispatchEvent(new CustomEvent('orbita:mapa-listo'));
            };
            if (!barra || !loader) { if (loader) loader.style.display = 'none'; anunciarMapaListo(); return; }
            var progreso = 0;
            var t = setInterval(function () {
                progreso = Math.min(100, progreso + Math.random() * 18 + 8);
                barra.style.width = progreso + '%';
                if (progreso >= 100) {
                    clearInterval(t);
                    setTimeout(function () {
                        loader.style.opacity = '0';
                        loader.style.pointerEvents = 'none';
                        setTimeout(function () { loader.style.display = 'none'; anunciarMapaListo(); }, 700);
                    }, 200);
                }
            }, 180);
        })();
    </script>

</body>
</html>
