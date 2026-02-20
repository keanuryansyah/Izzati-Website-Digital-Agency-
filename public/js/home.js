document.addEventListener("DOMContentLoaded", () => {

    // LOADER
    const tl = gsap.timeline();

    // 1. Munculkan teks (Slide Up)
    tl.to(".loader-text", {
        y: 0,
        duration: 1,
        ease: "expo.out",
        delay: 0.5
    });

    // 2. Garis bawah memanjang dari tengah
    tl.to(".loader-line", {
        width: "100%",
        duration: 1.2,
        ease: "power4.inOut"
    }, "-=0.5");

    // 3. Teks menghilang kembali (Slide Up Out)
    tl.to(".loader-text", {
        y: "-100%",
        duration: 0.4,
        ease: "expo.in",
        delay: 1
    });

    // 4. Panel background menutup ke atas secara bergantian (Stagger)
    tl.to(".loader-panel", {
        y: "-100%",
        duration: 1,
        stagger: 0.15,
        ease: "expo.inOut"
    }, "-=0.2");

    // 5. Hilangkan preloader dari DOM setelah selesai
    tl.set("#preloader", { display: "none" });



    // --- 1. OPTIMASI ENGINE GLOBAL (LOW LEVEL) ---
    // Memaksa GPU mengambil alih semua tugas transformasi pixel
    gsap.config({
        force3D: true,
        nullTargetWarn: false,
        units: { left: "px", top: "px", rotation: "deg" }
    });

    // Register semua plugin di satu tempat (Lebih hemat memory)
    gsap.registerPlugin(ScrollTrigger, TextPlugin, TextPlugin);

    // Optimasi Ticker: Mencegah drop-frame saat beban sistem naik
    gsap.ticker.lagSmoothing(1000, 16);

    // Hinting ke Browser: Siapkan layer hardware sebelum animasi dimulai
    const promoteToGPU = ".img-reveal, .experience-badge, .service-item, .review-track, #sec-home-hero img, .portfolio-content-wr, .faq-item, .contact-form-box";
    gsap.set(promoteToGPU, { willChange: "transform, opacity", force3D: true });

    // --- 2. LENIS SETUP ---
    const isMobile = window.innerWidth < 992;
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        wheelMultiplier: 1.5,
        touchMultiplier: 1.5, // Lebih responsif untuk sentuhan jari di HP lama
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    // --- 3. HERO SECTION OPTIMIZATION ---
    const heroImg = document.querySelector("#sec-home-hero .col-2 img");
    const col2 = document.querySelector("#sec-home-hero .col-2");
    const el = document.querySelector(".typing-text");

    if (isMobile) {
        if (heroImg) gsap.set(heroImg, { opacity: 1, visibility: "visible", clipPath: "none", filter: "none", scale: 1 });
        if (el) {
            const htmlContent = el.innerHTML;
            el.innerHTML = "";
            el.style.visibility = "visible";
            gsap.to(el, { duration: 1.5, text: { value: htmlContent }, ease: "none" });
        }
    } else {
        if (heroImg) {
            gsap.set(col2, { perspective: 1000 });
            gsap.fromTo(heroImg,
                { clipPath: "polygon(0 0, 0 0, 0 100%, 0% 100%)", scale: 1.3, filter: "blur(20px)", opacity: 0, visibility: "visible" },
                { clipPath: "polygon(0 0, 100% 0, 100% 100%, 0 100%)", scale: 1, filter: "blur(0px)", opacity: 1, duration: 2.5, ease: "expo.inOut", delay: 0.3 }
            );

            // OPTIMASI: Gunakan quickTo untuk Mouse Follow (Sangat membantu CPU jadul)
            const xTo = gsap.quickTo(heroImg, "rotationY", { duration: 1.2, ease: "power2.out" });
            const yTo = gsap.quickTo(heroImg, "rotationX", { duration: 1.2, ease: "power2.out" });

            window.addEventListener("mousemove", (e) => {
                const xPos = (e.clientX / window.innerWidth) - 0.5;
                const yPos = (e.clientY / window.innerHeight) - 0.5;
                xTo(xPos * 25);
                yTo(-yPos * 25);
            }, { passive: true });

            gsap.to(heroImg, { y: -15, duration: 3, ease: "sine.inOut", repeat: -1, yoyo: true });
        }

        if (el) {
            const htmlContent = el.innerHTML;
            el.innerHTML = "";
            el.style.visibility = "visible";
            gsap.to(el, { duration: 2, text: { value: htmlContent }, ease: "none" });
            gsap.from(".hero-desc", { y: 20, opacity: 0, duration: 1, delay: 1.2, ease: "power2.out" });
        }
    }

    // --- 4. ABOUT SECTION ---
    gsap.set("#sec-about .about-image", { perspective: 2000 });
    gsap.fromTo("#sec-about .img-reveal",
        { opacity: 0, z: -1000, rotationY: 110, rotationX: 20, scale: 0.3, x: -200, transformPerspective: 2000 },
        {
            scrollTrigger: { trigger: "#sec-about", start: "top 70%" },
            opacity: 1, z: 0, rotationY: 0, rotationX: 0, scale: 1, x: 0, duration: 2.5, ease: "expo.out", clipPath: "inset(0 0% 0 0)",
            onComplete: () => {
                gsap.to("#sec-about .img-reveal", { rotationY: 8, rotationX: -5, y: -15, duration: 4, repeat: -1, yoyo: true, ease: "sine.inOut" });
            }
        }
    );
    gsap.fromTo("#sec-about .img-reveal",
        { filter: "brightness(2) contrast(1.5) blur(10px)" },
        { scrollTrigger: { trigger: "#sec-about", start: "top 70%" }, filter: "brightness(1) contrast(1) blur(0px)", duration: 2, ease: "power2.out" }
    );
    const aboutTl = gsap.timeline({ scrollTrigger: { trigger: "#sec-about .about-content", start: "top 70%" } });
    aboutTl.to("#sec-about .about-content", { opacity: 1, y: 0, duration: 1, ease: "power3.out" })
        .from("#sec-about .stat-item", { opacity: 0, y: 20, stagger: 0.2, duration: 0.2 }, "-=0.5");

    // gsap.from("#sec-about .experience-badge", {
    //     scrollTrigger: { trigger: "#sec-about", start: "top 70%" },
    //     y: -400, opacity: 0, rotation: -15, duration: 2, ease: "bounce.out",
    //     onStart: () => {
    //         gsap.to("#sec-about .experience-badge", { scaleX: 1.2, scaleY: 0.8, duration: 0.1, repeat: 1, yoyo: true, delay: 0.5 });
    //     }
    // });

    document.querySelectorAll(".counter").forEach(counter => {
        gsap.to(counter, { scrollTrigger: { trigger: counter, start: "top 90%" }, innerText: +counter.getAttribute("data-target"), duration: 2, snap: { innerText: 1 }, ease: "power1.out" });
    });

    // --- 5. SERVICE SECTION ---
    const serviceSection = document.querySelector("#sec-service");
    if (serviceSection) {
        const headerTl = gsap.timeline({ scrollTrigger: { trigger: serviceSection, start: "top 75%", once: true } });
        headerTl.from("#sec-service .sub-title", { y: 20, opacity: 0, duration: 0.6, ease: "power2.out" })
            .from("#sec-service .section-title", { y: 40, opacity: 0, duration: 0.8, ease: "power3.out" }, "-=0.3");

        const serviceItems = document.querySelectorAll("#sec-service .service-item");
        if (isMobile) {
            serviceItems.forEach((item, index) => {
                gsap.from(item, {
                    scrollTrigger: { trigger: item, start: "top 85%", once: true },
                    y: 30, opacity: 0, scale: 0.96, duration: 0.6, ease: "power2.out",
                    onComplete: () => { if (index === serviceItems.length - 1) document.querySelector("#sec-service .service-btn")?.classList.add("is-visible"); }
                });
            });
        } else {
            gsap.from(serviceItems, {
                scrollTrigger: { trigger: "#sec-service .section-title", start: "top 70%", once: true },
                y: 30, opacity: 0, scale: 0.96, duration: 0.6, stagger: 0.12, ease: "power2.out",
                onComplete: () => { document.querySelector("#sec-service .service-btn")?.classList.add("is-visible"); }
            });
        }
    }

    // --- 6. PORTFOLIO & SWIPER ---
    let activeSwiper = null;
    function createSwiper(swiperEl) {
        return new Swiper(swiperEl, {
            effect: "coverflow", grabCursor: true, centeredSlides: true, slidesPerView: "auto", loop: true, loopedSlides: 3,
            watchSlidesProgress: true, // Optimasi: Hanya render slide yang terlihat
            coverflowEffect: { rotate: 30, stretch: 0, depth: 100, modifier: 1.5, slideShadows: false },
            navigation: { nextEl: swiperEl.querySelector(".swiper-button-next"), prevEl: swiperEl.querySelector(".swiper-button-prev") },
        });
    }

    const firstContent = document.querySelector('.port-content[data-content="Fotografi"]');
    if (firstContent) {
        firstContent.style.display = "block";
        activeSwiper = createSwiper(firstContent.querySelector(".portfolioSwiper"));
    }

    document.querySelectorAll(".port-trig").forEach(btn => {
        btn.addEventListener("click", () => {
            const target = btn.dataset.trigger;
            document.querySelectorAll(".port-trig").forEach(b => b.classList.remove("selected"));
            btn.classList.add("selected");
            document.querySelectorAll(".port-content").forEach(c => { c.style.display = "none"; });
            if (activeSwiper) activeSwiper.destroy(true, true);
            const activeContent = document.querySelector(`.port-content[data-content="${target}"]`);
            activeContent.style.display = "block";
            activeSwiper = createSwiper(activeContent.querySelector(".portfolioSwiper"));
        });
    });

    // const portfolioTl = gsap.timeline({ scrollTrigger: { trigger: "#sec-portfolio", start: "top 75%", toggleActions: "play none none none" } });
    // portfolioTl.fromTo("#sec-portfolio .row-1 .sub-title", { x: -50, opacity: 0 }, { x: 0, opacity: 1, duration: 0.8 })
    //     .fromTo("#sec-portfolio .row-1 .section-title", { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: 0.8 }, "-=0.6")
    //     .fromTo("#sec-portfolio .port-trig", { scale: 0.5, opacity: 0, rotationX: -45 }, { scale: 1, opacity: 1, rotationX: 0, stagger: 0.1, duration: 0.6, ease: "back.out(2)" }, "-=0.4")
    //     .fromTo("#sec-portfolio .portfolio-content-wr", { clipPath: "polygon(0 0, 100% 0, 100% 0, 0 0)", y: 50, opacity: 0 }, { clipPath: "polygon(0 0, 100% 0, 100% 100%, 0 100%)", y: 0, opacity: 1, duration: 1.2, ease: "expo.inOut" }, "-=0.5");

    // --- 7. FAQ OPTIMIZATION ---
    const indicator = document.querySelector('.faq-indicator');
    const faqTabs = document.querySelectorAll('.faq-tab');
    const faqGroups = document.querySelectorAll('.faq-group');

    faqTabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            if (tab.classList.contains('active')) return;
            faqTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            gsap.to(indicator, { top: index * 60, duration: 0.5, ease: "power4.out" });
            const target = tab.dataset.category;
            gsap.to(".faq-main", {
                opacity: 0, x: -10, duration: 0.3, onComplete: () => {
                    faqGroups.forEach(g => g.classList.remove('active'));
                    document.getElementById(`faq-${target}`).classList.add('active');
                    gsap.fromTo(`#faq-${target} .faq-item`, { opacity: 0, y: 15 }, { opacity: 1, y: 0, stagger: 0.1, duration: 0.5, ease: "power2.out" });
                    gsap.to(".faq-main", { opacity: 1, x: 0, duration: 0.3 });
                }
            });
        });
    });

    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const trigger = item.querySelector('.faq-trigger');
        trigger.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');
            faqItems.forEach(otherItem => {
                if (otherItem !== item && otherItem.classList.contains('open')) {
                    otherItem.classList.remove('open');
                    gsap.to(otherItem.querySelector('.faq-body'), { height: 0, autoAlpha: 0, duration: 0.5, ease: "power3.inOut" });
                }
            });
            if (!isOpen) {
                item.classList.add('open');
                gsap.to(item.querySelector('.faq-body'), { height: "auto", autoAlpha: 1, duration: 0.6, ease: "expo.out" });
                gsap.from(item.querySelector('.faq-inner'), { y: 10, opacity: 0, duration: 0.5, delay: 0.1 });
            } else {
                item.classList.remove('open');
                gsap.to(item.querySelector('.faq-body'), { height: 0, autoAlpha: 0, duration: 0.5, ease: "power3.inOut" });
            }
        });
    });

    // --- 8. REVIEWS HORIZONTAL ---
    const track = document.querySelector(".review-track");
    const section = document.querySelector("#sec-reviews-horizontal");

    if (track && section) {
        gsap.to(track, {
            x: () => -(track.scrollWidth - window.innerWidth + (window.innerWidth * 0.1)),
            ease: "none",
            scrollTrigger: {
                trigger: section, start: "top top", end: "bottom bottom",
                scrub: isMobile ? 0.8 : 1.2, invalidateOnRefresh: true
            }
        });
        gsap.to(".bg-text-reviews", { x: isMobile ? -900 : -800, ease: "none", scrollTrigger: { trigger: section, start: "top bottom", end: "bottom top", scrub: true } });
    }

    // --- 9. CONTACT SECTION ---
    const contactTl = gsap.timeline({ scrollTrigger: { trigger: "#sec-contact", start: "top 70%" } });
    contactTl.from("#sec-contact .contact-branding > *", { x: isMobile ? 0 : -50, y: isMobile ? 20 : 0, opacity: 0, stagger: 0.15, duration: 1, ease: "power4.out" });
    if (!isMobile) {
        contactTl.from("#sec-contact .contact-form-box", { rotationY: -30, rotationX: 10, opacity: 0, scale: 0.8, x: 100, transformPerspective: 1000, duration: 1.5, ease: "expo.out", clearProps: "all" }, "-=1");
    } else {
        contactTl.from("#sec-contact .contact-form-box", { y: 50, opacity: 0, scale: 0.95, duration: 1.2, ease: "power3.out" }, "-=0.8");
    }
    contactTl.from(".main-form .input-row", { y: 20, opacity: 0, stagger: 0.1, duration: 0.8, ease: "power2.out" }, "-=0.8");

    // --- REFRESH LOGIC (Efisien) ---
    window.addEventListener("load", () => ScrollTrigger.refresh());
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => ScrollTrigger.refresh(), 250);
    }, { passive: true });



    // HEADER
    const burger = document.querySelector('#burger-trigger');
    const mobileNav = document.querySelector('.mobile-nav');
    const navBg = document.querySelector('.nav-bg');
    const links = document.querySelectorAll('.mobile-links li');
    const navFooter = document.querySelector('.mobile-footer');

    // Buat Timeline
    const menuTl = gsap.timeline({ paused: true, reversed: true });

    menuTl.set(mobileNav, { visibility: "visible" })
        .to(navBg, {
            clipPath: "circle(150% at 90% 5%)",
            duration: 1.2,
            ease: "expo.inOut"
        })
        .from(links, {
            y: 100,
            rotationX: -90, // Efek 3D Flip
            opacity: 0,
            stagger: 0.1,
            duration: 0.8,
            ease: "power4.out"
        }, "-=0.6")
        .to(navFooter, {
            opacity: 1,
            y: 0,
            duration: 0.5,
            ease: "power2.out"
        }, "-=0.4");

    // Click Event
    burger.addEventListener('click', () => {
        burger.classList.toggle('active');

        if (menuTl.reversed()) {
            menuTl.play();
            // Matikan scroll body saat menu buka
            document.body.style.overflow = "hidden";
        } else {
            menuTl.reverse();
            document.body.style.overflow = "auto";
        }
    });

    // Tutup menu saat link diklik (opsional)
    links.forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('active');
            menuTl.reverse();
            document.body.style.overflow = "auto";
        });
    });



    const swiper = new Swiper('.hero-swiper', {
        loop: true,
        speed: 2500,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        allowTouchMove: false,
        effect: 'creative',
        creativeEffect: {
            // Slide yang sekarang/sebelumnya
            prev: {
                shadow: true,
                translate: [0, 0, -400], // Zoom out tepat ke tengah (tidak geser kiri/kanan)
                opacity: 0,              // Memudar perlahan
            },
            // Slide yang akan datang (Sudah standby di belakang)
            next: {
                translate: [0, 0, 0],    // KUNCI: Tetap di tengah (Menutup blank space)
            },
        },
    });


});