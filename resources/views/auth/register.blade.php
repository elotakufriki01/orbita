<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crea tu cuenta en Órbita y descubre los mejores parches de Cali.">
    <title>Crear Cuenta — Órbita</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#080e1b] text-white antialiased">
    <div class="flex min-h-dvh">
        <div class="relative hidden w-1/2 items-center justify-center overflow-hidden bg-[#080e1b] lg:flex">
            <div class="pointer-events-none absolute left-1/2 top-1/2 h-[447px] w-[447px] -translate-x-1/2 -translate-y-1/2">
                <img src="/assets/figma/login/ellipse-glow.svg" alt="" class="h-full w-full">
            </div>
            <div class="relative z-10">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="h-[61px] w-[306px] object-contain">
            </div>
        </div>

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
                    <div class="mb-6 text-center sm:mb-7">
                        <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-2xl border border-[#ec4899]/30 bg-[linear-gradient(45deg,rgba(236,72,153,0.2),rgba(168,85,247,0.2))]">
                            <svg viewBox="0 0 24 24" class="size-6 text-[#f472b6]" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6"/><path d="M23 11h-6"/></svg>
                        </div>
                        <h1 class="font-['Outfit',sans-serif] text-[28px] font-normal tracking-[-0.75px] text-white sm:text-[30px]">Crear Cuenta</h1>
                        <p class="mt-1 text-sm text-[#94a3b8]">Ingresa tus datos personales para registrarte</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Nombre <span class="text-[#ec4899]">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="given-name"
                                    placeholder="Ingresa tu nombre"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                            </div>
                            <div>
                                <label for="last_name" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Apellidos <span class="text-[#ec4899]">*</span></label>
                                <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required autocomplete="family-name"
                                    placeholder="Ingresa tus apellidos"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Correo electrónico <span class="text-[#ec4899]">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="ejemplo@correo.com"
                                class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Número de celular <span class="text-[#ec4899]">*</span></label>
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-[120px_1fr]">
                                <div class="flex min-h-12 items-center rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 text-sm text-[#f1f5f9]">🇨🇴 +57</div>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel"
                                    placeholder="300 000 0000"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Contraseña <span class="text-[#ec4899]">*</span></label>
                                <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="••••••••"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                            </div>
                            <div>
                                <label for="password_confirmation" class="mb-1.5 block pl-1 text-xs text-[#cbd5e1]">Repetir contraseña <span class="text-[#ec4899]">*</span></label>
                                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="••••••••"
                                    class="w-full min-w-0 rounded-2xl border border-[rgba(51,65,85,0.8)] bg-[#131b2e] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#64748b] focus:border-[#ec4899]/60 focus:ring-2 focus:ring-[#ec4899]/20">
                            </div>
                        </div>

                        <label class="flex items-start gap-3 pt-1 text-xs leading-5 text-[#94a3b8]">
                            <input type="checkbox" name="terms" value="1" required class="mt-0.5 shrink-0 rounded border-slate-600 bg-[#131b2e] text-[#f4256d] focus:ring-[#ec4899]/30" {{ old('terms') ? 'checked' : '' }}>
                            <span>Acepto los <a href="#" class="text-[#f472b6] underline decoration-1 underline-offset-2">Términos y Condiciones</a> y la Política de Privacidad</span>
                        </label>

                        <button type="submit" class="mt-2 flex w-full items-center justify-center gap-2 rounded-2xl border border-[rgba(244,114,182,0.3)] bg-[#f4256d] px-6 py-3 text-base font-medium text-white shadow-[0_10px_25px_-5px_rgba(244,37,109,0.4)] transition hover:brightness-110 active:scale-[0.99]">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6"/><path d="M23 11h-6"/></svg>
                            Crear Cuenta
                        </button>
                    </form>

                    <div class="mt-6 border-t border-[rgba(30,41,59,0.8)] pt-4 text-center text-xs text-[#94a3b8]">
                        ¿Ya tienes una cuenta?
                        <a href="{{ route('login') }}" class="font-medium text-[#f472b6] hover:text-[#fb7185]">Inicia sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
