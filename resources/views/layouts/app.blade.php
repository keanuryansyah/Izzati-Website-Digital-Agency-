<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Izzati')</title>

    <!-- FONTS GOOGLE -->
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"> -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Orbitron:wght@400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">


    <!-- ICONS GOOGLE -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />


    <!-- FLAG ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons/css/flag-icons.min.css">

    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body style="overflow: hidden;">

    {{-- Header Global --}}
    @include('partials.header')

    {{-- Konten Halaman --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Global --}}
    @include('partials.footer')


    <!-- GSAP CORE -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/TextPlugin.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

    <!-- LORD ICON -->
    <script src="https://cdn.lordicon.com/lordicon.js"></script>


    <!-- App JS -->
    <script src="{{ asset('js/home.js') }}"></script>



    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- CONTACT FORM -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('#contactForm');

            // Ambil nomor Admin 1 dari PHP ke JS
            const admin1Number = "{{ $company->whatsapps[0]['number'] ?? '' }}";

            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();

                    // Ambil data input
                    const name = document.querySelector('#form-name').value;
                    const email = document.querySelector('#form-email').value;
                    const service = document.querySelector('#form-service').value;
                    const message = document.querySelector('#form-message').value;

                    // Template Pesan WhatsApp
                    const text = `Halo Admin Izzatishot,%0A%0ASaya *${name}* (${email}) ingin berkonsultasi mengenai project *${service}*.%0A%0A*Detail Project:*%0A${message}`;

                    // Arahkan ke WhatsApp
                    const waUrl = `https://wa.me/${admin1Number}?text=${text}`;

                    window.open(waUrl, '_blank');
                });
            }
        });
    </script>


</body>

</html>