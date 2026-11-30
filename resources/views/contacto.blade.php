@extends('layouts.app')

@section('title', '¡Apúntate! | Úbeda Atlantes Rugby')

@section('seo')
    <meta name="description" content="Únete al Úbeda Atlantes Rugby Club. Rellena el formulario y ven a probar gratis sin compromiso. Equipos masculino, femenino Cariátides, escuela y patrocinios.">
    <meta name="keywords" content="apuntarse rugby Úbeda, contacto Atlantes rugby, jugar rugby Jaén, entrenamientos rugby">
    <meta name="author" content="Club de Rugby Úbeda Atlantes">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="¡Apúntate al Equipo! | Úbeda Atlantes">
    <meta property="og:description" content="El primer paso es el más difícil. El resto lo hacemos en equipo. Ven a probar el rugby en Úbeda sin compromiso.">
    <meta property="og:image" content="{{ asset('images/principal.jpg') }}">
    <meta property="og:url" content="{{ route('contacto') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="¡Apúntate al Equipo! | Úbeda Atlantes">
    <meta name="twitter:description" content="Ven a probar el rugby en Úbeda sin compromiso. No necesitas experiencia.">
    <meta name="twitter:image" content="{{ asset('images/principal.jpg') }}">

    <link rel="canonical" href="{{ route('contacto') }}">
@endsection

