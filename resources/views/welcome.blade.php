@extends('layouts.app')

@section('title', 'Úbeda Atlantes Rugby Club | Sitio Oficial en Úbeda (Jaén)')

@section('seo')
    <meta name="description" content="Club de Rugby Úbeda Atlantes. Entrena al rugby en Úbeda (Jaén). Equipos Senior Masculino, Cariátides Senior Femenino y Escuela de Rugby. Calendario de partidos, crónicas y entrenamientos abiertos sin compromiso.">
    <meta name="keywords" content="rugby Úbeda, rugby Jaén, club rugby Atlantes, Cariátides rugby femenino, escuela rugby Úbeda, melé, partidos rugby Jaén, Antonio Cruz Sánchez, rugby andalucia">
    <meta name="author" content="Club de Rugby Úbeda Atlantes">
    <meta name="robots" content="index, follow">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_ES">
    <meta property="og:site_name" content="Club de Rugby Úbeda Atlantes">
    <meta property="og:title" content="Úbeda Atlantes Rugby Club | Sangre, Sudor y Respeto">
    <meta property="og:description" content="El club de rugby de Úbeda y La Loma. Equipos masculino, femenino y categorías inferiores. Consulta el próximo partido y ven a probar.">
    <meta property="og:image" content="{{ asset('images/principal.jpg') }}">
    <meta property="og:url" content="{{ url('/') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Úbeda Atlantes Rugby Club | Sangre, Sudor y Respeto">
    <meta name="twitter:description" content="El club de rugby de Úbeda y La Loma. Consulta el próximo partido y ven a probar sin compromiso.">
    <meta name="twitter:image" content="{{ asset('images/principal.jpg') }}">

    <link rel="canonical" href="{{ url('/') }}">
@endsection

