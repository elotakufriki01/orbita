<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel de administración de Órbita: lugares, comentarios, calificaciones y cuentas.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administración — Órbita</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <style>
        .admin-tabs::-webkit-scrollbar{display:none}
        .admin-scroll{scrollbar-width:thin;scrollbar-color:rgba(148,163,184,0.28) transparent}
        .admin-scroll::-webkit-scrollbar{width:6px;height:6px}
        .admin-scroll::-webkit-scrollbar-thumb{background:rgba(148,163,184,0.28);border-radius:999px}
        .admin-scroll::-webkit-scrollbar-thumb:hover{background:rgba(148,163,184,0.45)}
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#080e1b] text-white antialiased" style="font-family:'DM Sans',ui-sans-serif,system-ui,sans-serif">

    {{-- Fondo decorativo --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-40 -top-40 size-[520px] rounded-full bg-[#ff4991]/10 blur-[140px]"></div>
        <div class="absolute -right-32 top-24 size-[460px] rounded-full bg-[#ffb95f]/10 blur-[140px]"></div>
        <div class="absolute bottom-[-180px] left-1/3 size-[520px] rounded-full bg-[#00e5ff]/[0.07] blur-[150px]"></div>
        <div class="absolute inset-0 opacity-[0.16]" style="background-image:linear-gradient(rgba(148,163,184,0.16) 1px,transparent 1px),linear-gradient(90deg,rgba(148,163,184,0.16) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(ellipse at 50% 0%,black 10%,transparent 72%)"></div>
    </div>

    {{-- Barra superior --}}
    <header class="sticky top-0 z-40 border-b border-white/10 bg-[rgba(8,14,27,0.82)] backdrop-blur-xl">
        <div class="mx-auto flex h-[66px] max-w-[1400px] items-center gap-3 px-4 sm:px-6">
            <a href="{{ route('mapa') }}" class="flex shrink-0 items-center gap-2.5" aria-label="Volver al mapa de Órbita">
                <img src="/favicon.svg" alt="" class="h-10 w-10 object-contain drop-shadow-[0_6px_16px_rgba(255,73,145,0.35)]">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="h-6 w-auto sm:h-7">
            </a>
            <span class="ml-1 hidden rounded-full border border-[#ffb95f]/35 bg-[#ffb95f]/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[1.6px] text-[#ffcf7a] sm:inline-flex">Admin</span>

            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                <a href="{{ route('mapa') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-white/10 bg-white/[0.04] px-3 text-sm font-semibold text-white/70 transition hover:border-[#ffb95f]/40 hover:bg-[#ffb95f]/10 hover:text-white">
                    <i data-lucide="map" class="size-4"></i>
                    <span class="hidden sm:inline">Volver al mapa</span>
                </a>
                <div class="hidden items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] py-1.5 pl-1.5 pr-3 md:flex">
                    <span class="flex size-7 items-center justify-center rounded-lg bg-[linear-gradient(135deg,#ff4991,#ffb95f)] text-[11px] font-extrabold text-[#1a1208]">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                    </span>
                    <span class="max-w-[180px] truncate text-xs text-white/65">{{ auth()->user()->email }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Cerrar sesión" aria-label="Cerrar sesión" class="inline-flex size-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.04] text-[#ff4991]/80 transition hover:border-[#ff4991]/40 hover:bg-[#ff4991]/12 hover:text-[#ff4991]">
                        <i data-lucide="log-out" class="size-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="relative mx-auto max-w-[1400px] px-4 pb-24 pt-8 sm:px-6 sm:pt-10">

        {{-- Encabezado --}}
        <section class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[2.4px] text-[#ffb95f]/80">
                    <span class="inline-flex size-1.5 rounded-full bg-[#ff4991] shadow-[0_0_12px_rgba(255,73,145,0.9)]"></span>
                    Panel de control
                </p>
                <h1 class="mt-2 bg-[linear-gradient(100deg,#fff_10%,#ffd9a8_45%,#ffb95f_70%,#ff4991_100%)] bg-clip-text text-4xl font-extrabold tracking-[-1.2px] text-transparent sm:text-5xl" style="font-family:'Outfit',sans-serif">
                    Administración
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/50">
                    Maneja los lugares del mapa, modera los comentarios y calificaciones, y administra las cuentas creadas por los usuarios.
                </p>
            </div>
            <div class="flex items-center gap-2 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-xs text-white/50">
                <i data-lucide="shield-check" class="size-4 text-[#4ade80]"></i>
                Sesión de administrador
            </div>
        </section>

        {{-- Estadísticas --}}
        @php
            $statCards = [
                ['label' => 'Lugares', 'value' => $stats['places'], 'icon' => 'map-pinned', 'hex' => '#ff4991', 'tab' => 'lugares', 'hint' => 'registrados en el mapa'],
                ['label' => 'Comentarios', 'value' => $stats['comments'], 'icon' => 'message-square-text', 'hex' => '#00e5ff', 'tab' => 'comentarios', 'hint' => 'con texto publicado'],
                ['label' => 'Calificaciones', 'value' => $stats['ratings'], 'icon' => 'star', 'hex' => '#ffb95f', 'tab' => 'calificaciones', 'hint' => 'estrellas registradas'],
                ['label' => 'Cuentas', 'value' => $stats['users'], 'icon' => 'users', 'hex' => '#a78bfa', 'tab' => 'cuentas', 'hint' => 'usuarios creados'],
            ];
        @endphp
        <section class="mt-7 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($statCards as $card)
                <button type="button" data-admin-tab-link="{{ $card['tab'] }}" class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.9),rgba(13,18,34,0.9))] p-4 text-left transition hover:-translate-y-0.5 hover:border-white/20 hover:shadow-[0_18px_40px_rgba(0,0,0,0.45)]">
                    <span class="pointer-events-none absolute inset-x-0 top-0 h-px" style="background:linear-gradient(90deg,transparent,{{ $card['hex'] }}aa,transparent)"></span>
                    <span class="flex items-center justify-between">
                        <span class="flex size-9 items-center justify-center rounded-xl" style="background:{{ $card['hex'] }}1f;color:{{ $card['hex'] }}">
                            <i data-lucide="{{ $card['icon'] }}" class="size-[18px]"></i>
                        </span>
                        <i data-lucide="arrow-up-right" class="size-4 text-white/20 transition group-hover:text-white/60"></i>
                    </span>
                    <span class="mt-3 block text-3xl font-extrabold tracking-[-1px] text-white" style="font-family:'Outfit',sans-serif">{{ $card['value'] }}</span>
                    <span class="mt-0.5 block text-sm font-semibold text-white/75">{{ $card['label'] }}</span>
                    <span class="block text-[11px] text-white/35">{{ $card['hint'] }}</span>
                </button>
            @endforeach
        </section>

        {{-- Pestañas --}}
        <nav class="admin-tabs mt-8 flex gap-2 overflow-x-auto pb-1" style="scrollbar-width:none;-ms-overflow-style:none" role="tablist" aria-label="Secciones de administración">
            @foreach ([
                ['id' => 'lugares', 'label' => 'Lugares', 'icon' => 'map-pin', 'count' => $stats['places']],
                ['id' => 'comentarios', 'label' => 'Comentarios', 'icon' => 'messages-square', 'count' => $stats['comments']],
                ['id' => 'calificaciones', 'label' => 'Calificaciones', 'icon' => 'star', 'count' => $stats['ratings']],
                ['id' => 'cuentas', 'label' => 'Cuentas', 'icon' => 'users-round', 'count' => $stats['users']],
            ] as $tab)
                <button type="button" role="tab" data-admin-tab="{{ $tab['id'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="panel-{{ $tab['id'] }}"
                    class="admin-tab inline-flex shrink-0 items-center gap-2 rounded-xl border px-3.5 py-2.5 text-sm font-semibold transition {{ $loop->first ? 'border-[#ffb95f]/45 bg-[linear-gradient(135deg,rgba(255,73,145,0.2),rgba(255,185,95,0.16))] text-white shadow-[0_8px_24px_rgba(255,73,145,0.14)]' : 'border-white/10 bg-white/[0.03] text-white/55 hover:bg-white/[0.06] hover:text-white' }}">
                    <i data-lucide="{{ $tab['icon'] }}" class="size-4"></i>
                    {{ $tab['label'] }}
                    <span class="rounded-md bg-black/25 px-1.5 py-0.5 text-[10px] font-bold text-white/55">{{ $tab['count'] }}</span>
                </button>
            @endforeach
        </nav>

        {{-- Panel: Lugares --}}
        <section id="panel-lugares" data-admin-panel="lugares" role="tabpanel" class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,380px)_minmax(0,1fr)]">

            <div class="self-start rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)] lg:sticky lg:top-[86px]">
                <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-[#ff4991]/15 text-[#ff4991]"><i data-lucide="map-pin-plus" class="size-4"></i></span>
                    <div>
                        <p class="text-sm font-bold text-white">Nuevo lugar</p>
                        <p class="text-[11px] text-white/40">Se agrega al mapa al instante.</p>
                    </div>
                </div>
                <form id="admin-place-form" class="space-y-3 p-5">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs text-[#cbd5e1]">Nombre
                            <input name="name" required maxlength="120" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="Nombre del lugar">
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Categoría
                            <select name="category" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition focus:border-[#ff4991]/50">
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
                            <input name="lat" required type="number" step="any" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="3.4516">
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Longitud
                            <input name="lng" required type="number" step="any" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="-76.5320">
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs text-[#cbd5e1]">Tipo / color
                            <select name="type" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition focus:border-[#ff4991]/50">
                                <option value="pink">Rosa</option>
                                <option value="orange">Naranja</option>
                                <option value="dark">Oscuro</option>
                            </select>
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Icono
                            <select name="icon" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition focus:border-[#ff4991]/50">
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
                        <textarea name="description" required maxlength="500" rows="3" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="Descripción corta del lugar"></textarea>
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs text-[#cbd5e1]">Horario
                            <input name="hours" required maxlength="255" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="Lun–Dom: 10 a. m. – 8 p. m.">
                        </label>
                        <label class="block text-xs text-[#cbd5e1]">Entrada
                            <select name="entry" required class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition focus:border-[#ff4991]/50">
                                <option value="gratis">Gratis</option>
                                <option value="pago">Con costo</option>
                                <option value="variable">Según evento</option>
                                <option value="consultar">Consultar</option>
                            </select>
                        </label>
                    </div>
                    <label class="block text-xs text-[#cbd5e1]">Cómo llegar (MIO)
                        <input name="mio" required maxlength="255" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="MIO: estación ... rutas ...">
                    </label>
                    <label class="block text-xs text-[#cbd5e1]">Imagen (URL opcional)
                        <input name="image_url" type="url" maxlength="2048" class="mt-1 w-full rounded-xl border border-white/10 bg-[#0f1729] px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/50" placeholder="https://...">
                    </label>
                    <button type="submit" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[linear-gradient(135deg,#ff4991,#ffb95f)] px-4 py-3 text-sm font-extrabold text-[#1a1208] shadow-[0_10px_28px_rgba(255,73,145,0.28)] transition hover:brightness-105 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60">
                        <i data-lucide="plus" class="size-4"></i>
                        Agregar lugar
                    </button>
                </form>
            </div>

            <div class="space-y-5">
                <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center rounded-xl bg-[#ffb95f]/12 text-[#ffb95f]"><i data-lucide="map-pinned" class="size-4"></i></span>
                            <div>
                                <p class="text-sm font-bold text-white">Lugares registrados</p>
                                <p class="text-[11px] text-white/40">Agregados desde el panel de administración.</p>
                            </div>
                        </div>
                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-1 text-[11px] font-semibold text-white/55">{{ $places->count() }} en total</span>
                    </div>
                    <div class="p-3 sm:p-4">
                        @forelse ($places as $place)
                            <div class="group flex items-center gap-3 rounded-xl px-3 py-3 transition hover:bg-white/[0.04]">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] {{ $place->type === 'pink' ? 'text-[#ff4991]' : ($place->type === 'orange' ? 'text-[#ffb95f]' : 'text-[#00e5ff]') }}">
                                    <i data-lucide="{{ $place->icon }}" class="size-[18px]"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-white">{{ $place->name }}</p>
                                    <p class="truncate text-[11px] text-white/40">
                                        {{ ucfirst($place->category) }} · {{ $place->lat }}, {{ $place->lng }}
                                        @if ($place->creator) · por {{ $place->creator->name }} @endif
                                    </p>
                                </div>
                                <button type="button" data-delete-place="{{ $place->id }}" data-name="{{ $place->name }}" title="Eliminar lugar" class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg border border-red-400/20 bg-red-500/[0.08] text-red-300/80 transition hover:border-red-400/45 hover:bg-red-500/15 hover:text-red-200">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                </button>
                            </div>
                        @empty
                            <div class="flex flex-col items-center gap-2 py-10 text-center">
                                <span class="flex size-12 items-center justify-center rounded-2xl bg-white/[0.04] text-white/25"><i data-lucide="map" class="size-5"></i></span>
                                <p class="text-sm font-semibold text-white/60">Todavía no hay lugares agregados</p>
                                <p class="text-xs text-white/35">Usa el formulario para sumar el primero.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center rounded-xl bg-[#00e5ff]/12 text-[#00e5ff]"><i data-lucide="landmark" class="size-4"></i></span>
                            <div>
                                <p class="text-sm font-bold text-white">Lugares base del mapa</p>
                                <p class="text-[11px] text-white/40">Los {{ $basePlaces->count() }} parches originales de Cali. Ocúltalos o muéstralos en el mapa.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if ($blockedCount > 0)
                                <span class="rounded-full border border-[#ff4991]/25 bg-[#ff4991]/10 px-2.5 py-1 text-[11px] font-semibold text-[#ff9ab8]">{{ $blockedCount }} {{ $blockedCount === 1 ? 'oculto' : 'ocultos' }}</span>
                            @endif
                            <label class="relative">
                                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-white/30"></i>
                                <input type="search" data-admin-filter="base-places-list" placeholder="Buscar lugar base..." class="h-10 w-full rounded-xl border border-white/10 bg-[#0f1729] pl-9 pr-3 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#00e5ff]/45 sm:w-64">
                            </label>
                        </div>
                    </div>

                    <div id="base-places-list" class="admin-scroll max-h-[560px] space-y-1 overflow-y-auto p-3 sm:p-4">
                        @foreach ($basePlaces as $base)
                            @php($tone = match ($base['tone']) {
                                'pink' => 'border-[#ff4991]/20 bg-[#ff4991]/10 text-[#ff4991]',
                                'orange' => 'border-[#ffb95f]/20 bg-[#ffb95f]/10 text-[#ffb95f]',
                                default => 'border-[#00e5ff]/20 bg-[#00e5ff]/10 text-[#00e5ff]',
                            })
                            <div data-search="{{ mb_strtolower($base['name'].' '.$base['category']) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-white/[0.04]">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border {{ $tone }} {{ $base['blocked'] ? 'opacity-50' : '' }}">
                                    <i data-lucide="{{ $base['icon'] }}" class="size-[18px]"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold {{ $base['blocked'] ? 'text-white/45 line-through' : 'text-white' }}">{{ $base['name'] }}</p>
                                    <p class="truncate text-[11px] text-white/40">{{ ucfirst($base['category']) }} · {{ $base['lat'] }}, {{ $base['lng'] }}</p>
                                </div>
                                <span class="hidden shrink-0 items-center gap-1 rounded-md border px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.5px] sm:inline-flex {{ $base['blocked'] ? 'border-[#ff4991]/25 bg-[#ff4991]/10 text-[#ff9ab8]' : 'border-emerald-400/25 bg-emerald-500/10 text-emerald-200' }}">
                                    <span class="size-1.5 rounded-full {{ $base['blocked'] ? 'bg-[#ff4991]' : 'bg-emerald-400' }}"></span>
                                    {{ $base['blocked'] ? 'Oculto' : 'Visible' }}
                                </span>
                                @if ($base['blocked'])
                                    <button type="button" data-unblock-place="{{ $base['key'] }}" data-name="{{ $base['name'] }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-emerald-400/25 bg-emerald-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-emerald-200 transition hover:bg-emerald-500/20">
                                        <i data-lucide="rotate-ccw" class="size-3.5"></i> <span class="hidden sm:inline">Restaurar</span>
                                    </button>
                                @else
                                    <button type="button" data-block-base="{{ $base['key'] }}" data-name="{{ $base['name'] }}" title="Ocultar del mapa" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.04] px-2.5 py-1.5 text-[11px] font-semibold text-white/55 transition hover:border-[#ff4991]/30 hover:bg-[#ff4991]/10 hover:text-[#ff9ab8]">
                                        <i data-lucide="eye-off" class="size-3.5"></i> <span class="hidden sm:inline">Ocultar</span>
                                    </button>
                                @endif
                            </div>
                        @endforeach

                        @foreach ($extraBlocked as $blocked)
                            <div data-search="{{ mb_strtolower($blocked->place_name) }}" class="flex items-center gap-3 rounded-xl border border-[#ff4991]/15 bg-[#ff4991]/[0.04] px-3 py-2.5">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-white/35"><i data-lucide="eye-off" class="size-[18px]"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-white/45 line-through">{{ $blocked->place_name }}</p>
                                    <p class="truncate text-[11px] text-white/35">Oculto manualmente · {{ $blocked->place_key }}</p>
                                </div>
                                <button type="button" data-unblock-place="{{ $blocked->place_key }}" data-name="{{ $blocked->place_name }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-emerald-400/25 bg-emerald-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-emerald-200 transition hover:bg-emerald-500/20">
                                    <i data-lucide="rotate-ccw" class="size-3.5"></i> <span class="hidden sm:inline">Restaurar</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Panel: Comentarios --}}
        <section id="panel-comentarios" data-admin-panel="comentarios" role="tabpanel" class="mt-5 hidden">
            <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-[#00e5ff]/12 text-[#00e5ff]"><i data-lucide="messages-square" class="size-4"></i></span>
                        <div>
                            <p class="text-sm font-bold text-white">Comentarios publicados</p>
                            <p class="text-[11px] text-white/40">Modera las reseñas que los usuarios dejaron en los lugares.</p>
                        </div>
                    </div>
                    <label class="relative">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-white/30"></i>
                        <input type="search" data-admin-filter="comments-list" placeholder="Buscar comentario..." class="h-10 w-full rounded-xl border border-white/10 bg-[#0f1729] pl-9 pr-3 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#00e5ff]/45 sm:w-64">
                    </label>
                </div>

                <div id="comments-list" class="space-y-2 p-3 sm:p-4">
                    @forelse ($comments as $comment)
                        <article data-search="{{ mb_strtolower(($comment->user?->name ?? '').' '.($comment->user?->email ?? '').' '.$comment->place_name.' '.$comment->comment) }}" class="group rounded-2xl border border-white/[0.06] bg-white/[0.02] p-4 transition hover:border-white/12 hover:bg-white/[0.04]">
                            <div class="flex items-start gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[linear-gradient(135deg,rgba(0,229,255,0.22),rgba(255,73,145,0.18))] text-xs font-extrabold text-white">
                                    {{ mb_strtoupper(mb_substr($comment->user?->name ?? 'U', 0, 2)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-sm font-bold text-white">{{ $comment->user?->name ?? 'Usuario eliminado' }}</p>
                                        <span class="text-[11px] text-white/35">en</span>
                                        <p class="text-sm font-semibold text-[#ffcf7a]">{{ $comment->place_name }}</p>
                                    </div>
                                    <div class="mt-1 flex items-center gap-1">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <i data-lucide="star" class="size-3.5 {{ $star <= $comment->rating ? 'fill-[#ffb95f] text-[#ffb95f]' : 'text-white/15' }}"></i>
                                        @endfor
                                        <span class="ml-1 text-[11px] font-semibold text-white/40">{{ $comment->rating }}/5</span>
                                    </div>
                                    <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $comment->comment }}</p>
                                </div>
                                <button type="button" data-delete-review="{{ $comment->id }}" data-name="{{ $comment->user?->name ?? 'esta reseña' }}" title="Eliminar comentario" class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg border border-red-400/20 bg-red-500/[0.08] text-red-300/80 transition hover:border-red-400/45 hover:bg-red-500/15 hover:text-red-200">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                </button>
                            </div>
                            <p class="mt-3 border-t border-white/[0.06] pt-2 text-right text-[11px] text-white/30" title="{{ $comment->created_at?->format('d/m/Y H:i') }}">
                                {{ $comment->created_at?->locale('es')->diffForHumans() }}
                            </p>
                        </article>
                    @empty
                        <div class="flex flex-col items-center gap-2 py-12 text-center">
                            <span class="flex size-12 items-center justify-center rounded-2xl bg-white/[0.04] text-white/25"><i data-lucide="message-square-dashed" class="size-5"></i></span>
                            <p class="text-sm font-semibold text-white/60">Sin comentarios todavía</p>
                            <p class="text-xs text-white/35">Cuando los usuarios escriban reseñas, aparecerán aquí.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Panel: Calificaciones --}}
        <section id="panel-calificaciones" data-admin-panel="calificaciones" role="tabpanel" class="mt-5 hidden">
            <div class="grid gap-5 lg:grid-cols-[minmax(0,340px)_minmax(0,1fr)]">
                <div class="space-y-5">
                    <div class="relative overflow-hidden rounded-2xl border border-[#ffb95f]/25 bg-[linear-gradient(160deg,rgba(255,185,95,0.14),rgba(13,18,34,0.92)_55%)] p-5 shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                        <div class="pointer-events-none absolute -right-10 -top-10 size-32 rounded-full bg-[#ffb95f]/15 blur-3xl"></div>
                        <p class="text-[11px] font-bold uppercase tracking-[1.8px] text-[#ffb95f]/75">Promedio general</p>
                        <div class="mt-3 flex items-end gap-2">
                            <span class="text-6xl font-extrabold leading-none tracking-[-2px] text-white" style="font-family:'Outfit',sans-serif">{{ number_format($averageRating, 1) }}</span>
                            <span class="pb-1.5 text-sm text-white/40">/ 5</span>
                        </div>
                        <div class="mt-3 flex items-center gap-1">
                            @for ($star = 1; $star <= 5; $star++)
                                <i data-lucide="star" class="size-5 {{ $star <= round($averageRating) ? 'fill-[#ffb95f] text-[#ffb95f]' : 'text-white/15' }}"></i>
                            @endfor
                        </div>
                        <p class="mt-3 text-xs text-white/45">{{ $totalReviews }} {{ $totalReviews === 1 ? 'calificación registrada' : 'calificaciones registradas' }} en total.</p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] p-5 shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                        <p class="text-sm font-bold text-white">Distribución</p>
                        <div class="mt-4 space-y-2.5">
                            @foreach ($ratingBreakdown as $row)
                                <div class="flex items-center gap-2.5">
                                    <span class="flex w-8 items-center gap-1 text-[11px] font-semibold text-white/55">{{ $row['star'] }} <i data-lucide="star" class="size-3 fill-[#ffb95f] text-[#ffb95f]"></i></span>
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-white/[0.06]">
                                        <div class="h-full rounded-full bg-[linear-gradient(90deg,#ff4991,#ffb95f)]" style="width: {{ $row['count'] > 0 ? max(4, round($row['count'] / $ratingMax * 100)) : 0 }}%"></div>
                                    </div>
                                    <span class="w-8 text-right text-[11px] font-semibold text-white/45">{{ $row['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl bg-[#ffb95f]/12 text-[#ffb95f]"><i data-lucide="trophy" class="size-4"></i></span>
                                <div>
                                    <p class="text-sm font-bold text-white">Promedio por lugar</p>
                                    <p class="text-[11px] text-white/40">Los lugares mejor calificados por la comunidad.</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 sm:p-4">
                            @forelse ($ratingsByPlace as $summary)
                                <div class="flex items-center gap-3 rounded-xl px-3 py-3 transition hover:bg-white/[0.04]">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-white">{{ $summary->place_name }}</p>
                                        <p class="text-[11px] text-white/35">{{ $summary->reviews_count }} {{ $summary->reviews_count == 1 ? 'calificación' : 'calificaciones' }}</p>
                                    </div>
                                    <div class="hidden h-1.5 w-28 overflow-hidden rounded-full bg-white/[0.06] sm:block">
                                        <div class="h-full rounded-full bg-[linear-gradient(90deg,#ff4991,#ffb95f)]" style="width: {{ round(((float) $summary->average_rating) / 5 * 100) }}%"></div>
                                    </div>
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-[#ffb95f]/10 px-2 py-1 text-xs font-bold text-[#ffcf7a]">
                                        {{ number_format((float) $summary->average_rating, 1) }}
                                        <i data-lucide="star" class="size-3 fill-[#ffb95f] text-[#ffb95f]"></i>
                                    </span>
                                </div>
                            @empty
                                <div class="flex flex-col items-center gap-2 py-10 text-center">
                                    <span class="flex size-12 items-center justify-center rounded-2xl bg-white/[0.04] text-white/25"><i data-lucide="star-off" class="size-5"></i></span>
                                    <p class="text-sm font-semibold text-white/60">Aún no hay calificaciones</p>
                                    <p class="text-xs text-white/35">Las estrellas de los usuarios aparecerán aquí.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-xl bg-[#ff4991]/12 text-[#ff4991]"><i data-lucide="star" class="size-4"></i></span>
                                <div>
                                    <p class="text-sm font-bold text-white">Calificaciones recientes</p>
                                    <p class="text-[11px] text-white/40">Puedes retirar una calificación individual.</p>
                                </div>
                            </div>
                            <label class="relative hidden sm:block">
                                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-white/30"></i>
                                <input type="search" data-admin-filter="ratings-list" placeholder="Buscar..." class="h-9 w-48 rounded-xl border border-white/10 bg-[#0f1729] pl-9 pr-3 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#ff4991]/45">
                            </label>
                        </div>
                        <div id="ratings-list" class="admin-scroll max-h-[420px] space-y-1 overflow-y-auto p-3 sm:p-4">
                            @forelse ($reviews as $review)
                                <div data-search="{{ mb_strtolower(($review->user?->name ?? '').' '.($review->user?->email ?? '').' '.$review->place_name) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-white/[0.04]">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white/[0.05] text-[10px] font-extrabold text-white/70">
                                        {{ mb_strtoupper(mb_substr($review->user?->name ?? 'U', 0, 2)) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm text-white/80">{{ $review->user?->name ?? 'Usuario eliminado' }} <span class="text-white/30">·</span> <span class="text-white/50">{{ $review->place_name }}</span></p>
                                        <p class="text-[11px] text-white/30">{{ $review->created_at?->locale('es')->diffForHumans() }}{{ $review->comment ? ' · con comentario' : '' }}</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-[#ffcf7a]">{{ $review->rating }} <i data-lucide="star" class="size-3.5 fill-[#ffb95f] text-[#ffb95f]"></i></span>
                                    <button type="button" data-delete-review="{{ $review->id }}" data-name="{{ $review->user?->name ?? 'esta calificación' }}" title="Eliminar calificación" class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-red-300/60 transition hover:bg-red-500/10 hover:text-red-200">
                                        <i data-lucide="trash-2" class="size-3.5"></i>
                                    </button>
                                </div>
                            @empty
                                <div class="flex flex-col items-center gap-2 py-10 text-center">
                                    <span class="flex size-12 items-center justify-center rounded-2xl bg-white/[0.04] text-white/25"><i data-lucide="star" class="size-5"></i></span>
                                    <p class="text-sm font-semibold text-white/60">Sin calificaciones recientes</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Panel: Cuentas --}}
        <section id="panel-cuentas" data-admin-panel="cuentas" role="tabpanel" class="mt-5 hidden">
            <div class="rounded-2xl border border-white/10 bg-[linear-gradient(180deg,rgba(22,27,41,0.92),rgba(13,18,34,0.92))] shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-[#a78bfa]/12 text-[#a78bfa]"><i data-lucide="users-round" class="size-4"></i></span>
                        <div>
                            <p class="text-sm font-bold text-white">Cuentas de usuario</p>
                            <p class="text-[11px] text-white/40">Promueve administradores o elimina cuentas creadas desde el registro.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="hidden rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-1 text-[11px] font-semibold text-white/55 sm:inline-flex">{{ $users->count() }} cuentas</span>
                        <label class="relative">
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-white/30"></i>
                            <input type="search" data-admin-filter="users-list" placeholder="Buscar cuenta..." class="h-10 w-full rounded-xl border border-white/10 bg-[#0f1729] pl-9 pr-3 text-sm text-white outline-none transition placeholder:text-white/25 focus:border-[#a78bfa]/45 sm:w-60">
                        </label>
                    </div>
                </div>

                <div id="users-list" class="space-y-2 p-3 sm:p-4">
                    @forelse ($users as $user)
                        @php($isSelf = $user->id === auth()->id())
                        <div data-search="{{ mb_strtolower($user->name.' '.$user->email.' '.($user->phone ?? '')) }}" class="flex flex-col gap-3 rounded-2xl border border-white/[0.06] bg-white/[0.02] p-4 transition hover:border-white/12 hover:bg-white/[0.04] sm:flex-row sm:items-center">
                            <div class="flex min-w-0 flex-1 items-center gap-3">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold {{ $user->is_admin ? 'bg-[linear-gradient(135deg,#ff4991,#ffb95f)] text-[#1a1208] shadow-[0_8px_20px_rgba(255,73,145,0.25)]' : 'bg-white/[0.06] text-white/70' }}">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="truncate text-sm font-bold text-white">{{ $user->name }}</p>
                                        @if ($user->is_admin)
                                            <span class="inline-flex items-center gap-1 rounded-md border border-[#ffb95f]/30 bg-[#ffb95f]/10 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.6px] text-[#ffcf7a]"><i data-lucide="shield-check" class="size-3"></i> Admin</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-md border border-white/10 bg-white/[0.04] px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.6px] text-white/45">Usuario</span>
                                        @endif
                                        @if ($isSelf)
                                            <span class="rounded-md border border-[#00e5ff]/25 bg-[#00e5ff]/10 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.6px] text-[#7ff3ff]">Tú</span>
                                        @endif
                                    </div>
                                    <p class="truncate text-[11px] text-white/40">{{ $user->email }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-white/30">
                                        @if ($user->phone)
                                            <span class="inline-flex items-center gap-1"><i data-lucide="phone" class="size-3"></i>{{ $user->phone }}</span>
                                        @endif
                                        <span class="inline-flex items-center gap-1"><i data-lucide="calendar-plus" class="size-3"></i>Se unió {{ $user->created_at?->locale('es')->diffForHumans() }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 sm:shrink-0">
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.03] px-2.5 py-1.5 text-[11px] text-white/50" title="Reseñas y favoritos">
                                    <i data-lucide="message-square" class="size-3.5"></i>{{ $user->place_reviews_count }}
                                    <span class="text-white/20">·</span>
                                    <i data-lucide="heart" class="size-3.5"></i>{{ $user->place_favorites_count }}
                                </span>

                                @unless ($isSelf)
                                    <button type="button" data-user-role="{{ $user->id }}" data-name="{{ $user->name }}" data-admin="{{ $user->is_admin ? '1' : '0' }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-[11px] font-semibold transition {{ $user->is_admin ? 'border-white/12 bg-white/[0.04] text-white/55 hover:bg-white/10 hover:text-white' : 'border-[#a78bfa]/30 bg-[#a78bfa]/10 text-[#c4b5fd] hover:bg-[#a78bfa]/20' }}">
                                        <i data-lucide="{{ $user->is_admin ? 'shield-minus' : 'shield-plus' }}" class="size-3.5"></i>
                                        {{ $user->is_admin ? 'Quitar admin' : 'Hacer admin' }}
                                    </button>
                                @endunless

                                <button type="button" data-delete-user="{{ $user->id }}" data-name="{{ $user->name }}" @disabled($isSelf) title="{{ $isSelf ? 'No puedes eliminar tu propia cuenta' : 'Eliminar cuenta' }}"
                                    class="inline-flex size-8 items-center justify-center rounded-lg border border-red-400/20 bg-red-500/[0.08] text-red-300/80 transition hover:border-red-400/45 hover:bg-red-500/15 hover:text-red-200 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:border-red-400/20 disabled:hover:bg-red-500/[0.08]">
                                    <i data-lucide="user-x" class="size-4"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center gap-2 py-12 text-center">
                            <span class="flex size-12 items-center justify-center rounded-2xl bg-white/[0.04] text-white/25"><i data-lucide="users" class="size-5"></i></span>
                            <p class="text-sm font-semibold text-white/60">No hay cuentas todavía</p>
                            <p class="text-xs text-white/35">Las cuentas creadas en el registro aparecerán aquí.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    {{-- Aviso --}}
    <div id="admin-toast" class="pointer-events-none fixed bottom-6 right-6 z-[120] hidden max-w-[360px] items-center gap-2.5 rounded-2xl border border-white/12 bg-[rgba(17,24,45,0.98)] px-4 py-3 text-sm font-semibold text-white shadow-[0_20px_50px_rgba(0,0,0,0.55)] backdrop-blur-xl transition-all duration-300">
        <span id="admin-toast-icon" class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#4ade80]/15 text-[#4ade80]"><i data-lucide="check" class="size-4"></i></span>
        <span id="admin-toast-text" class="min-w-0"></span>
    </div>

    {{-- Confirmación --}}
    <div id="admin-confirm" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm overflow-hidden rounded-[22px] border border-white/10 bg-[rgba(13,18,34,0.98)] p-5 shadow-[0_28px_70px_rgba(0,0,0,0.65)]">
            <div id="admin-confirm-badge" class="flex size-11 items-center justify-center rounded-2xl bg-[#ff4991]/12 text-[#ff4991]">
                <i data-lucide="alert-triangle" class="size-5"></i>
            </div>
            <p id="admin-confirm-title" class="mt-3 text-lg font-extrabold tracking-[-0.3px] text-white">¿Seguro?</p>
            <p id="admin-confirm-text" class="mt-1 text-sm leading-relaxed text-white/50"></p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" id="admin-confirm-cancel" class="rounded-xl border border-white/10 bg-white/[0.04] px-4 py-2.5 text-sm font-semibold text-white/70 transition hover:bg-white/[0.08] hover:text-white">Cancelar</button>
                <button type="button" id="admin-confirm-ok" class="rounded-xl bg-[#ff4991] px-4 py-2.5 text-sm font-bold text-white shadow-[0_10px_24px_rgba(255,73,145,0.28)] transition hover:brightness-105">Sí, continuar</button>
            </div>
        </div>
    </div>

    <script src="/vendor/lucide/lucide.min.js"></script>
    <script>
        (function () {
            'use strict';

            var URLS = {
                placeStore: @json(route('admin.places.store')),
                placeDelete: @json(route('admin.places.destroy', ['place' => '__ID__'])),
                placeBlock: @json(route('admin.places.block')),
                placeUnblock: @json(route('admin.places.unblock')),
                reviewDelete: @json(route('admin.reviews.destroy', ['review' => '__ID__'])),
                userRole: @json(route('admin.users.role', ['user' => '__ID__'])),
                userDelete: @json(route('admin.users.destroy', ['user' => '__ID__']))
            };

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var toast = document.getElementById('admin-toast');
            var toastText = document.getElementById('admin-toast-text');
            var toastIcon = document.getElementById('admin-toast-icon');
            var toastTimer = null;

            function withId(url, id) {
                return url.replace('__ID__', String(id));
            }

            function showToast(message, isError) {
                if (!toast || !message) { return; }
                toastText.textContent = message;
                toastIcon.className = 'flex size-7 shrink-0 items-center justify-center rounded-lg ' +
                    (isError ? 'bg-[#ff4991]/15 text-[#ff4991]' : 'bg-[#4ade80]/15 text-[#4ade80]');
                toastIcon.innerHTML = '<i data-lucide="' + (isError ? 'alert-circle' : 'check') + '" class="size-4"></i>';
                if (window.lucide) { lucide.createIcons({ nodes: [toastIcon] }); }
                toast.classList.remove('hidden');
                toast.classList.add('flex');
                requestAnimationFrame(function () {
                    toast.style.opacity = '1';
                    toast.style.transform = 'translateY(0)';
                });
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(10px)';
                    setTimeout(function () {
                        toast.classList.add('hidden');
                        toast.classList.remove('flex');
                    }, 300);
                }, 3600);
            }

            var pendingToast = sessionStorage.getItem('orbitaAdminToast');
            if (pendingToast) {
                sessionStorage.removeItem('orbitaAdminToast');
                showToast(pendingToast, false);
            }

            function reloadWithToast(message) {
                sessionStorage.setItem('orbitaAdminToast', message);
                window.location.reload();
            }

            async function send(url, method, body) {
                var response = await fetch(url, {
                    method: method,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: body ? JSON.stringify(body) : undefined
                });

                var data = {};
                try { data = await response.json(); } catch (error) { data = {}; }

                if (!response.ok) {
                    var firstError = data.errors ? Object.values(data.errors)[0] : null;
                    throw new Error(firstError && firstError[0] ? firstError[0] : (data.message || 'No se pudo completar la acción.'));
                }

                return data;
            }

            /* Pestañas */
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-admin-tab]'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('[data-admin-panel]'));
            var activeTabClasses = ['border-[#ffb95f]/45', 'bg-[linear-gradient(135deg,rgba(255,73,145,0.2),rgba(255,185,95,0.16))]', 'text-white', 'shadow-[0_8px_24px_rgba(255,73,145,0.14)]'];
            var idleTabClasses = ['border-white/10', 'bg-white/[0.03]', 'text-white/55', 'hover:bg-white/[0.06]', 'hover:text-white'];

            function activateTab(name, updateHash) {
                tabs.forEach(function (tab) {
                    var active = tab.getAttribute('data-admin-tab') === name;
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    activeTabClasses.forEach(function (cls) { tab.classList.toggle(cls, active); });
                    idleTabClasses.forEach(function (cls) { tab.classList.toggle(cls, !active); });
                });
                panels.forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.getAttribute('data-admin-panel') !== name);
                });
                if (updateHash) {
                    history.replaceState(null, '', name === 'lugares' ? window.location.pathname : '#' + name);
                }
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () { activateTab(tab.getAttribute('data-admin-tab'), true); });
            });
            document.querySelectorAll('[data-admin-tab-link]').forEach(function (link) {
                link.addEventListener('click', function () {
                    activateTab(link.getAttribute('data-admin-tab-link'), true);
                    document.getElementById('panel-' + link.getAttribute('data-admin-tab-link')).scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            var initialHash = window.location.hash.replace('#', '');
            if (initialHash && document.getElementById('panel-' + initialHash)) {
                activateTab(initialHash, false);
            }

            /* Confirmación */
            var confirmBox = document.getElementById('admin-confirm');
            var confirmTitle = document.getElementById('admin-confirm-title');
            var confirmText = document.getElementById('admin-confirm-text');
            var confirmOk = document.getElementById('admin-confirm-ok');
            var confirmCancel = document.getElementById('admin-confirm-cancel');
            var confirmResolve = null;

            function askConfirmation(title, text, okLabel) {
                if (!confirmBox) { return Promise.resolve(window.confirm(text)); }
                confirmTitle.textContent = title;
                confirmText.textContent = text;
                confirmOk.textContent = okLabel || 'Sí, continuar';
                confirmBox.classList.remove('hidden');
                confirmBox.classList.add('flex');
                return new Promise(function (resolve) {
                    confirmResolve = resolve;
                    confirmOk.focus();
                });
            }

            function closeConfirmation(result) {
                if (!confirmBox) { return; }
                confirmBox.classList.add('hidden');
                confirmBox.classList.remove('flex');
                if (confirmResolve) {
                    confirmResolve(result);
                    confirmResolve = null;
                }
            }

            if (confirmOk) { confirmOk.addEventListener('click', function () { closeConfirmation(true); }); }
            if (confirmCancel) { confirmCancel.addEventListener('click', function () { closeConfirmation(false); }); }
            if (confirmBox) {
                confirmBox.addEventListener('click', function (event) {
                    if (event.target === confirmBox) { closeConfirmation(false); }
                });
            }
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && confirmBox && !confirmBox.classList.contains('hidden')) { closeConfirmation(false); }
            });

            /* Acciones */
            document.addEventListener('click', async function (event) {
                var target = event.target.closest('[data-delete-place], [data-delete-review], [data-delete-user], [data-user-role], [data-block-base], [data-unblock-place]');
                if (!target) { return; }

                try {
                    if (target.hasAttribute('data-delete-place')) {
                        var placeName = target.getAttribute('data-name') || 'este lugar';
                        var placeOk = await askConfirmation('Eliminar lugar', '“' + placeName + '” se quitará del mapa de forma permanente.', 'Eliminar lugar');
                        if (!placeOk) { return; }
                        var placeData = await send(withId(URLS.placeDelete, target.getAttribute('data-delete-place')), 'DELETE');
                        reloadWithToast(placeData.message || 'Lugar eliminado.');
                        return;
                    }

                    if (target.hasAttribute('data-delete-review')) {
                        var reviewOk = await askConfirmation('Eliminar reseña', 'Se borrará la calificación y el comentario de ' + (target.getAttribute('data-name') || 'este usuario') + '.', 'Eliminar reseña');
                        if (!reviewOk) { return; }
                        var reviewData = await send(withId(URLS.reviewDelete, target.getAttribute('data-delete-review')), 'DELETE');
                        reloadWithToast(reviewData.message || 'Reseña eliminada.');
                        return;
                    }

                    if (target.hasAttribute('data-user-role')) {
                        var isAdmin = target.getAttribute('data-admin') === '1';
                        var roleOk = await askConfirmation(
                            isAdmin ? 'Quitar administrador' : 'Hacer administrador',
                            (target.getAttribute('data-name') || 'Este usuario') + (isAdmin ? ' dejará de tener acceso al panel.' : ' podrá entrar a este panel y gestionar el sitio.'),
                            isAdmin ? 'Quitar admin' : 'Hacer admin'
                        );
                        if (!roleOk) { return; }
                        var roleData = await send(withId(URLS.userRole, target.getAttribute('data-user-role')), 'PATCH');
                        reloadWithToast(roleData.message || 'Rol actualizado.');
                        return;
                    }

                    if (target.hasAttribute('data-delete-user')) {
                        if (target.disabled) { return; }
                        var userOk = await askConfirmation('Eliminar cuenta', 'Se eliminará la cuenta de ' + (target.getAttribute('data-name') || 'este usuario') + ' junto con sus reseñas y favoritos.', 'Eliminar cuenta');
                        if (!userOk) { return; }
                        var userData = await send(withId(URLS.userDelete, target.getAttribute('data-delete-user')), 'DELETE');
                        reloadWithToast(userData.message || 'Cuenta eliminada.');
                        return;
                    }

                    if (target.hasAttribute('data-block-base')) {
                        var hideOk = await askConfirmation('Ocultar lugar base', '“' + (target.getAttribute('data-name') || 'Este lugar') + '” dejará de verse en el mapa hasta que lo restaures.', 'Ocultar del mapa');
                        if (!hideOk) { return; }
                        var blockData = await send(URLS.placeBlock, 'POST', {
                            place_key: target.getAttribute('data-block-base'),
                            place_name: target.getAttribute('data-name') || ''
                        });
                        reloadWithToast(blockData.message || 'Lugar ocultado del mapa.');
                        return;
                    }

                    if (target.hasAttribute('data-unblock-place')) {
                        var unblockData = await send(URLS.placeUnblock, 'POST', { place_key: target.getAttribute('data-unblock-place') });
                        reloadWithToast(unblockData.message || 'Lugar restaurado.');
                    }
                } catch (error) {
                    showToast(error.message, true);
                }
            });

            /* Formulario de lugar */
            var placeForm = document.getElementById('admin-place-form');
            if (placeForm) {
                placeForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    var button = placeForm.querySelector('button[type="submit"]');
                    var payload = Object.fromEntries(new FormData(placeForm).entries());
                    payload.lat = parseFloat(payload.lat);
                    payload.lng = parseFloat(payload.lng);
                    if (payload.image_url === '') { delete payload.image_url; }

                    button.disabled = true;
                    try {
                        var data = await send(URLS.placeStore, 'POST', payload);
                        reloadWithToast(data.message || 'Lugar agregado.');
                    } catch (error) {
                        showToast(error.message, true);
                        button.disabled = false;
                    }
                });
            }

            /* Búsquedas */
            document.querySelectorAll('[data-admin-filter]').forEach(function (input) {
                input.addEventListener('input', function () {
                    var query = input.value.trim().toLowerCase();
                    var scope = document.getElementById(input.getAttribute('data-admin-filter'));
                    if (!scope) { return; }
                    scope.querySelectorAll('[data-search]').forEach(function (row) {
                        var matches = !query || row.getAttribute('data-search').indexOf(query) !== -1;
                        row.classList.toggle('hidden', !matches);
                    });
                });
            });

            if (window.lucide) { lucide.createIcons(); }
        })();
    </script>
</body>
</html>
