@extends('layouts.app')

@section('title', 'Escuela de Rugby en Úbeda | Cantera Atlantes')

@section('seo')
    <meta name="description" content="Escuela de Rugby del Úbeda Atlantes. Formamos a niños y jóvenes en los valores del respeto, disciplina y equipo. Entrenamientos Lunes Campo F4 y Miércoles Campo F5. ¡Ven a probar gratis!">
    <meta name="keywords" content="escuela rugby úbeda, deporte niños úbeda, actividades extraescolares úbeda, rugby infantil jaén">
@endsection

@section('content')
    <section class="hero" style="--bg-img: url('{{ asset('images/escuela-hero.jpg') }}'); min-height: 46vh;">
        <h1 style="text-transform: uppercase; font-size: clamp(2.4rem, 5vw, 3.8rem);">Nuestra Escuela</h1>
        <p>Formando a los Atlantes del mañana a través del respeto y el juego.</p>
    </section>

    <div style="max-width: 1100px; margin: 0 auto; padding: 60px 20px;">

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; align-items: center; margin-bottom: 70px;">
            <div>
                <span style="color: var(--rojo-pasion); font-family: 'Oswald', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
                    CANTERA Y VALORES
                </span>
                <h2 style="font-family: 'Oswald', sans-serif; color: var(--texto-principal); font-size: 2.2rem; margin: 8px 0 20px;">
                    MÁS QUE UN DEPORTE, <span style="color: var(--rojo-pasion);">UNA ESCUELA DE VIDA</span>
                </h2>
                <p style="color: var(--texto-secundario); line-height: 1.7;">
                    En la escuela del Úbeda Atlantes no solo enseñamos a pasar un balón. Nuestro objetivo principal es transmitir los valores intrínsecos del rugby:
                </p>
                <ul style="list-style: none; padding: 0; margin-top: 20px; color: var(--texto-secundario);">
                    <li style="margin-bottom: 12px;"><i class="fa-solid fa-check-circle" style="color: var(--rojo-pasion); margin-right: 8px;"></i> <strong style="color: var(--texto-principal);">Respeto:</strong> Al árbitro, al compañero y al rival.</li>
                    <li style="margin-bottom: 12px;"><i class="fa-solid fa-check-circle" style="color: var(--rojo-pasion); margin-right: 8px;"></i> <strong style="color: var(--texto-principal);">Disciplina:</strong> Compromiso con el equipo y el entrenamiento.</li>
                    <li style="margin-bottom: 12px;"><i class="fa-solid fa-check-circle" style="color: var(--rojo-pasion); margin-right: 8px;"></i> <strong style="color: var(--texto-principal);">Pasión:</strong> Disfrutar de cada minuto en el césped.</li>
                </ul>
            </div>
            <div style="border-radius: 14px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,0.22); border: 1px solid var(--borde-color);">
                <img src="{{ asset('images/valores-rugby.jpg') }}" alt="Niños jugando rugby" style="width: 100%; display: block;">
            </div>
        </div>

        <h2 style="font-family: 'Oswald', sans-serif; text-align: center; margin-bottom: 36px; color: var(--texto-principal); font-size: 2rem;">¿QUIÉN PUEDE UNIRSE?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px; margin-bottom: 60px;">
            <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); padding: 30px 24px; border-radius: 12px; text-align: center; border-bottom: 4px solid #08d7ea;">
                <h3 style="color: #08d7ea; margin-top: 0;">SUB-12</h3>
                <p style="font-size: 0.95rem; color: var(--texto-secundario); margin-bottom: 0;">Introducción al juego, psicomotricidad y mucha diversión.</p>
            </div>
            <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); padding: 30px 24px; border-radius: 12px; text-align: center; border-bottom: 4px solid var(--rojo-pasion);">
                <h3 style="color: var(--rojo-pasion); margin-top: 0;">SUB-14 / SUB-16</h3>
                <p style="font-size: 0.95rem; color: var(--texto-secundario); margin-bottom: 0;">Desarrollo técnico, táctica básica y espíritu de equipo.</p>
            </div>
            <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); padding: 30px 24px; border-radius: 12px; text-align: center; border-bottom: 4px solid var(--accent-gold);">
                <h3 class="text-gold" style="margin-top: 0;">SUB-18</h3>
                <p style="font-size: 0.95rem; color: var(--texto-secundario); margin-bottom: 0;">Preparación competitiva y transición al equipo senior.</p>
            </div>
        </div>

        {{-- HORARIOS Y UBICACIÓN --}}
        <div style="background: var(--bg-secundario); border: 1px solid var(--borde-color); border-left: 4px solid var(--rojo-pasion); border-radius: 12px; padding: 28px; margin-bottom: 50px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <h3 style="margin: 0 0 8px; color: var(--texto-principal); font-family: 'Oswald', sans-serif;">
                    <i class="fa-regular fa-clock" style="color: var(--rojo-pasion); margin-right: 8px;"></i> HORARIOS Y SEDE DE LA ESCUELA
                </h3>
                <p style="margin: 0; color: var(--texto-secundario); font-size: 0.95rem;">
                    <strong style="color: var(--texto-principal);">Lunes (Campo F4) y Miércoles (Campo F5)</strong> · 19:00 - 21:00 h<br>
                    Polideportivo Municipal Antonio Cruz Sánchez, Úbeda (Jaén)
                </p>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=Polideportivo+Municipal+Antonio+Cruz+Sanchez+Ubeda" target="_blank" rel="noopener noreferrer" class="btn-map">
                <i class="fa-solid fa-map-location-dot" style="color: var(--rojo-pasion);"></i> CÓMO LLEGAR EN GOOGLE MAPS
            </a>
        </div>

        <div style="background: linear-gradient(135deg, var(--rojo-pasion), var(--rojo-hover)); padding: 42px 28px; border-radius: 14px; text-align: center; color: #FFFFFF; box-shadow: 0 12px 30px var(--rojo-brillo);">
            <h2 style="font-family: 'Oswald', sans-serif; margin: 0 0 12px; color: #FFFFFF;">¿TU HIJO/A QUIERE PROBAR?</h2>
            <p style="margin: 0 auto 26px; max-width: 600px; color: rgba(255,255,255,0.92);">
                Los primeros entrenamientos son totalmente <strong>GRATIS</strong>. Solo necesita ropa deportiva cómoda y ganas de pasarlo bien.
            </p>
            <a href="{{ route('contacto', ['equipo' => 'escuela']) }}" style="background: #FFFFFF; color: var(--rojo-pasion); padding: 14px 32px; text-decoration: none; border-radius: 50px; font-weight: 700; font-family: 'Oswald', sans-serif; letter-spacing: 1px; display: inline-block;">
                ¡SOLICITAR INFORMACIÓN! <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
            </a>
        </div>

    </div>
@endsection
