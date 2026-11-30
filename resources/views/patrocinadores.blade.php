@extends('layouts.app')

@section('title', 'Patrocinadores | Úbeda Atlantes Rugby')

@section('seo')
    <meta name="description" content="Únete a la familia del Úbeda Atlantes como patrocinador. Visibilidad en equipaciones, Polideportivo Municipal, Copa Tierras de Jaén y Rugby Fest.">
    <meta name="keywords" content="patrocinar rugby, sponsors Atlantes Úbeda, empresas Úbeda, publicidad rugby Jaén">
    <meta name="author" content="Club de Rugby Úbeda Atlantes">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="Nuestros Patrocinadores | Úbeda Atlantes">
    <meta property="og:description" content="Las empresas y negocios locales que empujan con nosotros en cada melé. Descubre cómo patrocinar al club.">
    <meta property="og:image" content="{{ asset('images/principal.jpg') }}">
    <meta property="og:url" content="{{ route('patrocinadores') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Nuestros Patrocinadores | Úbeda Atlantes">
    <meta name="twitter:description" content="Las empresas y negocios locales que empujan con nosotros en cada melé. Descubre cómo patrocinar al club.">
    <meta name="twitter:image" content="{{ asset('images/principal.jpg') }}">

    <link rel="canonical" href="{{ route('patrocinadores') }}">
@endsection

