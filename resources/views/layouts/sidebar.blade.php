<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Izzatishot Creative</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- FONTS GOOGLE -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
</head>

<body>
    <div class="admin-dashboard-wrapper">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="brand-area">
                <h2>IZS<span>.CMS</span></h2>
            </div>
            <nav>
                <ul>
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">dashboard</span> Dashboard
                        </a>
                    </li>
                    <li>
                        <!-- Menggunakan wildcard .* agar tetap active saat di halaman tambah/edit service juga -->
                        <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">design_services</span> Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('portfolios.index') }}" class="{{ request()->routeIs('portfolios.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">gallery_thumbnail</span> Portfolios
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">
                                handshake
                            </span>
                            Clients
                         </a>
                    </li>
                    <li>
                        <a href="/faqs" class="{{ request()->routeIs('faqs.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">help_center</span> FAQs
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">reviews</span> Reviews
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('posts.index') }}" class="{{ request()->routeIs('posts.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">article</span> Blog Posts
                        </a>
                    </li>
                    <li>
                        <a href="/company" class="{{ request()->routeIs('company.*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">corporate_fare</span> Company Datas
                        </a>
                    </li>
                    <div class="actions">
                    <form action="/logout" method="POST">
                        @csrf
                        <button class="btn-brutal" style="background: #ff4757">Logout</button>
                    </form>
                </div>
                </ul>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <header class="top-bar">
                <div class="burger-menu" id="burger">
                    <span class="material-symbols-outlined">menu</span>
                </div>
                <div class="user-info">
                    Hello, <strong>{{ auth()->user()->username }}</strong>
                </div>
                <div class="actions">
                    <form action="/logout" method="POST">
                        @csrf
                        <button class="btn-brutal" style="background: #ff4757">Logout</button>
                    </form>
                </div>
            </header>

            @yield('content')
        </main>
    </div>

    <script>
        document.body.style.overflow = 'visible';

        // Simple Sidebar Toggle for Mobile
        const burger = document.getElementById('burger');
        const sidebar = document.getElementById('sidebar');

        burger.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    </script>
</body>

</html>