<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inicia sesión en Órbita y descubre los mejores parches de Cali.">
    <title>Iniciar Sesión — Órbita</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#080e1b] text-white antialiased">
    <div class="flex min-h-dvh">
        {{-- Panel izquierdo: marca --}}
        <div class="relative hidden w-1/2 items-center justify-center overflow-hidden bg-[#080e1b] lg:flex">
            <div class="pointer-events-none absolute left-1/2 top-1/2 h-[447px] w-[447px] -translate-x-1/2 -translate-y-1/2">
                <img src="/assets/figma/login/ellipse-glow.svg" alt="" class="h-full w-full">
            </div>
            <div class="relative z-10">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="h-[61px] w-[306px] object-contain">
            </div>
        </div>

        {{-- Panel derecho: formulario --}}
        <div class="relative flex w-full items-center justify-center overflow-x-hidden px-4 py-6 sm:px-6 sm:py-10 lg:w-1/2 lg:overflow-visible lg:py-12">
            <div class="relative w-full max-w-[512px]">
                <div class="mb-5 flex items-center justify-between gap-3 lg:mb-0">
                    <a href="{{ route('landing') }}" class="inline-flex items-center lg:hidden" aria-label="Ir al inicio">
                        <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="h-8 w-auto object-contain">
                    </a>
                    <a href="{{ route('mapa') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-[#cbd5e1] transition hover:bg-white/10 hover:text-white sm:px-4 lg:absolute lg:-top-14 lg:right-0">
                        <svg viewBox="0 0 24 24" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                        <span>Volver al mapa</span>
                    </a>
                </div>

                <div class="pointer-events-none absolute -top-24 -right-24 hidden size-[220px] rounded-full bg-[#ec4899]/15 blur-[80px] sm:block"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-24 hidden size-[220px] rounded-full bg-[#a855f7]/15 blur-[80px] sm:block"></div>

                <div class="relative overflow-hidden rounded-[28px] border border-white/10 bg-[rgba(11,17,32,0.95)] p-5 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.5)] backdrop-blur-2xl sm:rounded-[40px] sm:p-10">
                    <div class="mb-7 text-center sm:mb-8">
                        <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-2xl border border-[#ec4899]/30 bg-[linear-gradient(45deg,rgba(236,72,153,0.2),rgba(168,85,247,0.2))]">
                            <svg viewBox="0 0 24 24" class="size-6 text-[#f472b6]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                        </div>
                        <h1 class="font-['Outfit',sans-serif] text-[28px] font-normal tracking-[-0.75px] text-white sm:text-[30px]">Iniciar Sesión</h1>
                        <p class="mt-1 text-sm text-[#94a3b8]">Ingresa tus datos para iniciar tu viaje</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Correo electrónico <span class="text-[#ec4899]">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#64748b]">
                                    <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v16H4z" opacity="0"/><path d="M4 6h16v12H4z"/><path d="M22 6l-10 7L2 6"/></svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                    placeholder="ejemplo@correo.com"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] py-3 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Contraseña <span class="text-[#ec4899]">*</span></label>
                            <div class="relative">
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] py-3 pl-4 pr-12 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                                <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1 text-[#64748b] transition hover:text-[#cbd5e1]" aria-label="Mostrar contraseña">
                                    <svg id="eye-icon" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-1 text-xs">
                            <label class="flex items-center gap-2 text-[#94a3b8]">
                                <input type="checkbox" name="remember" class="rounded border-slate-600 bg-[#131b2e] text-[#f4256d] focus:ring-[#ec4899]/30" {{ old('remember') ? 'checked' : '' }}>
                                <span>Recordarme</span>
                            </label>
                        </div>

                        <button type="submit" class="mt-2 flex w-full items-center justify-center gap-2 rounded-2xl border border-[rgba(244,114,182,0.3)] bg-[#f4256d] px-6 py-3 text-base font-medium text-white shadow-[0_10px_25px_-5px_rgba(244,37,109,0.4)] transition hover:brightness-110 active:scale-[0.99]">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                            Iniciar Sesión
                        </button>
                    </form>

                    <div class="mt-6 border-t border-[rgba(30,41,59,0.8)] pt-4 text-center text-xs text-[#94a3b8]">
                        ¿No tienes cuenta?
                        <a href="{{ route('register') }}" class="font-medium text-[#f472b6] hover:text-[#fb7185]">Crear Cuenta</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-password').addEventListener('click', function () {
            var input = document.getElementById('password');
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    </script>
</body>
</html>
