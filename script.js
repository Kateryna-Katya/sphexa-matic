/**
 * Project: sphexa-matic.fit
 * Version: 2.0 (Mobile Optimized)
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. ИНИЦИАЛИЗАЦИЯ ИКОНОК (LUCIDE) ---
    const initIcons = () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    };

    // --- 2. МОБИЛЬНОЕ МЕНЮ (ЧИСТАЯ ЛОГИКА) ---
    const initMobileMenu = () => {
        const menuToggle = document.querySelector('.menu-toggle');
        const nav = document.getElementById('main-nav');
        const navLinks = document.querySelectorAll('.nav__link');

        const toggleMenu = () => {
            const isActive = nav.classList.toggle('nav--active');
            menuToggle.classList.toggle('menu-toggle--active');
            // Блокируем скролл страницы при открытом меню
            document.body.style.overflow = isActive ? 'hidden' : '';
        };

        menuToggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleMenu();
        });

        // Закрытие при клике на пункт меню (якорь)
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (nav.classList.contains('nav--active')) toggleMenu();
            });
        });

        // Закрытие по нажатию Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && nav.classList.contains('nav--active')) toggleMenu();
        });
    };

    // --- 3. HERO 3D (THREE.JS) ---
    const initHero3D = () => {
        const container = document.getElementById('hero-canvas-container');
        if (!container || typeof THREE === 'undefined') return;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        container.appendChild(renderer.domElement);

        const geometry = new THREE.BufferGeometry();
        const vertices = [];
        for (let i = 0; i < 3000; i++) {
            vertices.push(THREE.MathUtils.randFloatSpread(2000));
            vertices.push(THREE.MathUtils.randFloatSpread(2000));
            vertices.push(THREE.MathUtils.randFloatSpread(2000));
        }
        geometry.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));

        const material = new THREE.PointsMaterial({ 
            color: 0x6366f1, 
            size: 2, 
            transparent: true, 
            opacity: 0.5 
        });
        
        const points = new THREE.Points(geometry, material);
        scene.add(points);
        camera.position.z = 1000;

        let mouseX = 0, mouseY = 0;
        window.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX - window.innerWidth / 2) / 100;
            mouseY = (e.clientY - window.innerHeight / 2) / 100;
        });

        function animate() {
            requestAnimationFrame(animate);
            points.rotation.x += 0.0005;
            points.rotation.y += 0.0003;
            camera.position.x += (mouseX - camera.position.x) * 0.05;
            camera.position.y += (-mouseY - camera.position.y) * 0.05;
            camera.lookAt(scene.position);
            renderer.render(scene, camera);
        }
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    };

    // --- 4. АНИМАЦИИ И УСЛОВНЫЙ ГОРИЗОНТАЛЬНЫЙ СКРОЛЛ ---
    const initScrollAnimations = () => {
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
            const wrapper = document.querySelector(".innovations__wrapper");

            // MatchMedia: Горизонтальный скролл только для Desktop (от 769px)
            ScrollTrigger.matchMedia({
                "(min-width: 769px)": function() {
                    if (wrapper) {
                        gsap.to(wrapper, {
                            xPercent: -66,
                            ease: "none",
                            scrollTrigger: {
                                trigger: ".innovations",
                                pin: true,
                                scrub: 1,
                                start: "top top",
                                end: () => "+=" + wrapper.offsetWidth
                            }
                        });
                    }
                }
            });
        }
        
        // AOS инициализация для всех устройств
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 1000, once: true, offset: 100 });
        }
    };

    // --- 5. СТРОГАЯ ВАЛИДАЦИЯ ТЕЛЕФОНА ---
    const initPhoneValidation = () => {
        const phoneInput = document.getElementById('phone');
        if (!phoneInput) return;

        // Фильтрация ввода (только цифры и +)
        phoneInput.addEventListener('keypress', (e) => {
            const charCode = (e.which) ? e.which : e.keyCode;
            const charStr = String.fromCharCode(charCode);
            if (charStr === '+' && e.target.value.length === 0) return true;
            if (!/[0-9]/.test(charStr)) e.preventDefault();
        });

        // Очистка при вставке (paste)
        phoneInput.addEventListener('input', (e) => {
            let val = e.target.value;
            if (val.startsWith('+')) {
                e.target.value = '+' + val.slice(1).replace(/\D/g, '');
            } else {
                e.target.value = val.replace(/\D/g, '');
            }
        });
    };

    // --- 6. КОНТАКТНАЯ ФОРМА (AJAX STYLE + CAPTCHA) ---
    const initContactForm = () => {
        const form = document.getElementById('contact-form');
        const captchaLabel = document.getElementById('captcha-label');
        const captchaInput = document.getElementById('captcha-input');
        const messageBox = document.getElementById('form-message');
        let captchaResult = 0;

        const generateCaptcha = () => {
            const a = Math.floor(Math.random() * 10) + 1;
            const b = Math.floor(Math.random() * 10) + 1;
            captchaResult = a + b;
            if (captchaLabel) captchaLabel.innerText = `Решите пример: ${a} + ${b} = ?`;
        };

        generateCaptcha();

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if (parseInt(captchaInput.value) !== captchaResult) {
                messageBox.textContent = "Ошибка капчи! Попробуйте снова.";
                messageBox.className = "form-message error";
                messageBox.style.display = "block";
                generateCaptcha();
                captchaInput.value = "";
                return;
            }

            const btn = form.querySelector('button');
            const originalBtnText = btn.innerText;
            btn.innerText = "Отправка...";
            btn.disabled = true;

            // Имитация отправки
            setTimeout(() => {
                messageBox.textContent = "Запрос отправлен! Мы свяжемся с вами в ближайшее время.";
                messageBox.className = "form-message success";
                messageBox.style.display = "block";
                btn.innerText = originalBtnText;
                btn.disabled = false;
                form.reset();
                generateCaptcha();
            }, 1500);
        });
    };

    // --- 7. COOKIE POPUP ---
    const initCookies = () => {
        const popup = document.getElementById('cookie-popup');
        const acceptBtn = document.getElementById('cookie-accept');

        if (!localStorage.getItem('sphexa_cookies_accepted')) {
            setTimeout(() => {
                popup?.classList.add('cookie-popup--show');
            }, 3000);
        }

        acceptBtn?.addEventListener('click', () => {
            localStorage.setItem('sphexa_cookies_accepted', 'true');
            popup?.classList.remove('cookie-popup--show');
        });
    };

    // --- ИНИЦИАЛИЗАЦИЯ ВСЕХ МОДУЛЕЙ ---
    initIcons();
    initMobileMenu();
    initHero3D();
    initScrollAnimations();
    initPhoneValidation();
    initContactForm();
    initCookies();
});