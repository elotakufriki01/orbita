<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Página no encontrada en Órbita.">
    <title>404 — Página no encontrada | Órbita</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-[#080e1b] text-white antialiased">
    <div class="relative flex min-h-dvh items-center justify-center px-4 py-10 sm:px-6">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute left-1/2 top-1/2 h-[520px] w-[520px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#ff4991]/10 blur-[120px]"></div>
            <div class="absolute left-[10%] top-[15%] h-2 w-2 rounded-full bg-[#ffb95f]/80"></div>
            <div class="absolute left-[18%] top-[65%] h-1.5 w-1.5 rounded-full bg-white/50"></div>
            <div class="absolute right-[14%] top-[22%] h-1.5 w-1.5 rounded-full bg-[#ff4991]/70"></div>
            <div class="absolute right-[22%] top-[72%] h-2 w-2 rounded-full bg-[#00dbe9]/60"></div>
            <div class="absolute left-[45%] top-[14%] h-1 w-1 rounded-full bg-white/40"></div>
            <div class="absolute right-[40%] bottom-[16%] h-1 w-1 rounded-full bg-white/35"></div>
        </div>

        <main class="relative w-full max-w-5xl">
            <a href="{{ route('landing') }}" class="mx-auto mb-8 flex w-fit items-center gap-3">
                <img src="/assets/figma/landing-astronauta.svg" alt="" class="h-11 w-11 object-contain">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="h-8 w-auto object-contain sm:h-9">
            </a>

            <div class="grid items-center gap-8 rounded-[32px] border border-white/10 bg-[rgba(11,17,32,0.82)] p-6 shadow-[0_24px_70px_-20px_rgba(0,0,0,0.65)] backdrop-blur-2xl sm:p-10 lg:grid-cols-[1.1fr_0.9fr] lg:p-12">
                <div class="text-center lg:text-left">
                    <p class="inline-flex items-center rounded-full border border-[#ff4991]/25 bg-[#ff4991]/10 px-4 py-1.5 text-xs font-semibold tracking-[0.2em] text-[#ff8fbc] uppercase">Error 404</p>
                    <h1 class="mt-5 font-['Outfit',sans-serif] text-[72px] leading-none font-bold tracking-[-3px] text-white sm:text-[96px]">
                        4<span class="bg-[linear-gradient(135deg,#ff4991,#ffb95f)] bg-clip-text text-transparent">0</span>4
                    </h1>
                    <p class="mt-4 font-['Outfit',sans-serif] text-2xl font-semibold text-[#eef2ff] sm:text-3xl">Te saliste de la órbita</p>
                    <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-[#aab4cf] sm:text-base lg:mx-0">
                        La página que buscas no existe o se fue por otro parche. Pero tranqui, todavía puedes volver al mapa y encontrar planes bacanos en Cali.
                    </p>

                    <div class="mt-8 flex flex-col items-center gap-3 sm:flex-row lg:justify-start">
                        <a href="{{ route('mapa') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-[rgba(244,114,182,0.3)] bg-[#f4256d] px-6 py-3 text-sm font-semibold text-white shadow-[0_10px_25px_-5px_rgba(244,37,109,0.45)] transition hover:brightness-110 sm:w-auto">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3V6z"/><path d="M9 3v15"/><path d="M15 6v15"/></svg>
                            Volver al mapa
                        </a>
                        <a href="{{ route('landing') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/12 bg-white/5 px-6 py-3 text-sm font-semibold text-[#e5e7ef] transition hover:bg-white/10 sm:w-auto">
                            Ir al inicio
                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="relative mx-auto flex w-full max-w-[420px] items-center justify-center">
                    <div class="absolute inset-0 rounded-full bg-[radial-gradient(circle_at_center,rgba(255,73,145,0.22),rgba(255,185,95,0.08)_38%,transparent_72%)] blur-2xl"></div>
                    <div class="relative">
                        <img src="/assets/figma/imgEllipse1.svg" alt="" class="pointer-events-none absolute left-1/2 top-1/2 w-[150%] max-w-none -translate-x-1/2 -translate-y-1/2 opacity-80 select-none">
                        <img src="/assets/figma/landing-astronauta.svg" alt="Astronauta de Órbita flotando en el espacio" class="relative mx-auto w-[220px] drop-shadow-[0_20px_45px_rgba(0,0,0,0.45)] sm:w-[280px] lg:w-[320px] [animation:floatAstronaut_5s_ease-in-out_infinite]">
                        <div class="absolute -left-2 top-8 rounded-2xl border border-[#ffb95f]/25 bg-[#121a2d]/90 px-4 py-2 text-xs text-[#ffd89a] shadow-lg backdrop-blur sm:-left-6">
                            <span class="block font-semibold text-[#ffb95f]">Orbitito dice:</span>
                            “Por aquí no era, parce.”
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        @keyframes floatAstronaut {
            0%, 100% { transform: translateY(0px) rotate(-2deg); }
            50% { transform: translateY(-14px) rotate(2deg); }
        }
    </style>
</body>
</html>