@section('content')
    <section class="hero" style="--bg-img: url('{{ asset('images/principal.jpg') }}'); min-height: 42vh;">
        <h1 style="text-transform: uppercase; font-size: clamp(2.4rem, 5vw, 3.6rem);">Nuestros Patrocinadores</h1>
        <p>Las empresas y negocios locales que empujan con nosotros en cada melé.</p>
    </section>

    <section style="max-width: 1080px; margin: 60px auto; padding: 0 20px;">

        <div style="text-align: center; margin-bottom: 65px; background: var(--bg-secundario); padding: 40px 30px; border-radius: 14px; border: 1px solid var(--borde-color); border-top: 4px solid var(--accent-gold);">
            <span style="color: var(--accent-gold); font-family: 'Oswald', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                ALIANZA EMPRESARIAL · LA LOMA
            </span>
            <h2 style="color: var(--texto-principal); font-family: 'Oswald', sans-serif; margin: 8px 0 16px; font-size: 2rem;">MUCHO MÁS QUE UN LOGO EN UNA CAMISETA</h2>
            <p style="font-size: 1.05rem; line-height: 1.75; color: var(--texto-secundario); max-width: 800px; margin: 0 auto 24px;">
                El Úbeda Atlantes no es solo un club deportivo, es un motor social en Úbeda y la comarca de La Loma. Apoyar a nuestros equipos Senior Masculino, Cariátides Femenino y Escuela significa asociar tu marca a los valores del rugby: <strong style="color: var(--texto-principal);">respeto, esfuerzo, trabajo en equipo y nobleza</strong>.
            </p>
            <a href="#patrocinar" class="btn-hero-primary" style="padding: 12px 28px; font-size: 1rem;">
                <i class="fa-solid fa-handshake"></i> PATROCINAR AL CLUB
            </a>
        </div>

        {{-- MURO VIP JERARQUIZADO DE PATROCINADORES --}}
        @php
            $oro = $sponsors->where('nivel', 'Oro')->sortBy('orden');
            $plata = $sponsors->where('nivel', 'Plata')->sortBy('orden');
            $bronce = $sponsors->where('nivel', 'Bronce')->sortBy('orden');
            $colaboradores = $sponsors->whereNotIn('nivel', ['Oro', 'Plata', 'Bronce'])->sortBy('orden');
        @endphp

        @if($sponsors->count() > 0)

            @if($oro->count() > 0)
                <div style="margin-bottom: 65px;">
                    <h2 class="text-gold" style="text-align: center; border-bottom: 2px solid var(--accent-gold); padding-bottom: 10px; margin-bottom: 36px; font-family: 'Oswald', sans-serif;">
                        <i class="fa-solid fa-crown"></i> PATROCINADORES ORO
                    </h2>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;">
                        @foreach($oro as $sponsor)
                            <div style="background: #FFFFFF; padding: 28px; border-radius: 12px; text-align: center; width: 310px; box-shadow: 0 10px 25px rgba(200, 155, 60, 0.16); border: 2px solid var(--accent-gold); transition: transform 0.3s ease;">
                                <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} style="display: block; text-decoration: none;">
                                    <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-width: 100%; height: 130px; object-fit: contain; margin-bottom: 14px;">
                                    <h3 style="margin: 0; color: #181A1D; font-size: 1.25rem;">{{ $sponsor->nombre }}</h3>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($plata->count() > 0)
                <div style="margin-bottom: 65px;">
                    <h2 style="text-align: center; color: var(--texto-principal); border-bottom: 2px solid var(--borde-highlight); padding-bottom: 10px; margin-bottom: 36px; font-family: 'Oswald', sans-serif;">
                        PATROCINADORES PLATA
                    </h2>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 24px;">
                        @foreach($plata as $sponsor)
                            <div style="background: #FFFFFF; padding: 24px; border-radius: 10px; text-align: center; width: 245px; box-shadow: 0 6px 18px rgba(0,0,0,0.12); border: 1px solid #D5D8DC; border-bottom: 4px solid #95A5A6;">
                                <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} style="display: block; text-decoration: none;">
                                    <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-width: 100%; height: 95px; object-fit: contain; margin-bottom: 12px;">
                                    <h4 style="margin: 0; color: #181A1D; font-size: 1.05rem;">{{ $sponsor->nombre }}</h4>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($bronce->count() > 0)
                <div style="margin-bottom: 65px;">
                    <h2 style="text-align: center; color: #CD7F32; border-bottom: 2px solid #CD7F32; padding-bottom: 10px; margin-bottom: 36px; font-family: 'Oswald', sans-serif;">
                        PATROCINADORES BRONCE
                    </h2>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                        @foreach($bronce as $sponsor)
                            <div style="background: #FFFFFF; padding: 20px; border-radius: 10px; text-align: center; width: 200px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid #EAEAEA; border-bottom: 3px solid #CD7F32;">
                                <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} style="display: block; text-decoration: none;">
                                    <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-width: 100%; height: 78px; object-fit: contain; margin-bottom: 10px;">
                                    <h4 style="margin: 0; color: #181A1D; font-size: 0.98rem;">{{ $sponsor->nombre }}</h4>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($colaboradores->count() > 0)
                <div style="margin-bottom: 65px;">
                    <h2 style="text-align: center; color: var(--texto-secundario); border-bottom: 1px solid var(--borde-color); padding-bottom: 10px; margin-bottom: 36px; font-family: 'Oswald', sans-serif;">
                        COLABORADORES INSTITUCIONALES Y ENTIDADES
                    </h2>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 16px;">
                        @foreach($colaboradores as $sponsor)
                            <div style="background: #FFFFFF; padding: 15px; border-radius: 8px; text-align: center; width: 155px; border: 1px solid #E2DDD2;">
                                <a href="{{ $sponsor->enlace ?? '#' }}" {{ $sponsor->enlace ? 'target="_blank" rel="noopener noreferrer"' : '' }} style="display: block; text-decoration: none;">
                                    <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo {{ $sponsor->nombre }}" style="max-width: 100%; height: 58px; object-fit: contain; margin-bottom: 8px;">
                                    <h5 style="margin: 0; color: #4A4F55; font-size: 0.85rem;">{{ $sponsor->nombre }}</h5>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div style="text-align: center; padding: 40px; border: 2px dashed var(--borde-color); border-radius: 12px; margin-bottom: 60px; background: var(--bg-secundario);">
                <i class="fa-solid fa-store" style="font-size: 3rem; color: var(--texto-secundario); margin-bottom: 15px;"></i>
                <h3 style="color: var(--texto-principal);">Espacio Disponible</h3>
                <p style="color: var(--texto-secundario);">Estamos cerrando los acuerdos de esta temporada. ¡Sé el primero en aparecer aquí!</p>
            </div>
        @endif

        {{-- FORMULARIO INTEGRADO DE CAPTACIÓN PARA EMPRESAS PATROCINADORAS --}}
        <div id="patrocinar" style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-top: 4px solid var(--rojo-pasion); border-radius: 16px; padding: 44px 32px; box-shadow: 0 12px 32px rgba(0,0,0,0.18);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; align-items: start;">
                <div>
                    <span style="color: var(--accent-gold); font-family: 'Oswald', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                        DOSSIER DE PATROCINIO
                    </span>
                    <h2 style="color: var(--texto-principal); font-family: 'Oswald', sans-serif; font-size: 2rem; margin: 8px 0 16px;">
                        PATROCINA AL ÚBEDA ATLANTES — HAZ CRECER TU MARCA CON NOSOTROS
                    </h2>
                    <p style="color: var(--texto-secundario); line-height: 1.7; margin-bottom: 22px;">
                        Con más de 14 años de historia en una ciudad Patrimonio de la Humanidad, ofrecemos visibilidad real y retorno directo para comercios y empresas locales:
                    </p>
                    <ul style="list-style: none; padding: 0; margin: 0 0 24px; color: var(--texto-principal); font-size: 0.95rem;">
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-shirt" style="color: var(--rojo-pasion); margin-top: 4px;"></i>
                            <span><strong>Equipaciones oficiales:</strong> Tu logotipo en camisetas de juego, calentamiento y ropa de viaje por toda Andalucía.</span>
                        </li>
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-flag" style="color: var(--rojo-pasion); margin-top: 4px;"></i>
                            <span><strong>Polideportivo Municipal:</strong> Cartelería y presencia de marca en cada partido oficial en casa.</span>
                        </li>
                        <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-bullhorn" style="color: var(--rojo-pasion); margin-top: 4px;"></i>
                            <span><strong>Redes sociales y web:</strong> Menciones continuas, mención en crónicas y enlace directo desde nuestra web oficial.</span>
                        </li>
                        <li style="margin-bottom: 0; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-trophy" style="color: var(--accent-gold); margin-top: 4px;"></i>
                            <span><strong>Eventos propios:</strong> Patrocinio destacado en la <strong>Copa Tierras de Jaén</strong> y el <strong>Rugby Fest</strong>.</span>
                        </li>
                    </ul>
                </div>

                <div>
                    @if(session('success'))
                        <div style="background: #16A34A; color: #FFFFFF; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contacto.store') }}" method="POST" id="sponsor-contact-form">
                        @csrf
                        <input type="hidden" name="_time" value="{{ \Illuminate\Support\Facades\Crypt::encryptString(now()->timestamp) }}">
                        <input type="text" name="website" value="" style="display:none !important;" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input type="hidden" name="team_interest" value="Patrocinio / Empresa">

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 0.85rem; color: var(--texto-principal);">EMPRESA / MARCA *</label>
                            <input type="text" id="sponsor_company" required placeholder="Nombre de tu empresa o negocio" class="form-control-club">
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 0.85rem; color: var(--texto-principal);">PERSONA DE CONTACTO *</label>
                            <input type="text" name="name" id="sponsor_person" value="{{ old('name') }}" required placeholder="Tu nombre y apellidos" class="form-control-club">
                            @error('name') <span style="color: var(--rojo-pasion); font-size: 0.85rem; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 16px;">
                            <div>
                                <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 0.85rem; color: var(--texto-principal);">TELÉFONO / WHATSAPP *</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="600 000 000" class="form-control-club">
                                @error('phone') <span style="color: var(--rojo-pasion); font-size: 0.85rem; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 0.85rem; color: var(--texto-principal);">EMAIL *</label>
                                <input type="email" id="sponsor_email" required placeholder="empresa@ejemplo.com" class="form-control-club">
                            </div>
                        </div>

                        <div style="margin-bottom: 22px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 0.85rem; color: var(--texto-principal);">MENSAJE / TIPO DE COLABORACIÓN</label>
                            <textarea name="message" id="sponsor_message" rows="3" placeholder="Ej: Nos interesa patrocinio Oro/Plata, equipaciones o eventos..." class="form-control-club" style="resize: vertical;">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn-hero-primary" style="width: 100%; justify-content: center; padding: 14px; font-size: 1.1rem; cursor: pointer;">
                            SOLICITAR DOSSIER DE PATROCINIO <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    (function() {
        const form = document.getElementById('sponsor-contact-form');
        if (!form) return;

        form.addEventListener('submit', function() {
            const company = document.getElementById('sponsor_company')?.value.trim() || '';
            const person = document.getElementById('sponsor_person');
            const email = document.getElementById('sponsor_email')?.value.trim() || '';
            const msg = document.getElementById('sponsor_message');

            if (person && company && !person.value.includes(company)) {
                person.value = person.value.trim() + ' (' + company + ')';
            }
            if (msg) {
                const header = `[Empresa: ${company} | Email: ${email}]`;
                if (!msg.value.startsWith('[Empresa:')) {
                    msg.value = header + (msg.value.trim() ? '\n' + msg.value.trim() : '');
                }
            }
        });
    })();
</script>
@endsection
