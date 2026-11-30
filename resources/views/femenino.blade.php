@extends('layouts.app')

@section('title', 'Cariátides - Equipo Femenino | Úbeda Atlantes Rugby')

@section('seo')
    <meta name="description" content="Únete a las Cariátides, el equipo de rugby femenino del Úbeda Atlantes. Buscamos jugadoras con o sin experiencia en Úbeda y la comarca de La Loma.">
    <meta name="keywords" content="rugby femenino Úbeda, equipo femenino Jaén, deporte femenino Úbeda, Cariátides rugby, jugar rugby femenino">
    <meta name="author" content="Club de Rugby Úbeda Atlantes">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="Cariátides - Equipo Femenino | Úbeda Atlantes">
    <meta property="og:description" content="Si ellos sostienen el mundo, nosotras sostenemos el templo. Únete al corazón del rugby femenino en La Loma.">
    <meta property="og:image" content="{{ asset('images/fondo-femenino-desktop.jpg') }}">
    <meta property="og:url" content="{{ url('femenino') }}">
    <meta property="og:type" content="article">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Cariátides - Equipo Femenino | Úbeda Atlantes">
    <meta name="twitter:description" content="Si ellos sostienen el mundo, nosotras sostenemos el templo. Únete al corazón del rugby femenino en La Loma.">
    <meta name="twitter:image" content="{{ asset('images/fondo-femenino-desktop.jpg') }}">

    <link rel="canonical" href="{{ url('femenino') }}">
@endsection

@section('styles')
<style>
    @media (max-width: 768px) {
        .hero {
            background-image: url('{{ asset('images/fondo-femenino-movil.jpg') }}') !important;
            background-position: center bottom !important;
            background-size: cover !important;
            background-attachment: scroll !important;
        }
    }
</style>
@endsection

@section('content')
    <section class="hero" style="--bg-img: url('{{ asset('images/fondo-femenino-desktop.jpg') }}'); min-height: 52vh;">
        <h1 style="text-transform: uppercase; font-size: clamp(2.4rem, 5vw, 4rem);">CARIÁTIDES</h1>
        <p>Equipo Senior Femenino · Úbeda Atlantes Rugby Club</p>
    </section>

    <section style="max-width: 1040px; margin: 60px auto; padding: 0 20px; line-height: 1.8; font-size: 1.05rem; color: var(--texto-principal);">

        <div style="max-width: 820px; margin: 0 auto;">
            <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                SECCIÓN FEMENINA
            </span>
            <h2 style="color: var(--texto-principal); margin: 8px 0 20px; font-family: 'Oswald', sans-serif; font-size: clamp(1.8rem, 3.5vw, 2.4rem);">
                SI ELLOS SOSTIENEN EL MUNDO, <span style="color: var(--rojo-pasion);">NOSOTRAS SOSTENEMOS EL TEMPLO</span>
            </h2>
            <p style="color: var(--texto-secundario);">
                Al igual que los Atlantes soportan el peso en las fachadas de los palacios de Úbeda, las <strong style="color: var(--texto-principal);">Cariátides</strong> son las columnas femeninas que mantienen en pie la historia y el espíritu de los templos antiguos. No podíamos tener un nombre mejor para nuestro equipo senior femenino.
            </p>
            <p style="color: var(--texto-secundario);">
                El rugby no entiende de géneros, entiende de actitud. Las Cariátides somos más que un equipo: somos una familia que se apoya dentro y fuera del campo. Da igual si eres alta o baja, rápida o fuerte, o si nunca has tocado un balón ovalado. En nuestra melé hay un sitio exacto para tu complexión y tu carácter.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 22px; margin: 45px 0;">
            <div>
                <img src="{{ asset('images/cariatides_1.jpg') }}" alt="Equipo Femenino Atlantes - Cariátides" style="width: 100%; height: 340px; object-fit: cover; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.22); border: 2px solid var(--rojo-pasion);">
            </div>
            <div>
                <img src="{{ asset('images/cariatides_2.jpg') }}" alt="Acción de juego equipo femenino" style="width: 100%; height: 340px; object-fit: cover; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.22); border: 2px solid var(--rojo-pasion);">
            </div>
            <div>
                <img src="{{ asset('images/cariatides_3.jpg') }}" alt="Celebración equipo femenino" style="width: 100%; height: 340px; object-fit: cover; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.22); border: 2px solid var(--rojo-pasion);">
            </div>
        </div>

        <div style="max-width: 820px; margin: 0 auto;">
            <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-left: 4px solid var(--rojo-pasion); padding: 30px; border-radius: 12px; margin: 40px 0;">
                <h3 style="margin-top: 0; margin-bottom: 16px; color: var(--texto-principal); font-family: 'Oswald', sans-serif; font-size: 1.45rem;">
                    <i class="fa-solid fa-calendar-check" style="color: var(--rojo-pasion); margin-right: 8px;"></i> VEN A PROBAR GRATIS SIN COMPROMISO
                </h3>
                <p style="margin-bottom: 10px; color: var(--texto-secundario);">
                    <strong style="color: var(--texto-principal);">Lugar:</strong> Polideportivo Municipal Antonio Cruz Sánchez (Úbeda)
                </p>
                <p style="margin-bottom: 10px; color: var(--texto-secundario);">
                    <strong style="color: var(--texto-principal);">Horarios de entrenamiento:</strong> Lunes (Campo F4) y Miércoles (Campo F5) · 19:00 - 21:00 h
                </p>
                <p style="margin-bottom: 18px; color: var(--texto-secundario);">
                    <strong style="color: var(--texto-principal);">Material necesario:</strong> Ropa deportiva cómoda y unas zapatillas. Nosotras ponemos el balón, la paciencia para enseñarte desde cero y el Tercer Tiempo.
                </p>
                <a href="https://www.google.com/maps/search/?api=1&query=Polideportivo+Municipal+Antonio+Cruz+Sanchez+Ubeda" target="_blank" rel="noopener noreferrer" class="btn-map">
                    <i class="fa-solid fa-map-location-dot" style="color: var(--rojo-pasion);"></i> CÓMO LLEGAR EN GOOGLE MAPS
                </a>
            </div>

            <p style="color: var(--texto-secundario);">
                Estamos construyendo algo grande en la provincia de Jaén y queremos que formes parte de ello. Solo necesitas venir a probar un día para entender por qué este deporte engancha para toda la vida.
            </p>

            <div style="text-align: center; margin: 50px 0 30px;">
                <a href="{{ route('contacto', ['equipo' => 'femenino']) }}" class="btn-hero-primary">
                    QUIERO SER CARIÁTIDE <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
