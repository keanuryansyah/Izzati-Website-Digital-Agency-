<header id="sec-header" class="section">
    <div class="container h100">
        <div class="content w100 h100">
            <div class="col-1">
                <a href="/">
                    <img src="{{ asset('images/logo-izs-fc.webp') }}" width="180" alt="Izzati Logo Brand">
                </a>
            </div>
            
            <!-- Desktop Nav (tetap sama) -->
            <nav class="col-2">
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Portfolio</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="/blog">Blog</a></li>
                </ul>
            </nav>

            <div class="col-3">
                <a href="#" class="btn btn-orange">Booking Now <span class="material-symbols-outlined">call_made</span></a>
            </div>

            <!-- Burger Menu (col-4) -->
            <div class="col-4" id="burger-trigger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU OVERLAY (Wadah Baru) -->
    <div class="mobile-nav">
        <div class="nav-bg"></div> <!-- Background Animasi -->
        <div class="nav-content">
            <ul class="mobile-links">
                <li><a href="/"><span>01</span> Home</a></li>
                <li><a href="#"><span>02</span> About</a></li>
                <li><a href="#"><span>03</span> Services</a></li>
                <li><a href="#"><span>04</span> Portfolio</a></li>
                <li><a href="#"><span>05</span> FAQ</a></li>
                <li><a href="#"><span>06</span> Contact</a></li>
                <li><a href="#"><span>07</span> Blog</a></li>
            </ul>
            <div class="mobile-footer">
                <a href="#" class="btn btn-orange">Booking Now</a>
            </div>
        </div>
    </div>
</header>