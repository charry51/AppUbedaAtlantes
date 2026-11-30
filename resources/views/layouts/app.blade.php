<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Club de Rugby Úbeda Atlantes | Pasión, Valores y Rugby en Jaén')</title>

    @hasSection('seo')
        @yield('seo')
    @endif
    @sectionMissing('seo')
        <meta name="description" content="Club de Rugby Úbeda Atlantes. Pasión, valores y rugby en Úbeda (Jaén). Equipos Senior Masculino, Cariátides Senior Femenino y Escuela de Rugby. ¡Únete a nuestra melé!">
        <meta name="keywords" content="rugby Úbeda, rugby Jaén, club rugby Atlantes, Cariátides rugby femenino, escuela rugby Úbeda, melé, tercer tiempo, deporte Úbeda">
        <meta name="author" content="Club de Rugby Úbeda Atlantes">
        <meta name="robots" content="index, follow">

        <!-- Open Graph / Facebook / WhatsApp -->
        <meta property="og:type" content="website">
        <meta property="og:locale" content="es_ES">
        <meta property="og:site_name" content="Club de Rugby Úbeda Atlantes">
        <meta property="og:title" content="Club de Rugby Úbeda Atlantes | Pasión, Valores y Rugby en Jaén">
        <meta property="og:description" content="Ven a jugar al rugby en Úbeda. Equipos masculino, femenino y categorías inferiores. Sangre, sudor y respeto.">
        <meta property="og:image" content="{{ asset('images/principal.jpg') }}">
        <meta property="og:url" content="{{ url()->current() }}">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Club de Rugby Úbeda Atlantes | Pasión, Valores y Rugby en Jaén">
        <meta name="twitter:description" content="Ven a jugar al rugby en Úbeda. Equipos masculino, femenino y categorías inferiores. Sangre, sudor y respeto.">
        <meta name="twitter:image" content="{{ asset('images/principal.jpg') }}">

        <link rel="canonical" href="{{ url()->current() }}">
    @endif

    {{-- Datos Estructurados JSON-LD Schema.org para SportsTeam (SEO Local / GEO Úbeda) --}}
    <script type="application/ld+json">
    {
        "{{ '@' }}context": "https://schema.org",
        "{{ '@' }}type": "SportsTeam",
        "name": "Úbeda Atlantes Rugby Club",
        "alternateName": "Club de Rugby Úbeda Atlantes",
        "sport": "Rugby Union",
        "url": "https://ubedarugbyatlantes.com",
        "logo": "{{ asset('images/logo.png') }}",
        "image": "{{ asset('images/principal.jpg') }}",
        "description": "Club de rugby federado en Úbeda (Jaén). Equipos Senior Masculino, Cariátides Senior Femenino y Escuela de Rugby para categorías inferiores.",
        "location": {
            "{{ '@' }}type": "Place",
            "name": "Polideportivo Municipal Antonio Cruz Sánchez",
            "address": {
                "{{ '@' }}type": "PostalAddress",
                "streetAddress": "Complejo Polideportivo Municipal Antonio Cruz Sánchez, Campos F4 / F5",
                "addressLocality": "Úbeda",
                "addressRegion": "Jaén",
                "postalCode": "23400",
                "addressCountry": "ES"
            }
        },
        "telephone": "+34652027784",
        "sameAs": [
            "https://www.instagram.com/rugbyubedaatlantes/",
            "https://www.facebook.com/UbedaAtlantesRugbyClub?locale=es_ES",
            "https://www.youtube.com/@ubedaatlantes"
        ]
    }
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    
    {{-- Tipografías Corporativas Profesionales: Oswald (Titulares), Playfair Display (Editorial) e Inter (Cuerpo) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Oswald:wght@500;600;700&family=Playfair+Display:ital,wght@0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @yield('styles')
</head>

<body>

    {{-- NAVBAR DEPORTIVA PROFESIONAL --}}
    <header>
        <nav class="navbar" id="main-navbar">
            <a href="{{ url('/') }}" class="nav-brand" title="Inicio Úbeda Atlantes">
                <img src="{{ asset('images/logo.png') }}" alt="Escudo Úbeda Atlantes Rugby" class="nav-logo">
                <span class="nav-brand-text">ÚBEDA ATLANTES</span>
            </a>

            <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú de navegación">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="nav-links" id="nav-links">
                <a href="{{ route('historia') }}" class="{{ request()->routeIs('historia') ? 'active' : '' }}">Historia</a>
                <a href="{{ route('femenino') }}" class="{{ request()->routeIs('femenino') ? 'active' : '' }}">Cariátides</a>
                <a href="{{ route('escuela') }}" class="{{ request()->routeIs('escuela') ? 'active' : '' }}">Escuela</a>
                <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a>
                <a href="{{ route('galeria') }}" class="{{ request()->routeIs('galeria') ? 'active' : '' }}">Galería</a>
                <a href="{{ route('contacto') }}" class="btn-nav">PROBAR GRATIS</a>
            </div>

            <div class="nav-actions">
                <button id="btn-tema" class="btn-tema" title="Cambiar modo claro/oscuro" aria-label="Cambiar tema de color">
                    <i class="fa-solid fa-sun" id="icono-tema"></i>
                </button>
            </div>
        </nav>
    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER INSTITUCIONAL --}}
    @sectionMissing('no-footer')
    <footer class="footer-club">
        <div class="footer-container">
            <div class="footer-col footer-col-brand">
                <div class="footer-brand-header">
                    <img src="{{ asset('images/logo.png') }}" alt="Escudo Úbeda Atlantes" class="footer-logo">
                    <div>
                        <h3 class="footer-title">ÚBEDA ATLANTES</h3>
                        <span class="footer-badge">RUGBY CLUB</span>
                    </div>
                </div>
                <p class="footer-desc">
                    Fundado para fomentar los valores del rugby en Úbeda y la comarca de La Loma: respeto, esfuerzo colectivo, honor y el sagrado tercer tiempo.
                </p>
                <div class="social-footer">
                    <a href="https://www.instagram.com/rugbyubedaatlantes/" target="_blank" rel="noopener noreferrer" title="Instagram de Úbeda Atlantes" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.facebook.com/UbedaAtlantesRugbyClub?locale=es_ES" target="_blank" rel="noopener noreferrer" title="Facebook de Úbeda Atlantes" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.youtube.com/@ubedaatlantes" target="_blank" rel="noopener noreferrer" title="Canal oficial de YouTube" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading"><i class="fa-solid fa-location-dot" style="color: var(--rojo-pasion); margin-right: 8px;"></i> SEDE Y ENTRENAMIENTOS</h4>
                <p class="footer-text">
                    <strong>Polideportivo Municipal Antonio Cruz Sánchez</strong><br>
                    Campos de Césped F4 / F5<br>
                    Úbeda (23400), Jaén
                </p>
                <p class="footer-text" style="margin-top: 10px;">
                    <span style="color: var(--texto-principal); font-weight: 600;"><i class="fa-regular fa-clock" style="color: var(--rojo-pasion); margin-right: 6px;"></i> Horarios:</span><br>
                    Lunes (F4) y Miércoles (F5): 19:00 - 21:00 h
                </p>
                <p class="footer-text" style="margin-top: 10px;">
                    <a href="https://www.google.com/maps/search/?api=1&query=Polideportivo+Municipal+Antonio+Cruz+Sanchez+Ubeda" target="_blank" rel="noopener noreferrer" style="color: var(--rojo-pasion); font-weight: 600; text-decoration: none;">
                        <i class="fa-solid fa-map-location-dot" style="margin-right: 5px;"></i> Cómo llegar (Google Maps)
                    </a>
                </p>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading"><i class="fa-solid fa-shield-halved" style="color: var(--rojo-pasion); margin-right: 8px;"></i> SECCIONES DEL CLUB</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('femenino') }}">Senior Femenino (Cariátides)</a></li>
                    <li><a href="{{ route('escuela') }}">Escuela y Base</a></li>
                    <li><a href="{{ route('historia') }}">Nuestra Historia</a></li>
                    <li><a href="{{ route('blog') }}">Crónicas y Noticias</a></li>
                    <li><a href="{{ route('galeria') }}">Galería Fotográfica</a></li>
                    <li><a href="{{ route('patrocinadores') }}">Patrocinadores y Empresas</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading"><i class="fa-solid fa-envelope" style="color: var(--rojo-pasion); margin-right: 8px;"></i> CONTACTO Y LEGAL</h4>
                <p class="footer-text">
                    <strong>Coordinación Deportiva:</strong><br>
                    <a href="tel:652027784" style="color: var(--texto-secundario); text-decoration: none;">
                        <i class="fa-solid fa-phone" style="margin-right: 6px;"></i> 652 02 77 84
                    </a>
                </p>
                <ul class="footer-links" style="margin-top: 15px;">
                    <li><a href="{{ route('contacto') }}">Formulario de Contacto</a></li>
                    <li><a href="{{ route('privacidad') }}">Política de Privacidad</a></li>
                    <li><a href="{{ route('aviso-legal') }}">Aviso Legal</a></li>
                    <li><a href="{{ route('cookies') }}">Política de Cookies</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom-bar">
            <div class="footer-bottom-container">
                <p class="copyright-text">
                    &copy; {{ date('Y') }} Club de Rugby Úbeda Atlantes. Todos los derechos reservados.
                </p>
                <p class="credits-text">
                    Diseño y Desarrollo Web por
                    <a href="https://www.linkedin.com/in/fcharriel" target="_blank" rel="noopener noreferrer" class="credits-link">
                        Francisco Charriel
                        <img src="{{ asset('images/Milogo.png') }}" alt="Logo Francisco Charriel" class="credits-logo">
                    </a>
                </p>
            </div>
        </div>
    </footer>
    @endif

    {{-- SCRIPTS GLOBALES --}}
    <script>
        // --- 1. LÓGICA DEL TEMA CLARO/OSCURO ---
        const btnTema = document.getElementById('btn-tema');
        const iconoTema = document.getElementById('icono-tema');
        const cuerpoWeb = document.body;

        if (localStorage.getItem('temaElegido') === 'claro') {
            cuerpoWeb.classList.add('modo-claro');
            if (iconoTema) iconoTema.classList.replace('fa-sun', 'fa-moon');
        }

        if (btnTema) {
            btnTema.addEventListener('click', () => {
                cuerpoWeb.classList.toggle('modo-claro');
                if (cuerpoWeb.classList.contains('modo-claro')) {
                    localStorage.setItem('temaElegido', 'claro');
                    if (iconoTema) iconoTema.classList.replace('fa-sun', 'fa-moon');
                } else {
                    localStorage.setItem('temaElegido', 'oscuro');
                    if (iconoTema) iconoTema.classList.replace('fa-moon', 'fa-sun');
                }
            });
        }

        // --- 2. MENÚ RESPONSIVE MÓVIL ---
        const menuToggle = document.getElementById('menu-toggle');
        const navLinks = document.getElementById('nav-links');
        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                const iconoMenu = menuToggle.querySelector('i');
                if (iconoMenu) {
                    iconoMenu.classList.toggle('fa-bars');
                    iconoMenu.classList.toggle('fa-xmark');
                }
            });

            document.querySelectorAll('.nav-links a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('active');
                    const iconoMenu = menuToggle.querySelector('i');
                    if (iconoMenu) {
                        iconoMenu.classList.replace('fa-xmark', 'fa-bars');
                    }
                });
            });
        }

        // --- 3. EFECTO SCROLL NAVBAR ---
        const navbar = document.getElementById('main-navbar');
        window.addEventListener('scroll', () => {
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });
    </script>

    @yield('scripts')

    {{-- BOTÓN FLOTANTE DE WHATSAPP OFICIAL --}}
    <a href="https://wa.me/34652027784?text=¡Hola!%20Me%20gustaría%20tener%20más%20información%20sobre%20el%20Úbeda%20Atlantes%20Rugby%20Club%20🏉" 
       class="whatsapp-float" 
       target="_blank" 
       rel="noopener noreferrer"
       title="¡Escríbenos por WhatsApp!">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

</body>

</html>
