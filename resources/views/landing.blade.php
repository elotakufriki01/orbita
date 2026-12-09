<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Órbita — tu guía inteligente para armar el parche perfecto.">
    <title>Órbita — Tu guía inteligente</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="landing-mobile-top" aria-label="Navegación principal">
        <div class="landing-mobile-header">
            <a href="{{ route('landing') }}" class="landing-mobile-brand" aria-label="Inicio">
                <img src="/assets/figma/landing-astronauta.svg" alt="" class="landing-mobile-brand-mascot">
                <img src="/assets/figma/imgProyectoNuevo31.png" alt="Órbita" class="landing-mobile-brand-logo">
            </a>
            <a href="{{ route('mapa') }}" class="landing-mobile-cta">
                <img src="/assets/figma/imgIcon11.svg" alt="" aria-hidden="true">
                <span>Ver Mapa</span>
            </a>
        </div>
        <nav class="landing-mobile-nav" aria-label="Secciones">
            <span class="landing-mobile-nav-link" data-scroll="que-ofrecemos" role="button" tabindex="0">¿Qué ofrecemos?</span>
            <span class="landing-mobile-nav-link" data-scroll="quienes-somos" role="button" tabindex="0">¿Quiénes somos?</span>
            <span class="landing-mobile-nav-link" data-scroll="descargas" role="button" tabindex="0">Descargas</span>
        </nav>
    </header>
    <div class="figma-viewport">
        <div class="figma-scale">
    <div class="bg-[#080e1b] relative size-full figma-canvas" data-node-id="84:446" data-name="Landing Page">
      <div class="absolute bg-[#080e1b] h-[1323px] left-0 right-0 top-[1827px]" data-node-id="84:447" data-name="Main - MAIN">
        <div class="absolute bg-[#080e1b] h-[254px] left-0 right-0 top-[545px]" data-node-id="84:521" data-name="Section - SECTION 4: LA EXPERIENCIA PARCHEAPP (Paso a Paso Interactivo)"></div>
        <div class="absolute flex h-[2px] items-center justify-center left-[17px] top-[489px] w-[1405px]" data-node-id="132:55">
          <div class="flex-none rotate-[-0.08deg]">
            <div class="h-0 relative w-[1405.001px]">
              <div class="absolute inset-[-1px_0_0_0]">
                <img alt="" class="block max-w-none size-full" src="/assets/figma/imgLine1.svg" />
              </div>
            </div>
          </div>
        </div>
        <div class="absolute bg-[#161b29] h-[508px] left-[68px] overflow-clip rounded-[20px] top-[545px] w-[1304px]" id="descargas" data-node-id="132:56">
          <div class="absolute left-[158px] rounded-[20px] size-[332px] top-[87px]" data-node-id="132:66" data-name="image 6">
            <img alt="" class="absolute inset-0 max-w-none object-cover pointer-events-none rounded-[20px] size-full" src="/assets/figma/imgImage6.png" />
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[29px] justify-center leading-[0] left-[173px] text-[24px] text-white top-[460.5px] tracking-[0.55px] uppercase w-[303px]" data-node-id="132:69">
            <p class="leading-[14px]">escanea para android</p>
          </div>
          <div class="-translate-x-1/2 -translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[226px] justify-center leading-[0] left-[calc(50%+324.5px)] text-[24px] text-center text-white top-[271px] tracking-[0.55px] uppercase w-[431px] whitespace-pre-wrap" data-node-id="134:70" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[14px] mb-0">¡Escanea este código</p>
            <p class="leading-[14px] mb-0">​</p>
            <p class="leading-[14px] mb-0"> QR con la cámara de</p>
            <p class="leading-[14px] mb-0">​</p>
            <p class="leading-[14px] mb-0"> tu celular y </p>
            <p class="leading-[14px] mb-0">​</p>
            <p class="leading-[14px] mb-0">descarga</p>
            <p class="leading-[14px] mb-0">​</p>
            <p class="leading-[14px] mb-0"> nuestra app al</p>
            <p class="leading-[14px] mb-0">​</p>
            <p class="leading-[14px] mb-0"> instante en Android</p>
            <p class="leading-[14px] mb-0">​</p>
            <p class="leading-[14px]"> (Google Play)</p>
          </div>
          <div class="absolute bg-[#080e1b] border border-[rgba(255,185,95,0.2)] border-solid h-[40px] left-[524px] right-[524px] rounded-[9999px] top-[27px]" data-node-id="132:59" data-name="Background+Border">
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[30px] justify-center leading-[0] left-[57px] text-[#ffb95f] text-[24px] top-[19px] tracking-[0.55px] uppercase w-[156px]" data-node-id="132:61">
              <p class="leading-[14px]">Descargas</p>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute bg-[#080e1b] border-[rgba(36,42,56,0.4)] border-solid border-t h-[310px] left-0 right-0 top-[3018px]" data-node-id="84:563" data-name="Footer - FOOTER">
        <div class="[word-break:break-word] absolute border-[rgba(36,42,56,0.4)] border-solid border-t font-['DM_Sans:Medium'] font-medium h-[19px] leading-[0] left-[32px] right-[32px] text-[12px] top-[263px] tracking-[0.36px]" data-node-id="84:630" data-name="Bottom Bar">
          <div class="-translate-y-1/2 absolute flex flex-col h-[16px] justify-center left-0 text-[#e3bdc5] top-[calc(50%+12px)] w-[308.07px]" data-node-id="84:631" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[16px]">© 2026 ÓRBITA. Todos los derechos reservados.</p>
          </div>
          <div class="-translate-y-1/2 absolute flex flex-col h-[16px] justify-center right-0 text-[rgba(227,189,197,0.8)] text-right top-[calc(50%+12px)] w-[269.935px] whitespace-nowrap" data-node-id="84:632" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[16px]">Santiago de Cali • Capital Mundial de la Salsa</p>
          </div>
        </div>
        <div class="absolute bg-[rgba(255,255,255,0)] h-[260px] left-[68px] overflow-clip top-[-1px] w-[1305px]" data-node-id="139:193">
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] left-[13px] not-italic text-[#8b949e] text-[14.4px] top-[138px] w-[320px]" data-node-id="136:145">
            <p class="leading-[23px]">Tu guía inteligente para armar el parche perfecto en Santiago de Cali. Conectamos la cultura local, la rumba y la gastronomía en tiempo real con Orbitito.</p>
          </div>
          <div class="absolute h-[25px] left-[13px] top-[29px] w-[127px]" data-node-id="139:190" data-name="Proyecto nuevo (3) 1">
            <img alt="" class="absolute inset-0 max-w-none object-cover pointer-events-none size-full" src="/assets/figma/imgProyectoNuevo31.png" />
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Inter:Extra_Bold'] font-extrabold justify-center leading-[0] left-[164px] not-italic text-[#ff2a85] text-[17.6px] top-[41.5px] tracking-[2.048px] whitespace-nowrap" data-node-id="136:143">
            <p class="leading-[normal]">✦</p>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Inter:Bold'] font-bold justify-center leading-[0] left-[469px] not-italic text-[15.2px] text-white top-[43px] tracking-[0.304px] w-[64px]" data-node-id="136:155">
            <p class="leading-[normal]">Explora</p>
          </div>
          <div class="absolute content-stretch flex flex-col gap-[12px] items-start left-[469px] right-[601px] top-[67px]" data-node-id="136:156" data-name="List">
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full nav-link" data-scroll="quienes-somos" role="button" tabindex="0" data-node-id="136:157" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:158">
                <p class="leading-[normal]">¿Quiénes somos?</p>
              </div>
            </div>
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full nav-link" data-scroll="que-ofrecemos" role="button" tabindex="0" data-node-id="136:159" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:160">
                <p class="leading-[normal]">¿Qué ofrecemos?</p>
              </div>
            </div>
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full nav-link" data-scroll="descargas" role="button" tabindex="0" data-node-id="136:161" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:162">
                <p class="leading-[normal]">Descargas (iOS & Android)</p>
              </div>
            </div>
            <a href="{{ route('mapa') }}" class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full nav-link" data-node-id="136:163" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-medium justify-center leading-[0] not-italic relative shrink-0 text-[#00e5ff] text-[14.1px] w-full" data-node-id="136:164">
                <p class="leading-[normal]">📍 Ver Mapa en Vivo</p>
              </div>
            </a>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Inter:Bold'] font-bold justify-center leading-[0] left-[795px] not-italic text-[15.2px] text-white top-[46px] tracking-[0.304px] w-[128px]" data-node-id="136:167">
            <p class="leading-[normal]">Parches en Cali</p>
          </div>
          <div class="absolute content-stretch flex flex-col gap-[12px] items-start left-[795px] right-[306px] top-[67px]" data-node-id="136:168" data-name="List">
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full" data-node-id="136:169" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:170">
                <p class="leading-[normal]">Salsa & Cultura Local</p>
              </div>
            </div>
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full" data-node-id="136:171" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:172">
                <p class="leading-[normal]">Rooftops & Bares</p>
              </div>
            </div>
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full" data-node-id="136:173" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:174">
                <p class="leading-[normal]">Gastronomía de Autor</p>
              </div>
            </div>
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full" data-node-id="136:175" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:176">
                <p class="leading-[normal]">Eventos & Conciertos</p>
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Inter:Bold'] font-bold justify-center leading-[0] left-[1129px] not-italic text-[15.2px] text-white top-[45px] tracking-[0.304px] w-[132px]" data-node-id="136:179">
            <p class="leading-[normal]">Legal y Soporte</p>
          </div>
          <div class="absolute content-stretch flex flex-col gap-[12px] items-start left-[1129px] top-[67px] w-[234.783px]" data-node-id="136:180" data-name="List">
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full" data-node-id="136:181" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:182">
                <p class="leading-[normal]">Términos y Condiciones</p>
              </div>
            </div>
            <div class="content-stretch flex flex-col items-start pb-[2px] pt-[3px] relative shrink-0 w-full" data-node-id="136:183" data-name="Item">
              <div class="[word-break:break-word] flex flex-col font-['Inter:Regular'] font-normal justify-center leading-[0] not-italic relative shrink-0 text-[#8b949e] text-[14.1px] w-full" data-node-id="136:184">
                <p class="leading-[normal]">Política de Privacidad</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute border-[rgba(36,42,56,0.3)] border-solid border-t h-[544.75px] left-0 right-0 top-[1695px]" id="quienes-somos" data-node-id="84:487" data-name="Section - SECTION 3: QUIÉNES SOMOS & COMUNIDAD">
        <div class="absolute h-[463.75px] left-[622px] overflow-clip right-[32px] top-[40px]" data-node-id="84:488" data-name="Text Content & Mission Pillars">
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[45px] justify-center leading-[0] left-0 right-0 text-[#dde2f5] text-[36px] top-[53.5px] tracking-[-0.9px]" data-node-id="84:489">
            <p class="leading-[44px]">Quiénes Somos</p>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[82.5px] justify-center leading-[0] left-0 right-0 text-[#e3bdc5] text-[18px] top-[127.25px]" data-node-id="84:490" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[29.25px] mb-0">La idea de Órbita nace de la visión de conectar a la comunidad con los mejores espacios</p>
            <p class="leading-[29.25px] mb-0">gastronómicos, musicales y culturales de Santiago de Cali, revalorizando el talento local y</p>
            <p class="leading-[29.25px]">promoviendo una experiencia nocturna segura y transparente.</p>
          </div>
          <div class="absolute h-[268px] left-0 right-0 top-[195.8px]" data-node-id="84:491" data-name="4 Pillars Grid (identificando comunidad viva)">
            <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.4)] border-solid drop-shadow-[0px_1px_1px_rgba(0,0,0,0.05)] h-[123px] left-[0.42px] right-[400.6px] rounded-[12px] top-[4.84px]" data-node-id="84:492" data-name="Pillar 1">
              <div class="absolute flex h-[24px] items-center justify-center left-[16px] right-[347px] top-[17px]" data-node-id="84:493" style="container-type: size">
                <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                  <div class="relative size-full" data-name="Icon">
                    <div class="absolute inset-[15.28%_4.17%]" data-node-id="84:494" data-name="Vector">
                      <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector.svg" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[26px] justify-center leading-[0] left-[40px] right-[194.4px] text-[#ffb1c6] text-[18px] top-[29px] whitespace-nowrap" data-node-id="84:495">
                <p class="leading-[26px]">Cultura Local Viva</p>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[58px] justify-center leading-[0] left-[16px] right-[16px] text-[#e3bdc5] text-[14px] top-[76px] tracking-[0.14px]" data-node-id="84:496" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[20px] mb-0">Impulsamos a melómanos, escuelas de baile,</p>
                <p class="leading-[20px] mb-0">restaurantes tradicionales y emprendedores caleños</p>
                <p class="leading-[20px]">que hacen latir la ciudad.</p>
              </div>
            </div>
            <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.4)] border-solid drop-shadow-[0px_1px_1px_rgba(0,0,0,0.05)] h-[124px] left-[401px] right-0 rounded-[12px] top-[4px]" data-node-id="84:497" data-name="Pillar 2">
              <div class="absolute flex h-[24px] items-center justify-center left-[16px] right-[347px] top-[17px]" data-node-id="84:498" style="container-type: size">
                <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                  <div class="relative size-full" data-name="Icon">
                    <div class="absolute inset-[15.28%_16.67%]" data-node-id="84:499" data-name="Vector">
                      <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector1.svg" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[26px] justify-center leading-[0] left-[40px] right-[178.9px] text-[#00dbe9] text-[18px] top-[29px] whitespace-nowrap" data-node-id="84:500">
                <p class="leading-[26px]">Seguridad Nocturna</p>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[58px] justify-center leading-[0] left-[16px] right-[16px] text-[#e3bdc5] text-[14px] top-[76px] tracking-[0.14px]" data-node-id="84:501" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[20px] mb-0">Rutas recomendadas, validación de zonas</p>
                <p class="leading-[20px] mb-0">transitadas y convenios con transporte seguro para</p>
                <p class="leading-[20px]">que tu parche vuelva tranquilo.</p>
              </div>
            </div>
            <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.4)] border-solid drop-shadow-[0px_1px_1px_rgba(0,0,0,0.05)] h-[124px] left-0 right-[401px] rounded-[12px] top-[144px]" data-node-id="84:502" data-name="Pillar 3">
              <div class="absolute flex h-[24px] items-center justify-center left-[16px] right-[347px] top-[17px]" data-node-id="84:503" style="container-type: size">
                <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                  <div class="relative size-full" data-name="Icon">
                    <div class="absolute inset-[29.17%_0]" data-node-id="84:504" data-name="Vector">
                      <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector2.svg" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[26px] justify-center leading-[0] left-[40px] right-[197.1px] text-[#ffb95f] text-[18px] top-[29px] whitespace-nowrap" data-node-id="84:505">
                <p class="leading-[26px]">Comunidad Unida</p>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[58px] justify-center leading-[0] left-[16px] right-[16px] text-[#e3bdc5] text-[14px] top-[75.84px] tracking-[0.14px]" data-node-id="84:506" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[20px] mb-0">Fomentamos la camaradería caleña. Parches</p>
                <p class="leading-[20px] mb-0">compartidos, reseñas honestas y la mejor</p>
                <p class="leading-[20px]">hospitalidad del Valle del Cauca.</p>
              </div>
            </div>
            <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.4)] border-solid drop-shadow-[0px_1px_1px_rgba(0,0,0,0.05)] h-[124px] left-[401px] right-0 rounded-[12px] top-[144px]" data-node-id="84:507" data-name="Pillar 4">
              <div class="absolute flex h-[24px] items-center justify-center left-[16px] right-[347px] top-[17px]" data-node-id="84:508" style="container-type: size">
                <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                  <div class="relative size-full" data-name="Icon">
                    <div class="absolute inset-[22.22%_8.33%]" data-node-id="84:509" data-name="Vector">
                      <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector3.svg" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[26px] justify-center leading-[0] left-[40px] right-[174.7px] text-[#ff4991] text-[18px] top-[29px]" data-node-id="84:510">
                <p class="leading-[26px]">Tecnología Accesible</p>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[59px] justify-center leading-[0] left-[16px] right-[16px] text-[#e3bdc5] text-[14px] top-[76.34px] tracking-[0.14px]" data-node-id="84:511" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[20px] mb-0">Una plataforma ágil, liviana y diseñada tanto para el</p>
                <p class="leading-[20px]">usuario ocasional como para el explorador urbano.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="absolute bg-[#efdfdf] border border-black border-solid h-[475px] left-[31px] rounded-[20px] top-[50px] w-[564px]" data-node-id="127:15"></div>
        <div class="absolute h-[426px] left-[66px] top-[75px] w-[494px]" data-node-id="214:365" data-name="Proyecto nuevo (11) 1">
          <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <img alt="" class="absolute h-[98.84%] left-0 max-w-none top-[-0.01%] w-[99.39%]" src="/assets/figma/imgProyectoNuevo111.png" />
          </div>
        </div>
        <div class="absolute left-[234px] size-[153px] top-[211px]" data-node-id="130:47" data-name="image 2">
          <img alt="" class="absolute inset-0 max-w-none object-cover pointer-events-none size-full" src="/assets/figma/imgImage2.png" />
        </div>
        <div class="absolute bg-[rgba(238,152,0,0.9)] h-[52px] overflow-clip right-[790.92px] rounded-[16px] top-[19px] w-[178.08px]" data-node-id="84:516" data-name="Floating Badge">
          <div class="absolute bg-[rgba(255,255,255,0)] inset-0 rounded-[16px] shadow-[0px_10px_15px_-3px_rgba(0,0,0,0.1),0px_4px_6px_-4px_rgba(0,0,0,0.1)]" data-node-id="84:517" data-name="Floating Badge:shadow"></div>
          <div class="-translate-y-1/2 absolute flex h-[24px] items-center justify-center left-[16px] top-1/2 w-[20px]" data-node-id="84:518">
            <div class="-scale-y-100 flex-none">
              <div class="h-[24px] relative w-[20px]" data-name="Icon">
                <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon.svg" />
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Bold'] font-bold h-[14px] justify-center leading-[0] left-[40px] text-[#472a00] text-[11px] top-1/2 tracking-[0.55px] w-[122.469px] whitespace-nowrap" data-node-id="84:520" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[14px]">Orgullo 100% Caleño</p>
          </div>
        </div>
      </div>
      <div class="absolute h-[254px] left-[35px] right-[29px] top-[1345px]" data-node-id="84:527" data-name="3 Steps Interactive Flow">
        <div class="absolute bg-[#161b29] h-[254px] left-0 right-[933.34px] rounded-[16px] top-0" data-node-id="84:528" data-name="Step 1">
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[44px] justify-center leading-[0] left-[24px] right-[381.61px] text-[36px] text-[rgba(255,73,145,0.4)] top-[46px] tracking-[-0.54px]" data-node-id="84:529">
            <p class="leading-[44px]">01</p>
          </div>
          <div class="absolute bg-[rgba(255,73,145,0.2)] h-[40px] left-[378.66px] right-[24px] rounded-[9999px] top-[26px]" data-node-id="84:530" data-name="Overlay">
            <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[24px] items-center justify-center left-1/2 top-1/2 w-[20px]" data-node-id="84:531">
              <div class="-scale-y-100 flex-none">
                <div class="h-[24px] relative w-[20px]" data-name="Icon">
                  <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon1.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[28px] justify-center leading-[0] left-[24px] right-[297.14px] text-[#dde2f5] text-[20px] top-[98px] whitespace-nowrap" data-node-id="84:533">
            <p class="leading-[28px]">Elige tu Vibra</p>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[69px] justify-center leading-[0] left-[24px] right-[24px] text-[#e3bdc5] text-[16px] top-[151.5px]" data-node-id="84:534" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[24px] mb-0">Filtra por Salsa Brava, Cócteles Panorámicos, Comida</p>
            <p class="leading-[24px] mb-0">de Autor o Música en Vivo según el ánimo de tu</p>
            <p class="leading-[24px]">grupo.</p>
          </div>
          <div class="absolute h-[22px] left-[24px] right-[24px] top-[208px]" data-node-id="84:535" data-name="Interactive Selector Sample">
            <div class="absolute bg-[#242a38] bottom-0 left-0 rounded-[9999px] top-0 w-[137.67px]" data-node-id="84:536" data-name="Background">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[8px] text-[#ffb1c6] text-[11px] top-[11px] tracking-[0.55px] w-[122.059px] whitespace-nowrap" data-node-id="84:537" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">#SalsaEnSanAntonio</p>
              </div>
            </div>
            <div class="absolute bg-[#242a38] bottom-0 left-[141.67px] rounded-[9999px] top-0 w-[97.94px]" data-node-id="84:538" data-name="Background">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[8px] text-[#00dbe9] text-[11px] top-[11px] tracking-[0.55px] w-[82.266px] whitespace-nowrap" data-node-id="84:539" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">#RooftopChill</p>
              </div>
            </div>
          </div>
        </div>
        <div class="absolute bg-[#161b29] h-[254px] left-[466.66px] right-[466.67px] rounded-[16px] top-0" data-node-id="84:540" data-name="Step 2">
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[44px] justify-center leading-[0] left-[24px] right-[374.87px] text-[36px] text-[rgba(255,185,95,0.4)] top-[46px] tracking-[-0.54px]" data-node-id="84:541">
            <p class="leading-[44px]">02</p>
          </div>
          <div class="absolute bg-[rgba(238,152,0,0.2)] h-[40px] left-[378.67px] right-[24px] rounded-[9999px] top-[26px]" data-node-id="84:542" data-name="Overlay">
            <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[24px] items-center justify-center left-1/2 top-1/2 w-[20px]" data-node-id="84:543">
              <div class="-scale-y-100 flex-none">
                <div class="h-[24px] relative w-[20px]" data-name="Icon">
                  <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon2.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[28px] justify-center leading-[0] left-[24px] right-[157.79px] text-[#dde2f5] text-[20px] top-[98px] whitespace-nowrap" data-node-id="84:545">
            <p class="leading-[28px]">Invita a tu Parche con un Link</p>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[69px] justify-center leading-[0] left-[24px] right-[24px] text-[#e3bdc5] text-[16px] top-[151.5px]" data-node-id="84:546" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[24px] mb-0">Genera un enlace grupal donde todos votan el lugar</p>
            <p class="leading-[24px] mb-0">preferido, confirman asistencia y dividen reservas</p>
            <p class="leading-[24px]">automáticamente.</p>
          </div>
          <div class="absolute bg-[#1a1f2d] h-[26px] left-[24px] right-[24px] rounded-[8px] top-[204px]" data-node-id="84:547" data-name="Interactive Link Mockup">
            <div class="-translate-y-1/2 absolute h-[14px] left-[4px] overflow-clip top-1/2 w-[195.53px]" data-node-id="84:548" data-name="Container">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-0 text-[#e3bdc5] text-[11px] top-[7px] tracking-[0.55px] w-[195.882px]" data-node-id="84:549" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">orbita.co/p/granada-viernes</p>
              </div>
            </div>
            <div class="-translate-y-1/2 absolute flex h-[22px] items-center justify-center left-[372.67px] top-1/2 w-[18px]" data-node-id="84:550">
              <div class="-scale-y-100 flex-none">
                <div class="h-[22px] relative w-[18px]" data-name="Icon">
                  <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon3.svg" />
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="absolute bg-[#161b29] h-[254px] left-[933.33px] right-[0.01px] rounded-[16px] top-0" data-node-id="84:552" data-name="Step 3">
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[44px] justify-center leading-[0] left-[24px] right-[375.04px] text-[36px] text-[rgba(0,219,233,0.4)] top-[46px] tracking-[-0.54px]" data-node-id="84:553">
            <p class="leading-[44px]">03</p>
          </div>
          <div class="absolute bg-[rgba(0,160,170,0.2)] h-[40px] left-[378.65px] right-[24.01px] rounded-[9999px] top-[26px]" data-node-id="84:554" data-name="Overlay">
            <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[24px] items-center justify-center left-1/2 top-1/2 w-[20px]" data-node-id="84:555">
              <div class="-scale-y-100 flex-none">
                <div class="h-[24px] relative w-[20px]" data-name="Icon">
                  <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon4.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[28px] justify-center leading-[0] left-[24px] right-[130.79px] text-[#dde2f5] text-[20px] top-[98px] whitespace-nowrap" data-node-id="84:557">
            <p class="leading-[28px]">Vive la Noche y Gana Beneficios</p>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[69px] justify-center leading-[0] left-[24px] right-[24px] text-[#e3bdc5] text-[16px] top-[151.5px]" data-node-id="84:558" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[24px] mb-0">Disfruta sin filas presentando tu Pase Órbita</p>
            <p class="leading-[24px] mb-0">digital, accede a mesas preferenciales y reclama</p>
            <p class="leading-[24px]">tragos de cortesía.</p>
          </div>
          <div class="absolute bg-[#1a1f2d] h-[26px] left-[24px] right-[24px] rounded-[8px] top-[204px]" data-node-id="84:559" data-name="Interactive Status Chip">
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Medium'] font-medium h-[14px] justify-center leading-[0] left-[4px] text-[#dde2f5] text-[11px] top-1/2 tracking-[0.55px] w-[94.506px]" data-node-id="84:560" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[14px]">VIP Check-in QR</p>
            </div>
            <div class="-translate-y-1/2 absolute flex h-[22px] items-center justify-center left-[372.65px] top-1/2 w-[18px]" data-node-id="84:561">
              <div class="-scale-y-100 flex-none">
                <div class="h-[22px] relative w-[18px]" data-name="Icon">
                  <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon5.svg" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute bg-[#080e1b] border-[rgba(36,42,56,0.3)] border-solid border-t h-[513px] left-[3px] right-[-3px] top-[736px]" id="que-ofrecemos" data-node-id="84:448" data-name="Section - SECTION 2: QUÉ HACEMOS">
        <div class="[word-break:break-word] absolute bg-[#080e1b] h-[151px] leading-[0] left-[384px] right-[384px] text-center top-[-1px]" data-node-id="84:449" data-name="Section Header">
          <div class="-translate-y-1/2 absolute flex flex-col font-['Outfit:Bold'] font-bold h-[34px] justify-center left-[-60px] right-[-61px] text-[#dde2f5] text-[36px] top-[53px] tracking-[-0.9px]" data-node-id="84:450">
            <p class="leading-[44px]">La tecnología que revoluciona las salidas caleñas</p>
          </div>
          <div class="-translate-y-1/2 absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[45px] justify-center left-0 right-0 text-[#e3bdc5] text-[16px] top-[105.5px]" data-node-id="84:451" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[24px] mb-0">Olvídate de llegar a sitios cerrados, sin mesa o sin ambiente. Órbita transforma la</p>
            <p class="leading-[24px]">toma de decisiones nocturnas con datos en vivo y beneficios directos.</p>
          </div>
        </div>
        <div class="absolute h-[362px] left-[32px] right-[32px] top-[150px]" data-node-id="84:454" data-name="3 Feature Cards Grid">
          <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.5)] border-solid h-[362px] left-0 right-[933.34px] rounded-[16px] top-0" data-node-id="84:455" data-name="Card 1: Radar de Parches en Vivo">
            <div class="absolute bg-[rgba(255,255,255,0)] inset-[-1px] rounded-[16px] shadow-[0px_4px_6px_-1px_rgba(0,0,0,0.1),0px_2px_4px_-2px_rgba(0,0,0,0.1)]" data-node-id="84:456" data-name="Card 1: Radar de Parches en Vivo:shadow"></div>
            <div class="absolute bg-[rgba(255,73,145,0.2)] left-[24px] rounded-[16px] size-[56px] top-[24px]" data-node-id="84:457" data-name="Overlay">
              <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[38px] items-center justify-center left-1/2 top-1/2 w-[32px]" data-node-id="84:458">
                <div class="-scale-y-100 flex-none">
                  <div class="h-[38px] relative w-[32px]" data-name="Icon">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon6.svg" />
                  </div>
                </div>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[28px] justify-center leading-[0] left-[24px] right-[186.73px] text-[#dde2f5] text-[20px] top-[118px] whitespace-nowrap" data-node-id="84:460">
              <p class="leading-[28px]">Radar de Parches en Vivo</p>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[93px] justify-center leading-[0] left-[24px] right-[24px] text-[#e3bdc5] text-[16px] top-[183.5px]" data-node-id="84:461" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[24px]">Visualiza en un solo lugar los mejores sitios de entretenimiento en la ciudad de Cali tales como: Discotecas, Bares, Cines, Museos, Teatros, Etc.</p>
            </div>
          </div>
          <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.5)] border-solid h-[362px] left-[466.66px] right-[466.67px] rounded-[16px] top-0" data-node-id="84:462" data-name="Card 2: ParcheBot Concierge AI">
            <div class="absolute bg-[rgba(255,255,255,0)] inset-[-1px] rounded-[16px] shadow-[0px_4px_6px_-1px_rgba(0,0,0,0.1),0px_2px_4px_-2px_rgba(0,0,0,0.1)]" data-node-id="84:463" data-name="Card 2: ParcheBot Concierge AI:shadow"></div>
            <div class="absolute bg-[rgba(0,160,170,0.2)] left-[24px] rounded-[16px] size-[56px] top-[24px]" data-node-id="84:464" data-name="Overlay">
              <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[38px] items-center justify-center left-1/2 top-1/2 w-[32px]" data-node-id="84:465">
                <div class="-scale-y-100 flex-none">
                  <div class="h-[38px] relative w-[32px]" data-name="Icon">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon7.svg" />
                  </div>
                </div>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[28px] justify-center leading-[0] left-[24px] right-[202.02px] text-[#dde2f5] text-[20px] top-[118px]" data-node-id="84:467">
              <p class="leading-[28px]">Orbitito Concierge AI</p>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[93px] justify-center leading-[0] left-[24px] right-[24px] text-[#e3bdc5] text-[16px] top-[183.5px]" data-node-id="84:468" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[24px] mb-0">Dile a Orbitito cuántos son, qué música quieren</p>
              <p class="leading-[24px] mb-0">bailar y cuánto presupuesto tienen. Rápidamente</p>
              <p class="leading-[24px] mb-0">diseña la ruta perfecta con reservación previa</p>
              <p class="leading-[24px]">garantizada.</p>
            </div>
            <div class="absolute bg-[#080e1b] border border-[rgba(36,42,56,0.4)] border-solid h-[80px] left-[24px] right-[24px] rounded-[12px] top-[256px]" data-node-id="84:469" data-name="Micro Accent Prompt Preview">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold_Italic'] font-semibold h-[28px] italic justify-center leading-[0] left-[16px] right-[30.44px] text-[#e3bdc5] text-[11px] top-[30px] tracking-[0.55px] whitespace-nowrap" data-node-id="84:470" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px] mb-0">"Somos 6 amigos, queremos salsa clásica y picadas en San</p>
                <p class="leading-[14px]">Antonio..."</p>
              </div>
              <div class="absolute flex h-[15.989px] items-center justify-center left-[16px] right-[360.66px] top-[47.01px]" data-node-id="84:471" style="container-type: size">
                <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                  <div class="relative size-full" data-name="Icon">
                    <div class="absolute inset-[15.28%_10.37%]" data-node-id="84:472" data-name="Vector">
                      <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector4.svg" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[34.01px] right-[166.11px] text-[#00dbe9] text-[11px] top-[55px] tracking-[0.55px] whitespace-nowrap" data-node-id="84:473" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">3 opciones personalizadas listas</p>
              </div>
            </div>
          </div>
          <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.5)] border-solid h-[362px] left-[933.33px] right-[0.01px] rounded-[16px] top-0" data-node-id="84:474" data-name="Card 3: Puntos Caleños & Beneficios">
            <div class="absolute bg-[rgba(255,255,255,0)] inset-[-1px] rounded-[16px] shadow-[0px_4px_6px_-1px_rgba(0,0,0,0.1),0px_2px_4px_-2px_rgba(0,0,0,0.1)]" data-node-id="84:475" data-name="Card 3: Puntos Caleños & Beneficios:shadow"></div>
            <div class="absolute bg-[rgba(238,152,0,0.2)] left-[24px] rounded-[16px] size-[56px] top-[24px]" data-node-id="84:476" data-name="Overlay">
              <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[38px] items-center justify-center left-1/2 top-1/2 w-[32px]" data-node-id="84:477">
                <div class="-scale-y-100 flex-none">
                  <div class="h-[38px] relative w-[32px]" data-name="Icon">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon8.svg" />
                  </div>
                </div>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[28px] justify-center leading-[0] left-[24px] right-[164.78px] text-[#dde2f5] text-[20px] top-[118px] whitespace-nowrap" data-node-id="84:479">
              <p class="leading-[28px]">Beneficios & Puntos Caleños</p>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[93px] justify-center leading-[0] left-[24px] right-[24px] text-[#e3bdc5] text-[16px] top-[183.5px]" data-node-id="84:480" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[24px] mb-0">Haz check-in con tu parche al llegar a cada</p>
              <p class="mb-0">
                <span class="leading-[24px]">establecimiento. Acumula </span>
                <span class="[word-break:break-word] font-['DM_Sans:Bold'] font-bold leading-[24px] text-[#dde2f5]" style="font-variation-settings: 'opsz' 14">
                  Puntos Órbita
                </span>
                <span class="leading-[24px]"> y</span>
              </p>
              <p class="leading-[24px] mb-0">redímelos al instante por cócteles de bienvenida,</p>
              <p class="leading-[24px]">entradas VIP y descuentos exclusivos.</p>
            </div>
            <div class="absolute bg-[#080e1b] border border-[rgba(36,42,56,0.4)] border-solid h-[52px] left-[24px] right-[24px] rounded-[12px] top-[284px]" data-node-id="84:481" data-name="Rewards Badge Micro Accent">
              <div class="-translate-y-1/2 absolute flex h-[22px] items-center justify-center left-[16px] top-1/2 w-[18px]" data-node-id="84:482">
                <div class="-scale-y-100 flex-none">
                  <div class="h-[22px] relative w-[18px]" data-name="Icon">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon9.svg" />
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Bold'] font-bold h-[14px] justify-center leading-[0] left-[38px] text-[#ffb95f] text-[11px] top-1/2 tracking-[0.55px] w-[151.617px] whitespace-nowrap" data-node-id="84:484" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">1,250 Puntos Acumulados</p>
              </div>
              <div class="-translate-y-1/2 absolute bg-[#ff4991] h-[18px] left-[284.26px] rounded-[4px] top-1/2 w-[90.39px]" data-node-id="84:485" data-name="Background">
                <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Medium'] font-medium h-[14px] justify-center leading-[0] left-[4px] text-[#650030] text-[11px] top-[9px] tracking-[0.55px] w-[82.717px]" data-node-id="84:486" style="font-variation-settings: 'opsz' 14">
                  <p class="leading-[14px]">Reclamar Shot</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute bg-[#080e1b] h-[541px] left-0 overflow-clip right-0 top-[81px]" data-node-id="84:663" data-name="Section - SECTION 1: HERO">
        <div class="absolute bg-[rgba(255,73,145,0.15)] blur-[140px] h-[500px] left-1/4 right-[40.28%] rounded-[9999px] top-[-96px]" data-node-id="84:664" data-name="Resplandores ambientales controlados"></div>
        <div class="absolute bg-[rgba(0,160,170,0.1)] blur-[130px] bottom-[-3.57%] right-[40px] rounded-[9999px] top-[33.33%] w-[420px]" data-node-id="84:665" data-name="Overlay+Blur"></div>
        <div class="absolute h-[424.25px] left-[32px] right-[615.34px] top-[58.88px]" data-node-id="84:666" data-name="Left Column: Copy & Official Store Badges">
          <div class="absolute h-[146px] left-0 top-0 w-[792.66px]" data-node-id="84:667" data-name="Título & Subtítulo">
            <div class="absolute h-[112px] left-0 right-0 top-[34px]" data-node-id="84:668" data-name="Heading 1">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[60px] justify-center leading-[0] left-0 text-[#dde2f5] text-[48px] top-[28px] tracking-[-1.2px] w-[675.413px] whitespace-nowrap" data-node-id="84:669">
                <p class="leading-[56px]">Tu guía inteligente para armar el</p>
              </div>
              <div class="absolute drop-shadow-[0px_0px_24px_rgba(255,73,145,0.4)] h-[60px] left-0 top-[54px] w-[337.2px]" data-node-id="84:670" data-name="Shadow">
                <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[60px] justify-center leading-[0] left-0 text-[#ff4991] text-[48px] top-[30px] tracking-[-1.2px] w-[338.451px]" data-node-id="84:671">
                  <p class="leading-[56px]">parche perfecto</p>
                </div>
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[108px] justify-center leading-[0] left-[0.42px] text-[#e3bdc5] text-[18px] top-[219.71px] w-[575.68px] whitespace-nowrap" data-node-id="84:674" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[28px] mb-0">La app caleña que conecta parches de amigos con los mejores bares</p>
            <p class="leading-[28px] mb-0">de salsa, rooftops panorámicos, gastrobares de autor y eventos en</p>
            <p class="leading-[28px] mb-0">vivo con mapa en tiempo real y nuestro asistente exclusivo</p>
            <p class="leading-[28px]">Orbitito.</p>
          </div>
          <div class="absolute h-[66px] left-0 top-[293.12px] w-[181px]" data-node-id="84:675" data-name="Botones e insignias oficiales de descarga de tiendas">
            <div class="-translate-y-1/2 absolute bg-[#242a38] border border-[rgba(90,63,70,0.4)] border-solid h-[62.25px] left-[0.38px] rounded-[12px] top-[calc(50%+1.71px)] w-[180.2px]" data-node-id="84:682" data-name="Link - Google Play Official Badge Style">
              <div class="absolute bg-[rgba(255,255,255,0)] inset-[-1px] rounded-[12px] shadow-[0px_10px_15px_-3px_rgba(0,0,0,0.1),0px_4px_6px_-4px_rgba(0,0,0,0.1)]" data-node-id="84:683" data-name="Link - Google Play Official Badge Style:shadow"></div>
              <div class="-translate-y-1/2 absolute left-[20px] size-[28px] top-1/2" data-node-id="84:684" data-name="SVG">
                <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgSvg.svg" />
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:Regular'] font-normal h-[13.75px] justify-center leading-[0] left-[60px] text-[#e3bdc5] text-[11px] top-[calc(50%-11.25px)] tracking-[0.55px] uppercase w-[84.42px] whitespace-nowrap" data-node-id="84:689" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[13.75px]">Disponible en</p>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[22.5px] justify-center leading-[0] left-[60px] text-[#dde2f5] text-[18px] top-[calc(50%+6.88px)] w-[98.552px]" data-node-id="84:690">
                <p class="leading-[22.5px]">Google Play</p>
              </div>
            </div>
          </div>
        </div>
        <div class="absolute h-[462px] right-[40px] top-[48px] w-[559.33px]" data-node-id="84:691" data-name="Right Column: Interactive App Floating Cards Presentation">
          <div class="absolute bg-[#161b29] border border-[rgba(36,42,56,0.6)] border-solid h-[462px] left-[4px] overflow-clip right-[-4px] rounded-[16px] shadow-[0px_25px_50px_-12px_rgba(0,0,0,0.25)] top-0" data-node-id="84:692" data-name="Backdrop Card (Map Preview)">
            <div class="absolute h-[32px] left-[16px] right-[16px] top-[412px]" data-node-id="84:693" data-name="Bottom Micro Status Bar">
              <div class="-translate-y-1/2 absolute bg-[rgba(0,160,170,0.3)] left-[4px] rounded-[9999px] size-[32px] top-1/2" data-node-id="84:694" data-name="Overlay">
                <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[22px] items-center justify-center left-1/2 top-1/2 w-[18px]" data-node-id="84:695">
                  <div class="-scale-y-100 flex-none">
                    <div class="h-[22px] relative w-[18px]" data-name="Icon">
                      <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgIcon10.svg" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[16px] justify-center leading-[0] left-[44px] text-[#dde2f5] text-[12px] top-[calc(50%-7px)] tracking-[0.36px] w-[79.051px]" data-node-id="84:697" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[16px]">Orbitito AI</p>
              </div>
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[44px] text-[#e3bdc5] text-[11px] top-[calc(50%+8px)] tracking-[0.55px] w-[345.164px] whitespace-nowrap" data-node-id="84:698" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">"Hay mesa libre en Granada y salsa en vivo en San Antonio"</p>
              </div>
              <div class="-translate-y-1/2 absolute bg-[rgba(238,152,0,0.2)] h-[22px] left-[463.86px] rounded-[4px] top-1/2 w-[57.47px]" data-node-id="84:699" data-name="Overlay">
                <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[8px] text-[#ffb95f] text-[11px] top-[11px] tracking-[0.55px] w-[41.796px] whitespace-nowrap" data-node-id="84:700" style="font-variation-settings: 'opsz' 14">
                  <p class="leading-[14px]">En vivo</p>
                </div>
              </div>
            </div>
            <div class="absolute h-[380px] left-[16px] overflow-clip right-[16px] rounded-[12px] top-[16px]" data-node-id="84:701" data-name="Container">
              <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <img alt="" class="absolute h-full left-[-16.37%] max-w-none top-0 w-[132.74%]" src="/assets/figma/imgContainer.png" />
              </div>
              <div class="absolute backdrop-blur-[12px] bg-[rgba(8,14,27,0.8)] border border-[rgba(255,255,255,0.1)] border-solid h-[24px] left-[16px] rounded-[9999px] top-[16px] w-[219.13px]" data-node-id="84:703" data-name="Glass Map Filter Chip Overlay">
                <div class="-translate-y-1/2 absolute bg-[#ff4991] left-[16px] rounded-[9999px] size-[10px] top-1/2" data-node-id="84:704" data-name="Background"></div>
                <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[30px] text-[#dde2f5] text-[11px] top-1/2 tracking-[0.55px] w-[171.463px] whitespace-nowrap" data-node-id="84:705" style="font-variation-settings: 'opsz' 14">
                  <p class="leading-[14px]">Radar Activo: 84 parches hoy</p>
                </div>
              </div>
            </div>
          </div>
          <div class="absolute backdrop-blur-[12px] bg-[rgba(36,42,56,0.95)] border border-[rgba(255,255,255,0.1)] border-solid h-[101px] left-[-40px] overflow-clip rounded-[16px] top-[-24px] w-[256px]" data-node-id="84:706" data-name="Floating Card 1: La Topa Tolondra">
            <div class="absolute bg-[rgba(255,255,255,0)] bottom-[-1px] left-[-1px] rounded-[16px] shadow-[0px_20px_25px_-5px_rgba(0,0,0,0.1),0px_8px_10px_-6px_rgba(0,0,0,0.1)] top-[-1px] w-[256px]" data-node-id="84:707" data-name="Floating Card 1: La Topa Tolondra:shadow"></div>
            <div class="absolute bg-[rgba(255,73,145,0.2)] h-[18px] left-[16px] right-[155.3px] rounded-[9999px] top-[16px]" data-node-id="84:708" data-name="Overlay">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[8px] text-[#ffb1c6] text-[11px] top-[9px] tracking-[0.55px] w-[67.003px]" data-node-id="84:709" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">Salsa Brava</p>
              </div>
            </div>
            <div class="absolute flex h-[16px] items-center justify-center left-[201.93px] right-[38.05px] top-[17px]" data-node-id="84:710" style="container-type: size">
              <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                <div class="relative size-full" data-name="Icon">
                  <div class="absolute inset-[18.75%_10.37%_15.28%_10.37%]" data-node-id="84:711" data-name="Vector">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector5.svg" />
                  </div>
                </div>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[219.95px] right-[15.69px] text-[#ffb95f] text-[11px] top-[25px] tracking-[0.55px] whitespace-nowrap" data-node-id="84:712" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[14px]">4.9</p>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[26px] justify-center leading-[0] left-[16px] right-[95.55px] text-[#dde2f5] text-[18px] top-[51px] whitespace-nowrap" data-node-id="84:713">
              <p class="leading-[26px]">La Topa Tolondra</p>
            </div>
            <div class="absolute flex h-[15.989px] items-center justify-center left-[16px] right-[223.99px] top-[67.01px]" data-node-id="84:714" style="container-type: size">
              <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                <div class="relative size-full" data-name="Icon">
                  <div class="absolute inset-[15.28%_18.3%]" data-node-id="84:715" data-name="Vector">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector6.svg" />
                  </div>
                </div>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[34.01px] right-[55.28px] text-[#e3bdc5] text-[11px] top-[75px] tracking-[0.55px]" data-node-id="84:716" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[14px]">Calle 5ta</p>
            </div>
          </div>
          <div class="absolute backdrop-blur-[12px] bg-[rgba(47,53,67,0.95)] border border-[rgba(255,255,255,0.1)] border-solid bottom-[-27px] h-[126px] overflow-clip right-[-15.67px] rounded-[16px] w-[256px]" data-node-id="84:717" data-name="Floating Card 2: Granada Rooftops">
            <div class="absolute bg-[rgba(255,255,255,0)] bottom-[-1px] right-[-3px] rounded-[16px] shadow-[0px_25px_50px_-12px_rgba(0,0,0,0.25)] top-[-1px] w-[256px]" data-node-id="84:718" data-name="Floating Card 2: Granada Rooftops:shadow"></div>
            <div class="absolute bg-[rgba(0,160,170,0.25)] h-[18px] left-[16px] right-[120.5px] rounded-[9999px] top-[16px]" data-node-id="84:719" data-name="Overlay">
              <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[8px] text-[#00dbe9] text-[11px] top-[9px] tracking-[0.55px] w-[101.857px] whitespace-nowrap" data-node-id="84:720" style="font-variation-settings: 'opsz' 14">
                <p class="leading-[14px]">Rooftop & Gastro</p>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:Bold'] font-bold h-[26px] justify-center leading-[0] left-[16px] right-[51.93px] text-[#dde2f5] text-[18px] top-[51px]" data-node-id="84:722">
              <p class="leading-[26px]">Granada Vista Lounge</p>
            </div>
            <div class="absolute flex h-[16px] items-center justify-center left-[16px] right-[223.98px] top-[67px]" data-node-id="84:723" style="container-type: size">
              <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                <div class="relative size-full" data-name="Icon">
                  <div class="absolute inset-[18.75%_14.34%]" data-node-id="84:724" data-name="Vector">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector7.svg" />
                  </div>
                </div>
              </div>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[34.02px] right-[53.35px] text-[#e3bdc5] text-[11px] top-[75px] tracking-[0.55px] whitespace-nowrap" data-node-id="84:725" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[14px]">Música House + Salsa Fusión</p>
            </div>
            <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[14px] justify-center leading-[0] left-[16px] right-[87.04px] text-[#ffb1c6] text-[11px] top-[99px] tracking-[0.55px]" data-node-id="84:726" style="font-variation-settings: 'opsz' 14">
              <p class="leading-[14px]">2x1 Cóctel con Órbita</p>
            </div>
            <div class="absolute flex h-[22px] items-center justify-center left-[220px] right-[16px] top-[88px]" data-node-id="84:727" style="container-type: size">
              <div class="-rotate-180 -scale-x-100 flex-none h-[100cqh] w-[100cqw]">
                <div class="relative size-full" data-name="Icon">
                  <div class="absolute inset-[19.32%_8.33%_15.91%_8.33%]" data-node-id="84:728" data-name="Vector">
                    <img alt="" class="absolute block inset-0 max-w-none size-full" src="/assets/figma/imgVector8.svg" />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute bg-[#242a38] border border-[rgba(255,185,95,0.2)] border-solid h-[40px] left-[592px] right-[592px] rounded-[9999px] top-[716px]" data-node-id="127:12" data-name="Background+Border"></div>
      <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['Outfit:SemiBold'] font-semibold h-[20px] justify-center leading-[0] left-[603px] text-[#ffb95f] text-[24px] top-[736px] tracking-[0.55px] uppercase w-[235px]" data-node-id="127:13">
        <p class="leading-[14px]">¿Que Ofrecemos?</p>
      </div>
      <div class="absolute backdrop-blur-[24px] bg-[rgba(8,14,27,0.85)] border-[rgba(36,42,56,0.4)] border-b border-solid h-[81px] left-0 right-0 top-0 landing-header" data-node-id="84:729" data-name="Header - HEADER">
        <a href="{{ route('mapa') }}" class="cta-press landing-header-cta absolute overflow-hidden bg-[#242a38] border border-[rgba(90,63,70,0.3)] border-solid h-[38px] left-[1291px] right-[35px] rounded-[8px] top-[22px]" data-node-id="84:734" data-name="CTA único a la derecha → Link">
          <div class="-translate-x-1/2 -translate-y-1/2 absolute flex h-[22px] items-center justify-center left-[calc(50%-32px)] top-1/2 w-[18px]" data-node-id="84:735">
            <div class="-scale-y-100 flex-none">
              <div class="h-[22px] relative w-[18px]" data-name="Icon">
                <div class="absolute inset-[0_0_0_-33.33%]">
                  <img alt="" class="block max-w-none size-full" src="/assets/figma/imgIcon11.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="-translate-y-1/2 [word-break:break-word] absolute flex flex-col font-['DM_Sans:SemiBold'] font-semibold h-[20px] justify-center leading-[0] left-[calc(50%-23px)] text-[#dde2f5] text-[14px] top-1/2 tracking-[0.28px] w-[71px]" data-node-id="84:737" style="font-variation-settings: 'opsz' 14">
            <p class="leading-[20px]">Ver Mapa</p>
          </div>
        </a>
        <div class="absolute h-[48px] left-[102px] top-[15px] w-[241px] landing-header-logo" data-node-id="120:3" data-name="Proyecto nuevo (3) 1">
          <img alt="" class="absolute inset-0 max-w-none object-cover pointer-events-none size-full" src="/assets/figma/imgProyectoNuevo31.png" />
        </div>
        <div class="-translate-x-1/2 [word-break:break-word] absolute font-['Outfit:Bold'] font-bold h-[36px] leading-[0] left-[calc(50%-30px)] text-[#ff4991] text-[20px] top-[21px] tracking-[-1.2px] w-[502px] landing-header-nav" data-node-id="84:730" data-name="Navegación con anclas internas">
          <div class="-translate-y-1/2 absolute flex flex-col h-[22px] justify-center left-[203px] top-[18px] w-[143px] nav-link" data-scroll="quienes-somos" role="button" tabindex="0" data-node-id="120:5">
            <p class="leading-[56px]">¿Quiénes somos?</p>
          </div>
          <div class="-translate-y-1/2 absolute flex flex-col h-[16px] justify-center left-[5px] top-[17px] w-[151px] nav-link" data-scroll="que-ofrecemos" role="button" tabindex="0" data-node-id="120:6">
            <p class="leading-[56px]">¿Qué Ofrecemos?</p>
          </div>
          <div class="-translate-y-1/2 absolute flex flex-col h-[16px] justify-center left-[409px] top-[18px] w-[93px] nav-link" data-scroll="descargas" role="button" tabindex="0" data-node-id="120:7">
            <p class="leading-[56px]">Descargas</p>
          </div>
        </div>
        <div class="absolute h-[92px] left-[18px] top-[-6px] w-[92px] landing-header-mascot" data-node-id="362:41" data-name="Proyecto nuevo (23) 2">
          <img alt="" class="absolute inset-0 h-full w-full object-contain pointer-events-none" src="/assets/figma/landing-astronauta.svg" />
        </div>
      </div>
    </div>
        </div>
    </div>

    <script>
        (function () {
            var viewport = document.querySelector('.figma-viewport');
            var scaleBox = document.querySelector('.figma-scale');
            var DESIGN_WIDTH = 1440;
            var DESIGN_HEIGHT = 3328;

            function fit() {
                var vw = (window.visualViewport && window.visualViewport.width) || document.documentElement.clientWidth || window.innerWidth;
                var scale = Math.min(vw / DESIGN_WIDTH, 1);
                var isMobile = vw <= 900;
                var offsetTop = isMobile ? 81 : 0; // hide duplicated canvas header on mobile
                scaleBox.style.transform = 'scale(' + scale + ')';
                scaleBox.style.transformOrigin = 'top left';
                scaleBox.style.width = DESIGN_WIDTH + 'px';
                scaleBox.style.height = DESIGN_HEIGHT + 'px';
                scaleBox.style.margin = scale < 1 ? '0' : '0 auto';
                scaleBox.style.marginTop = (-offsetTop * scale) + 'px';
                viewport.style.height = ((DESIGN_HEIGHT - offsetTop) * scale) + 'px';
                viewport.style.width = '100%';
                viewport.style.overflow = 'hidden';
                document.documentElement.style.overflowX = 'hidden';
                document.body.style.overflowX = 'hidden';
            }

            fit();
            window.addEventListener('resize', fit);
            window.addEventListener('orientationchange', function () { setTimeout(fit, 60); });
            window.addEventListener('load', fit);
            if (window.visualViewport) window.visualViewport.addEventListener('resize', fit);

            // Internal anchors: animated scroll to the section, compensating for the scaled canvas.
            var scrollFrame = null;

            function easeInOutCubic(t) {
                return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
            }

            function animateScrollTo(targetY) {
                if (scrollFrame) cancelAnimationFrame(scrollFrame);

                var startY = window.pageYOffset || document.documentElement.scrollTop || 0;
                var distance = targetY - startY;

                if (Math.abs(distance) < 2) {
                    window.scrollTo(0, targetY);
                    return;
                }

                // Longer trips take a bit more time, always between 550 ms and 1100 ms.
                var duration = Math.min(1100, Math.max(550, Math.abs(distance) * 0.6));
                var startTime = null;

                function step(timestamp) {
                    if (startTime === null) startTime = timestamp;
                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    window.scrollTo(0, startY + distance * easeInOutCubic(progress));
                    if (progress < 1) {
                        scrollFrame = requestAnimationFrame(step);
                    } else {
                        scrollFrame = null;
                    }
                }
                scrollFrame = requestAnimationFrame(step);
            }

            function goToSection(id) {
                var target = document.getElementById(id);
                var canvas = document.querySelector('.figma-canvas');
                if (!target || !canvas) return;

                // Both rects shift together with scrolling, so their difference is
                // the target's document position after the scale transform.
                var rect = target.getBoundingClientRect();
                var top = rect.top - canvas.getBoundingClientRect().top;

                // Center the section in the viewport instead of pinning it to the top.
                var mobileTop = document.querySelector('.landing-mobile-top');
                var stickyOffset = (mobileTop && window.innerWidth <= 900) ? mobileTop.offsetHeight : 0;
                var visibleHeight = window.innerHeight - stickyOffset;
                var y = top + rect.height / 2 - visibleHeight / 2 - stickyOffset;
                var maxY = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
                y = Math.min(Math.max(y, 0), maxY);

                animateScrollTo(y);
            }

            // Let the user take control if they scroll or swipe mid-animation.
            ['wheel', 'touchstart'].forEach(function (eventName) {
                window.addEventListener(eventName, function () {
                    if (scrollFrame) {
                        cancelAnimationFrame(scrollFrame);
                        scrollFrame = null;
                    }
                }, { passive: true });
            });

            document.querySelectorAll('[data-scroll]').forEach(function (link) {
                link.addEventListener('click', function () {
                    goToSection(link.getAttribute('data-scroll'));
                });
                link.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        goToSection(link.getAttribute('data-scroll'));
                    }
                });
            });
        })();
    </script>
</body>
</html>