@section('content')
    <section class="hero" style="--bg-img: url('{{ asset('images/principal.jpg') }}'); min-height: 42vh;">
        <h1 style="text-transform: uppercase; font-size: clamp(2.4rem, 5vw, 3.6rem);">SALTAR AL CAMPO</h1>
        <p>El primer paso es el más difícil. El resto lo hacemos en equipo.</p>
    </section>

    <section class="reclutamiento-section" style="padding: 60px 20px 80px; position: relative;">
        <img src="{{ asset('images/logo.png') }}" alt="Escudo de fondo" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.03; width: 60%; max-width: 500px; z-index: 1; pointer-events: none;">

        <div style="max-width: 680px; margin: 0 auto; background: var(--bg-secundario); border: 1px solid var(--borde-color); padding: 40px 32px; border-radius: 14px; box-shadow: 0 12px 32px rgba(0,0,0,0.22); position: relative; z-index: 2;">
            <span style="display: block; text-align: center; color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 6px;">
                CAPTACIÓN Y CONTACTO
            </span>
            <h2 style="text-align: center; margin: 0 0 10px; color: var(--texto-principal); font-family: 'Oswald', sans-serif; font-size: 2.1rem;">ÚNETE AL EQUIPO</h2>
            <p style="text-align: center; margin-bottom: 28px; color: var(--texto-secundario); font-size: 0.95rem;">
                Déjanos tus datos y el cuerpo técnico te escribirá por WhatsApp para que vengas a probar gratis.
            </p>

            @if(session('success'))
            <div style="background: #16A34A; color: #FFFFFF; padding: 15px 18px; border-radius: 8px; margin-bottom: 24px; text-align: center; font-weight: 600;">
                <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contacto.store') }}" method="POST">
                @csrf
                {{-- Campos antispam ocultos --}}
                <input type="hidden" name="_time" value="{{ \Illuminate\Support\Facades\Crypt::encryptString(now()->timestamp) }}">
                <input type="text" name="website" value="" style="display:none !important;" tabindex="-1" autocomplete="off" aria-hidden="true">

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; color: var(--texto-principal);">NOMBRE Y APELLIDOS *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Tu nombre completo" class="form-control-club">
                    @error('name') <span style="color: var(--rojo-pasion); font-size: 0.85rem; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 22px; flex-wrap: wrap;">
                    <div style="flex: 2; min-width: 200px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; color: var(--texto-principal);">TELÉFONO (WHATSAPP) *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="600 000 000" class="form-control-club">
                        @error('phone') <span style="color: var(--rojo-pasion); font-size: 0.85rem; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
                    </div>
                    <div style="flex: 1; min-width: 110px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; color: var(--texto-principal);">EDAD</label>
                        <input type="number" name="age" value="{{ old('age') }}" placeholder="Ej: 22" min="5" max="99" class="form-control-club">
                        @error('age') <span style="color: var(--rojo-pasion); font-size: 0.85rem; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Selector Visual de Equipo / Interés --}}
                <div style="margin-bottom: 22px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; color: var(--texto-principal);">¿EN QUÉ ESTÁS INTERESADO/A?</label>
                    <input type="hidden" name="team_interest" id="team_interest_input" value="{{ old('team_interest', 'No lo sé / Otro') }}">

                    <div class="team-select-grid" id="team-select-grid">
                        <div class="team-select-card" data-value="Senior Masculino" data-param="senior" tabindex="0" role="button">
                            <i class="fa-solid fa-shield-halved"></i>
                            <strong>Senior Masculino</strong>
                            <span>Atlantes (+18 años)</span>
                        </div>
                        <div class="team-select-card" data-value="Senior Femenino" data-param="femenino" tabindex="0" role="button">
                            <i class="fa-solid fa-venus"></i>
                            <strong>Senior Femenino</strong>
                            <span>Cariátides (+18 años)</span>
                        </div>
                        <div class="team-select-card" data-value="Categorías Inferiores" data-param="escuela" tabindex="0" role="button">
                            <i class="fa-solid fa-children"></i>
                            <strong>Escuela</strong>
                            <span>Cantera Sub-12 a Sub-18</span>
                        </div>
                        <div class="team-select-card" data-value="Patrocinio / Empresa" data-param="patrocinador" tabindex="0" role="button">
                            <i class="fa-solid fa-handshake"></i>
                            <strong>Patrocinio / Empresa</strong>
                            <span>Colabora con el club</span>
                        </div>
                        <div class="team-select-card" data-value="No lo sé / Otro" data-param="otro" tabindex="0" role="button">
                            <i class="fa-solid fa-circle-question"></i>
                            <strong>No lo sé aún</strong>
                            <span>Quiero probar / Info</span>
                        </div>
                    </div>
                    @error('team_interest') <span style="color: var(--rojo-pasion); font-size: 0.85rem; display: block; margin-top: 5px;">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="has_experience" id="exp" {{ old('has_experience') ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer; accent-color: var(--rojo-pasion);">
                    <label for="exp" style="cursor: pointer; color: var(--texto-principal); font-size: 0.95rem;">Ya he jugado al rugby antes</label>
                </div>

                <div style="margin-bottom: 28px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; color: var(--texto-principal);">¿ALGO QUE DEBAMOS SABER?</label>
                    <textarea name="message" rows="3" placeholder="Ej: Nunca he jugado pero hago deporte, o represento a una empresa interesada en patrocinar..." class="form-control-club" style="resize: vertical;">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-hero-primary" style="width: 100%; justify-content: center; padding: 15px; font-size: 1.15rem; cursor: pointer;">
                    ENVIAR SOLICITUD <i class="fa-solid fa-paper-plane"></i>
                </button>

                <a href="https://wa.me/34652027784?text=%C2%A1Hola!%20Quiero%20informaci%C3%B3n%20sobre%20el%20%C3%9Abeda%20Atlantes%20Rugby%20Club%20%F0%9F%8F%89"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-whatsapp-alt">
                    <i class="fa-brands fa-whatsapp" style="font-size: 1.25rem;"></i> ABRIR CHAT DIRECTO EN WHATSAPP
                </a>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    (function() {
        const cards = document.querySelectorAll('#team-select-grid .team-select-card');
        const hiddenInput = document.getElementById('team_interest_input');
        if (!cards.length || !hiddenInput) return;

        function selectByValue(val) {
            let matched = false;
            cards.forEach(card => {
                if (card.dataset.value === val) {
                    card.classList.add('selected');
                    hiddenInput.value = val;
                    matched = true;
                } else {
                    card.classList.remove('selected');
                }
            });
            return matched;
        }

        // 1. Preselección por parámetro ?equipo= si no hay un old() previo distinto
        const params = new URLSearchParams(window.location.search);
        const equipoParam = (params.get('equipo') || '').toLowerCase();
        const paramMap = {
            'senior': 'Senior Masculino',
            'masculino': 'Senior Masculino',
            'femenino': 'Senior Femenino',
            'cariatides': 'Senior Femenino',
            'escuela': 'Categorías Inferiores',
            'cantera': 'Categorías Inferiores',
            'patrocinador': 'Patrocinio / Empresa',
            'patrocinio': 'Patrocinio / Empresa',
            'empresa': 'Patrocinio / Empresa'
        };

        const hasOld = @json((bool) old('team_interest'));
        if (!hasOld && equipoParam && paramMap[equipoParam]) {
            selectByValue(paramMap[equipoParam]);
        } else {
            if (!selectByValue(hiddenInput.value)) {
                selectByValue('No lo sé / Otro');
            }
        }

        // 2. Click y teclado en tarjetas
        cards.forEach(card => {
            const activate = () => selectByValue(card.dataset.value);
            card.addEventListener('click', activate);
            card.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    activate();
                }
            });
        });
    })();
</script>
@endsection