@section('content')

    {{-- 1. HERO PRINCIPAL DE ALTO IMPACTO --}}
    <section class="hero-pro" style="--hero-bg: url('{{ asset('images/principal.jpg') }}');">
        <div class="hero-content">
            <div class="hero-tag">
                <i class="fa-solid fa-shield-halved"></i> TEMPORADA EN CURSO · RUGBY EN ÚBEDA (JAÉN)
            </div>
            <h1 class="hero-title">
                SANGRE, SUDOR Y <span>RESPETO</span>
            </h1>
            <p class="hero-subtitle">
                Bienvenidos al <strong>Club de Rugby Úbeda Atlantes</strong>. En nuestro XV hay un puesto para cada complexión y edad. Descubre los valores del rugby y únete a la familia atlante.
            </p>
            <div class="hero-cta-group">
                <a href="{{ route('contacto') }}" class="btn-hero-primary">
                    <i class="fa-solid fa-hand-fist"></i> ¡QUIERO PROBAR EL RUGBY!
                </a>
                <a href="https://wa.me/34652027784?text=¡Hola!%20Me%20gustaría%20tener%20más%20información%20sobre%20el%20Úbeda%20Atlantes%20Rugby%20Club%20🏉" 
                   class="btn-hero-whatsapp" 
                   target="_blank" 
                   rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp"></i> HABLAR POR WHATSAPP
                </a>
            </div>
        </div>
    </section>

    {{-- 2. MARCADOR / TARJETA DESTACADA DEL PRÓXIMO ENCUENTRO --}}
    <section class="match-section">
        <div class="match-card-wrapper reveal">
            @if(isset($nextGame) && $nextGame)
                <div class="match-card-header">
                    <span class="match-badge">
                        @if($nextGame->tipo === 'torneo')
                            <i class="fa-solid fa-trophy"></i> TORNEO DESTACADO
                        @else
                            <i class="fa-solid fa-calendar-check"></i> PRÓXIMO PARTIDO OFICIAL
                        @endif
                    </span>
                    <span class="match-meta-pill">
                        <i class="fa-regular fa-clock" style="color: var(--rojo-pasion);"></i> 
                        {{ \Carbon\Carbon::parse($nextGame->fecha)->isoFormat('dddd, D [de] MMMM · HH:mm \h') }}
                    </span>
                </div>

                <div class="match-versus-grid">
                    @if($nextGame->tipo === 'torneo')
                        {{-- Formato Torneo --}}
                        <div class="team-box">
                            <img src="{{ asset('images/logo.png') }}" class="team-crest" alt="Úbeda Atlantes">
                            <h2 class="team-name">ÚBEDA ATLANTES</h2>
                            <span class="team-badge-sub">Club Anfitrión / Participante</span>
                        </div>
                        <div class="vs-badge">
                            <i class="fa-solid fa-trophy"></i>
                        </div>
                        <div class="team-box">
                            <i class="fa-solid fa-medal" style="font-size: 3.5rem; color: #FFD700; margin-bottom: 6px;"></i>
                            <h2 class="team-name" style="color: #FFD700;">{{ $nextGame->nombre_torneo ?? 'Torneo de Rugby' }}</h2>
                            <span class="team-badge-sub">Competición Oficial</span>
                        </div>
                    @else
                        {{-- Formato Partido --}}
                        @if($nextGame->es_local)
                            {{-- Atlantes Local --}}
                            <div class="team-box">
                                <img src="{{ asset('images/logo.png') }}" class="team-crest" alt="Úbeda Atlantes">
                                <h2 class="team-name">ÚBEDA ATLANTES</h2>
                                <span class="team-badge-sub"><i class="fa-solid fa-house" style="color: var(--rojo-pasion);"></i> Local (En Casa)</span>
                            </div>
                            <div class="vs-badge">VS</div>
                            <div class="team-box">
                                @if($nextGame->rival_logo)
                                    <img src="{{ asset('storage/' . $nextGame->rival_logo) }}" class="team-crest" alt="{{ $nextGame->rival }}">
                                @else
                                    <div class="team-crest" style="background: var(--bg-card); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--borde-color);">
                                        <i class="fa-solid fa-shield" style="font-size: 2rem; color: var(--texto-secundario);"></i>
                                    </div>
                                @endif
                                <h2 class="team-name">{{ $nextGame->rival }}</h2>
                                <span class="team-badge-sub">Visitante</span>
                            </div>
                        @else
                            {{-- Atlantes Visitante --}}
                            <div class="team-box">
                                @if($nextGame->rival_logo)
                                    <img src="{{ asset('storage/' . $nextGame->rival_logo) }}" class="team-crest" alt="{{ $nextGame->rival }}">
                                @else
                                    <div class="team-crest" style="background: var(--bg-card); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--borde-color);">
                                        <i class="fa-solid fa-shield" style="font-size: 2rem; color: var(--texto-secundario);"></i>
                                    </div>
                                @endif
                                <h2 class="team-name">{{ $nextGame->rival }}</h2>
                                <span class="team-badge-sub"><i class="fa-solid fa-house" style="color: var(--rojo-pasion);"></i> Local</span>
                            </div>
                            <div class="vs-badge">VS</div>
                            <div class="team-box">
                                <img src="{{ asset('images/logo.png') }}" class="team-crest" alt="Úbeda Atlantes">
                                <h2 class="team-name">ÚBEDA ATLANTES</h2>
                                <span class="team-badge-sub">Visitante (Fuera)</span>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="match-footer-details">
                    <div class="match-info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span><strong>Lugar:</strong> {{ $nextGame->lugar }}</span>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($nextGame->lugar . ' Ubeda') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn-map">
                        <i class="fa-solid fa-map-location-dot"></i> CÓMO LLEGAR (GOOGLE MAPS)
                    </a>
                </div>
            @elseif(isset($lastGame) && $lastGame)
                {{-- Último encuentro disputado --}}
                <div class="match-card-header">
                    <span class="match-badge">
                        <i class="fa-solid fa-flag-checkered"></i> ÚLTIMO ENCUENTRO DISPUTADO
                    </span>
                    <span class="match-meta-pill">
                        <i class="fa-regular fa-calendar" style="color: var(--rojo-pasion);"></i>
                        {{ \Carbon\Carbon::parse($lastGame->fecha)->isoFormat('dddd, D [de] MMMM · HH:mm \h') }}
                    </span>
                </div>

                <div class="match-versus-grid">
                    @if($lastGame->tipo === 'torneo')
                        <div class="team-box">
                            <img src="{{ asset('images/logo.png') }}" class="team-crest" alt="Úbeda Atlantes">
                            <h2 class="team-name">ÚBEDA ATLANTES</h2>
                            <span class="team-badge-sub">Participante</span>
                        </div>
                        <div class="vs-badge"><i class="fa-solid fa-trophy"></i></div>
                        <div class="team-box">
                            <i class="fa-solid fa-medal text-gold" style="font-size: 3.5rem; margin-bottom: 6px;"></i>
                            <h2 class="team-name text-gold">{{ $lastGame->nombre_torneo ?? 'Torneo de Rugby' }}</h2>
                            <span class="team-badge-sub">Competición Oficial</span>
                        </div>
                    @else
                        <div class="team-box">
                            <img src="{{ asset('images/logo.png') }}" class="team-crest" alt="Úbeda Atlantes">
                            <h2 class="team-name">ÚBEDA ATLANTES</h2>
                            <span class="team-badge-sub">{{ $lastGame->es_local ? 'Local' : 'Visitante' }}</span>
                        </div>
                        <div class="vs-badge">VS</div>
                        <div class="team-box">
                            @if($lastGame->rival_logo)
                                <img src="{{ asset('storage/' . $lastGame->rival_logo) }}" class="team-crest" alt="{{ $lastGame->rival }}">
                            @else
                                <div class="team-crest" style="background: var(--bg-card); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--borde-color);">
                                    <i class="fa-solid fa-shield" style="font-size: 2rem; color: var(--texto-secundario);"></i>
                                </div>
                            @endif
                            <h2 class="team-name">{{ $lastGame->rival }}</h2>
                            <span class="team-badge-sub">{{ $lastGame->es_local ? 'Visitante' : 'Local' }}</span>
                        </div>
                    @endif
                </div>

                <div class="match-footer-details">
                    <div class="match-info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span><strong>Lugar:</strong> {{ $lastGame->lugar }}</span>
                    </div>
                    <a href="{{ route('contacto') }}" class="btn-map">
                        <i class="fa-solid fa-user-plus"></i> ÚNETE AL PRÓXIMO PARTIDO
                    </a>
                </div>
            @else
                {{-- Estado Elegante de Pretemporada / Sin Partido Inmediato --}}
                <div style="text-align: center; padding: 25px 15px;">
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 50%; background: rgba(211,47,47,0.15); color: var(--rojo-pasion); font-size: 1.8rem; margin-bottom: 15px;">
                        <i class="fa-solid fa-stopwatch"></i>
                    </div>
                    <h2 style="font-size: 1.6rem; color: var(--texto-principal); margin: 0 0 10px;">TEMPORADA EN CURSO · ENTRENAMIENTOS ACTIVOS</h2>
                    <p style="color: var(--texto-secundario); max-width: 600px; margin: 0 auto 20px; font-size: 0.95rem;">
                        Estamos preparando los próximos choques de la temporada. Los entrenamientos están abiertos para que te unas cualquier lunes o miércoles de 19:00 a 21:00 h.
                    </p>
                    <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                        <a href="{{ route('contacto') }}" class="btn-hero-primary" style="padding: 10px 24px; font-size: 0.95rem;">
                            <i class="fa-solid fa-user-plus"></i> UNIRSE A LOS ENTRENAMIENTOS
                        </a>
                        <a href="https://www.google.com/maps/search/?api=1&query=Polideportivo+Municipal+Antonio+Cruz+Sanchez+Ubeda" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="btn-map" 
                           style="padding: 10px 20px;">
                            <i class="fa-solid fa-location-dot"></i> VER POLIDEPORTIVO EN MAPS
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- OTROS ENCUENTROS PROGRAMADOS (SI EXISTEN) --}}
    @if(isset($upcomingGames) && $upcomingGames->count() > 0)
    <section style="max-width: 960px; margin: 30px auto 0; padding: 0 20px;">
        <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 20px;">
            <div style="font-family: 'Oswald', sans-serif; font-size: 1.1rem; color: var(--texto-principal); text-transform: uppercase; margin-bottom: 15px; letter-spacing: 1px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-calendar-days" style="color: var(--rojo-pasion);"></i> OTROS ENCUENTROS EN CALENDARIO
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px;">
                @foreach($upcomingGames as $game)
                <div style="background: var(--bg-principal); border: 1px solid var(--borde-color); border-radius: 8px; padding: 14px 18px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-size: 0.8rem; font-weight: 700; color: var(--rojo-pasion); text-transform: uppercase;">
                            {{ \Carbon\Carbon::parse($game->fecha)->format('d/m/Y') }}
                        </span>
                        <span style="font-size: 0.75rem; color: var(--texto-muted);">{{ \Carbon\Carbon::parse($game->fecha)->format('H:i \h') }}</span>
                    </div>
                    <div style="font-weight: 600; font-size: 0.95rem; color: var(--texto-principal); margin-bottom: 6px;">
                        @if($game->tipo == 'torneo')
                            {{ $game->nombre_torneo }}
                        @else
                            @if($game->es_local) Atlantes vs {{ $game->rival }} @else {{ $game->rival }} vs Atlantes @endif
                        @endif
                    </div>
                    <div style="font-size: 0.8rem; color: var(--texto-secundario);">
                        <i class="fa-solid fa-location-dot" style="margin-right: 4px; color: var(--rojo-pasion);"></i> {{ $game->lugar }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 3. SECCIONES DEL CLUB --}}
    <section style="padding: 90px 0 60px;">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 50px; padding: 0 20px;">
            <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                ESTRUCTURA DEPORTIVA
            </span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.8rem); margin: 8px 0 15px; color: var(--texto-principal);">
                NUESTRAS SECCIONES
            </h2>
            <p style="color: var(--texto-secundario); font-size: 1rem; margin: 0;">
                El rugby en Úbeda tiene espacio para todas las edades, géneros y condiciones físicas. Elige tu sección y salta al campo con nosotros.
            </p>
        </div>

        <div class="club-sections-grid reveal">
            {{-- Senior Masculino --}}
            <div class="club-card">
                <div>
                    <div class="club-card-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="club-card-title">SENIOR MASCULINO</h3>
                    <p class="club-card-desc">
                        El primer equipo del club. Compitiendo con garra y honor en la liga andaluza. Un grupo cohesionado dentro y fuera del campo.
                    </p>
                </div>
                <div>
                    <div class="club-card-meta">
                        <strong><i class="fa-regular fa-clock" style="color: var(--rojo-pasion);"></i> Entrenamientos:</strong>
                        Lunes (Campo F4) y Miércoles (Campo F5)<br>
                        19:00 - 21:00 h · Antonio Cruz Sánchez
                    </div>
                    <a href="{{ route('contacto', ['equipo' => 'senior']) }}" class="btn-club-card">
                        UNIRME AL SENIOR <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Senior Femenino Cariátides --}}
            <div class="club-card" style="border-top: 3px solid var(--rojo-pasion);">
                <div>
                    <div class="club-card-icon" style="color: var(--rojo-pasion);"><i class="fa-solid fa-venus-mars"></i></div>
                    <h3 class="club-card-title">CARIÁTIDES (FEMENINO)</h3>
                    <p class="club-card-desc">
                        Nuestra sección femenina en pleno auge. Fuerza, carácter y aprendizaje colectivo para jugadoras con o sin experiencia previa.
                    </p>
                </div>
                <div>
                    <div class="club-card-meta">
                        <strong><i class="fa-regular fa-clock" style="color: var(--rojo-pasion);"></i> Entrenamientos:</strong>
                        Lunes (Campo F4) y Miércoles (Campo F5)<br>
                        19:00 - 21:00 h · Antonio Cruz Sánchez
                    </div>
                    <a href="{{ route('femenino') }}" class="btn-club-card">
                        CONOCER CARIÁTIDES <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Escuela de Rugby --}}
            <div class="club-card">
                <div>
                    <div class="club-card-icon"><i class="fa-solid fa-children"></i></div>
                    <h3 class="club-card-title">ESCUELA Y CANTERA</h3>
                    <p class="club-card-desc">
                        Formación integral en valores desde la infancia. Compañerismo, psicomotricidad, disciplina y diversión en un entorno seguro y formativo.
                    </p>
                </div>
                <div>
                    <div class="club-card-meta">
                        <strong><i class="fa-regular fa-clock" style="color: var(--rojo-pasion);"></i> Categorías Base:</strong>
                        Lunes (Campo F4) y Miércoles (Campo F5)<br>
                        Iniciación y desarrollo juvenil.
                    </div>
                    <a href="{{ route('escuela') }}" class="btn-club-card">
                        INFO ESCUELA <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. VALORES DEL RUGBY ATLANTE --}}
    <section class="valores reveal" style="padding: 70px 0;">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 50px; padding: 0 20px;">
            <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                NUESTRO CÓDIGO
            </span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.8rem); margin: 8px 0 15px; color: var(--texto-principal);">
                VALORES IRRENUNCIABLES
            </h2>
        </div>

        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; padding: 0 20px;">
            <div class="valor-caja" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 35px 25px; text-align: center;">
                <i class="fa-solid fa-handshake-angle" style="font-size: 2.8rem; color: var(--rojo-pasion); margin-bottom: 20px;"></i>
                <h3 style="font-size: 1.4rem; color: var(--texto-principal); margin-bottom: 12px;">RESPETO ABSOLUTO</h3>
                <p style="color: var(--texto-secundario); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    El árbitro siempre tiene la razón y el rival es nuestro invitado de honor. En el campo se batalla al límite, fuera de él reina la nobleza.
                </p>
            </div>
            <div class="valor-caja" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 35px 25px; text-align: center;">
                <i class="fa-solid fa-users" style="font-size: 2.8rem; color: var(--rojo-pasion); margin-bottom: 20px;"></i>
                <h3 style="font-size: 1.4rem; color: var(--texto-principal); margin-bottom: 12px;">UN SITIO PARA TODOS</h3>
                <p style="color: var(--texto-secundario); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    Altos, corpulentos, rápidos o ágiles. El rugby es el único deporte donde cada biotipo físico tiene una función estratégica insustituible.
                </p>
            </div>
            <div class="valor-caja" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 35px 25px; text-align: center;">
                <i class="fa-solid fa-beer-mug-empty" style="font-size: 2.8rem; color: var(--rojo-pasion); margin-bottom: 20px;"></i>
                <h3 style="font-size: 1.4rem; color: var(--texto-principal); margin-bottom: 12px;">EL TERCER TIEMPO</h3>
                <p style="color: var(--texto-secundario); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    Tras los 80 minutos de choque compartimos mesa, comida, bebida y cánticos con el equipo rival y el cuerpo arbitral. La verdadera hermandad.
                </p>
            </div>
        </div>
    </section>

    {{-- 5. ÚLTIMAS CRÓNICAS / NOTICIAS DEL BLOG --}}
    @php
        $latestPosts = \App\Models\Post::orderBy('created_at', 'desc')->take(3)->get();
    @endphp
    @if($latestPosts->count() > 0)
    <section style="padding: 70px 0; background: var(--bg-secundario); border-top: 1px solid var(--borde-color); border-bottom: 1px solid var(--borde-color);">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px; margin-bottom: 40px;">
                <div>
                    <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                        ACTUALIDAD DEL CLUB
                    </span>
                    <h2 style="font-size: clamp(2rem, 4vw, 2.6rem); margin: 6px 0 0; color: var(--texto-principal);">
                        ÚLTIMAS CRÓNICAS
                    </h2>
                </div>
                <a href="{{ route('blog') }}" class="btn-map" style="padding: 10px 22px; font-size: 0.9rem;">
                    VER TODO EL BLOG <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
                </a>
            </div>

            <div class="posts-preview-grid reveal">
                @foreach($latestPosts as $post)
                <article class="post-card-dark">
                    <div class="post-card-img-wrapper">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="post-card-img">
                        @else
                            <img src="{{ asset('images/principal.jpg') }}" alt="{{ $post->title }}" class="post-card-img">
                        @endif
                        <span class="post-card-badge">
                            <i class="fa-regular fa-calendar"></i> {{ $post->created_at->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="post-card-body">
                        <h3 class="post-card-title">{{ $post->title }}</h3>
                        <p class="post-card-excerpt">
                            {{ Str::limit($post->content, 130) }}
                        </p>
                        <a href="{{ route('blog') }}" class="post-card-link">
                            LEER CRÓNICA <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 6. HORARIOS DE ENTRENAMIENTO --}}
    <section class="horarios-section reveal" id="horarios" style="padding: 80px 0;">
        <div class="horarios-container" style="max-width: 900px; margin: 0 auto; padding: 0 20px; text-align: center;">
            <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                LUGAR Y DÍAS DE CONCENTRACIÓN
            </span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.8rem); margin: 8px 0 12px; color: var(--texto-principal);">
                <i class="fa-solid fa-stopwatch" style="color: var(--rojo-pasion); margin-right: 8px;"></i> HORARIOS DE ENTRENAMIENTO
            </h2>
            <p class="subtitulo-horario" style="color: var(--texto-secundario); font-size: 1.05rem; margin-bottom: 35px;">
                Senior Masculino · Senior Femenino (Cariátides) · Escuela
            </p>

            <div class="dias-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 25px;">
                <div class="dia-card" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 30px 20px; text-align: center;">
                    <h3 style="font-size: 1.5rem; color: var(--texto-principal); margin: 0 0 10px;">LUNES</h3>
                    <p style="font-size: 1.3rem; font-weight: 700; color: var(--rojo-pasion); margin: 0 0 10px;">19:00 - 21:00 h</p>
                    <p style="color: var(--texto-secundario); font-size: 0.9rem; margin: 0 0 12px;">
                        <i class="fa-solid fa-location-dot"></i> Polideportivo Municipal Antonio Cruz Sánchez
                    </p>
                    <span style="display: inline-block; background: rgba(211,47,47,0.15); color: var(--rojo-pasion); padding: 4px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                        CAMPO F4
                    </span>
                </div>
                <div class="dia-card" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 30px 20px; text-align: center;">
                    <h3 style="font-size: 1.5rem; color: var(--texto-principal); margin: 0 0 10px;">MIÉRCOLES</h3>
                    <p style="font-size: 1.3rem; font-weight: 700; color: var(--rojo-pasion); margin: 0 0 10px;">19:00 - 21:00 h</p>
                    <p style="color: var(--texto-secundario); font-size: 0.9rem; margin: 0 0 12px;">
                        <i class="fa-solid fa-location-dot"></i> Polideportivo Municipal Antonio Cruz Sánchez
                    </p>
                    <span style="display: inline-block; background: rgba(211,47,47,0.15); color: var(--rojo-pasion); padding: 4px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                        CAMPO F5
                    </span>
                </div>
            </div>

            <div style="text-align: center; margin-bottom: 24px;">
                <a href="https://www.google.com/maps/search/?api=1&query=Polideportivo+Municipal+Antonio+Cruz+Sanchez+Ubeda" target="_blank" rel="noopener noreferrer" class="btn-map" style="padding: 10px 22px;">
                    <i class="fa-solid fa-map-location-dot" style="color: var(--rojo-pasion);"></i> CÓMO LLEGAR EN GOOGLE MAPS
                </a>
            </div>

            <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-left: 4px solid var(--rojo-pasion); border-radius: 8px; padding: 16px 20px; text-align: left; display: flex; align-items: center; gap: 14px;">
                <i class="fa-solid fa-circle-info" style="font-size: 1.4rem; color: var(--rojo-pasion);"></i>
                <p style="margin: 0; font-size: 0.9rem; color: var(--texto-secundario); line-height: 1.5;">
                    ¡Llega 15 minutos antes para calentar! No necesitas botas de tacos para tu primer día: ropa deportiva cómoda y zapatillas son suficientes.
                </p>
            </div>
        </div>
    </section>

    {{-- 7. PATROCINADORES DESTACADOS --}}
    @php
        $allSponsors = \App\Models\Sponsor::orderBy('orden', 'asc')->get();
        $sponsorsOro = $allSponsors->where('nivel', 'Oro');
        $sponsorsPlata = $allSponsors->where('nivel', 'Plata');
        $sponsorsResto = $allSponsors->whereNotIn('nivel', ['Oro', 'Plata']);
    @endphp
    @if($allSponsors->count() > 0)
    <section style="padding: 70px 0; background: var(--bg-secundario); border-top: 1px solid var(--borde-color);">
        <div class="sponsors-showcase reveal">
            <div style="text-align: center; margin-bottom: 40px;">
                <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                    EMPRESAS QUE EMPUJAN EN LA MELÉ
                </span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.5rem); margin: 6px 0 10px; color: var(--texto-principal);">
                    NUESTROS PATROCINADORES
                </h2>
                <p style="color: var(--texto-secundario); font-size: 0.95rem; margin: 0 auto; max-width: 600px;">
                    El motor empresarial de Úbeda y La Loma que hace posible el crecimiento del rugby.
                </p>
            </div>

            {{-- Patrocinadores Oro --}}
            @if($sponsorsOro->count() > 0)
            <div class="sponsors-tier">
                <span class="sponsors-tier-title" style="color: #FFD700;"><i class="fa-solid fa-crown" style="margin-right: 6px;"></i> PATROCINADORES ORO</span>
                <div class="sponsors-grid-modern">
                    @foreach($sponsorsOro as $sponsor)
                    <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="sponsor-tile tier-oro" title="{{ $sponsor->nombre }}">
                        <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-height: 80px;">
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Patrocinadores Plata / Otros --}}
            @if($sponsorsPlata->count() > 0 || $sponsorsResto->count() > 0)
            <div class="sponsors-tier">
                <span class="sponsors-tier-title">COLABORADORES Y ENTIDADES</span>
                <div class="sponsors-grid-modern">
                    @foreach($sponsorsPlata as $sponsor)
                    <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="sponsor-tile tier-plata" title="{{ $sponsor->nombre }}">
                        <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-height: 60px;">
                    </a>
                    @endforeach
                    @foreach($sponsorsResto as $sponsor)
                    <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="sponsor-tile tier-colaborador" title="{{ $sponsor->nombre }}">
                        <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-height: 48px;">
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ route('patrocinadores') }}" class="btn-map" style="padding: 10px 24px;">
                    <i class="fa-solid fa-handshake" style="margin-right: 6px;"></i> CÓMO PATROCINAR AL CLUB
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- 8. EL CLUB EN LOS MEDIOS --}}
    <section id="medios" class="medios-section reveal" style="padding: 80px 0;">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 40px; padding: 0 20px;">
            <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                COBERTURA Y DIFUSIÓN
            </span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.6rem); margin: 6px 0 0; color: var(--texto-principal);">
                EL CLUB EN LOS MEDIOS
            </h2>
        </div>
        <div class="medios-grid" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div class="medio-card" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 30px 24px;">
                <div class="medio-icon" style="color: var(--rojo-pasion); font-size: 2.2rem; margin-bottom: 16px;"><i class="fa-solid fa-tv"></i></div>
                <h3 class="medio-titulo">Deportes Diez TV</h3>
                <p class="medio-texto">Repaso a la actualidad del club y las iniciativas solidarias en la televisión comarcal.</p>
                <a href="https://www.youtube.com/watch?v=Iswz004-Cno&t=1833s" target="_blank" rel="noopener noreferrer" class="btn-medio"><i class="fa-solid fa-play"></i> Ver Reportaje</a>
            </div>
            <div class="medio-card" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 30px 24px;">
                <div class="medio-icon" style="color: var(--rojo-pasion); font-size: 2.2rem; margin-bottom: 16px;"><i class="fa-regular fa-newspaper"></i></div>
                <h3 class="medio-titulo">Copa Tierras de Jaén</h3>
                <p class="medio-texto">Impulso provincial del rugby con la organización de torneos oficiales en Úbeda.</p>
                <a href="https://9laloma.tv/noticias/2025/05/19/atlantes-ubeda-rugby-club-impulsa-el-rugby-en-la-provincia-con-la-copa-tierras-de-jaen/" target="_blank" rel="noopener noreferrer" class="btn-medio"><i class="fa-solid fa-book-open"></i> Leer Noticia</a>
            </div>
            <div class="medio-card" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-radius: 12px; padding: 30px 24px;">
                <div class="medio-icon" style="color: var(--rojo-pasion); font-size: 2.2rem; margin-bottom: 16px;"><i class="fa-brands fa-youtube"></i></div>
                <h3 class="medio-titulo">Reportaje en Vídeo</h3>
                <p class="medio-texto">Vive desde dentro el ambiente, los placajes y el tercer tiempo del rugby en Úbeda.</p>
                <a href="https://www.youtube.com/watch?v=1osyMtD7kTQ" target="_blank" rel="noopener noreferrer" class="btn-medio"><i class="fa-brands fa-youtube"></i> Ver Vídeo</a>
            </div>
        </div>
    </section>

    {{-- BANNER DE COOKIES --}}
    <div id="cookie-banner" class="cookie-banner">
        <p>Esta página web utiliza cookies técnicas para garantizar su navegación y mejorar su experiencia. Si continúa navegando, consideramos que acepta su uso conforme a nuestra <a href="{{ route('cookies') }}" style="color: var(--rojo-pasion); text-decoration: underline;">política de cookies</a>.</p>
        <button id="btn-aceptar-cookies" class="btn-cookie">ACEPTAR</button>
    </div>

@endsection

@section('scripts')
<script>
    // Gestión del banner de cookies
    const cookieBanner = document.getElementById('cookie-banner');
    const btnCookies = document.getElementById('btn-aceptar-cookies');
    if (cookieBanner && !localStorage.getItem('cookiesAceptadas')) {
        cookieBanner.style.display = 'flex';
    }
    if (btnCookies) {
        btnCookies.addEventListener('click', () => {
            if (cookieBanner) cookieBanner.style.display = 'none';
            localStorage.setItem('cookiesAceptadas', 'true');
        });
    }

    // Scroll Reveal suave
    function reveal() {
        const reveals = document.querySelectorAll(".reveal");
        for (let i = 0; i < reveals.length; i++) {
            const windowHeight = window.innerHeight;
            const elementTop = reveals[i].getBoundingClientRect().top;
            if (elementTop < windowHeight - 80) {
                reveals[i].classList.add("active");
            }
        }
    }
    window.addEventListener("scroll", reveal);
    reveal();
</script>
@endsection
