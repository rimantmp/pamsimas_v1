<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Sistem digital terpadu untuk pengelolaan dan pembayaran tagihan air PAMSIMAS Desa Pattengko. Cek tagihan, bayar online, dan laporkan pengaduan dengan mudah.">
        <meta name="keywords" content="PAMSIMAS, Pattengko, tagihan air, pembayaran air, air bersih, desa digital">

        <title>{{ $title ?? 'PAMSIMAS Pattengko — Layanan Air Bersih Digital' }}</title>
        
        <!-- Favicon -->
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💧</text></svg>">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|poppins:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'system-ui', 'sans-serif'],
                            display: ['Poppins', 'Inter', 'system-ui', 'sans-serif'],
                        },
                        colors: {
                            pamsimas: {
                                blue: '#2563eb',
                                'blue-dark': '#1d4ed8',
                                'blue-light': '#3b82f6',
                                green: '#16a34a',
                                'green-dark': '#15803d',
                                'green-light': '#22c55e',
                            }
                        },
                        animation: {
                            'float': 'float 6s ease-in-out infinite',
                            'float-delay': 'float 6s ease-in-out 2s infinite',
                            'float-slow': 'float 8s ease-in-out 1s infinite',
                            'pulse-soft': 'pulse-soft 3s ease-in-out infinite',
                            'slide-up': 'slide-up 0.6s ease-out forwards',
                            'slide-up-delay': 'slide-up 0.6s ease-out 0.15s forwards',
                            'slide-up-delay-2': 'slide-up 0.6s ease-out 0.3s forwards',
                            'fade-in': 'fade-in 0.8s ease-out forwards',
                            'bounce-subtle': 'bounce-subtle 2s infinite',
                            'ripple': 'ripple 1.5s ease-out infinite',
                        },
                        keyframes: {
                            'float': {
                                '0%, 100%': { transform: 'translateY(0px)' },
                                '50%': { transform: 'translateY(-20px)' },
                            },
                            'pulse-soft': {
                                '0%, 100%': { opacity: '0.6' },
                                '50%': { opacity: '1' },
                            },
                            'slide-up': {
                                '0%': { opacity: '0', transform: 'translateY(30px)' },
                                '100%': { opacity: '1', transform: 'translateY(0)' },
                            },
                            'fade-in': {
                                '0%': { opacity: '0' },
                                '100%': { opacity: '1' },
                            },
                            'bounce-subtle': {
                                '0%, 100%': { transform: 'translateY(0)' },
                                '50%': { transform: 'translateY(-5px)' },
                            },
                            'ripple': {
                                '0%': { transform: 'scale(0.8)', opacity: '1' },
                                '100%': { transform: 'scale(2.4)', opacity: '0' },
                            },
                        },
                        backgroundImage: {
                            'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                        }
                    }
                }
            }
        </script>
        <style>
            body { font-family: 'Inter', system-ui, sans-serif; }
            .font-display { font-family: 'Poppins', 'Inter', system-ui, sans-serif; }
            
            /* Smooth scrollbar */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: #f1f5f9; }
            ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }
            ::-webkit-scrollbar-thumb:hover { background: #64748b; }

            /* Scroll offset for fixed navbar */
            [id] {
                scroll-margin-top: 5rem;
            }

            /* Scroll-triggered animations */
            .reveal {
                opacity: 0;
                transform: translateY(40px);
                transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal.visible {
                opacity: 1;
                transform: translateY(0);
            }
            .reveal-left {
                opacity: 0;
                transform: translateX(-40px);
                transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal-left.visible {
                opacity: 1;
                transform: translateX(0);
            }
            .reveal-right {
                opacity: 0;
                transform: translateX(40px);
                transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal-right.visible {
                opacity: 1;
                transform: translateX(0);
            }
            .reveal-scale {
                opacity: 0;
                transform: scale(0.9);
                transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal-scale.visible {
                opacity: 1;
                transform: scale(1);
            }
            
            /* Water wave animation */
            .wave-bg {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 30%, #16a34a 100%);
                position: relative;
                overflow: hidden;
            }
            .wave-bg::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(ellipse at center, rgba(255,255,255,0.08) 0%, transparent 70%);
                animation: float 8s ease-in-out infinite;
            }

            /* Glassmorphism utility */
            .glass {
                background: rgba(255, 255, 255, 0.08);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.15);
            }
            .glass-white {
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
            }

            /* Gradient text */
            .gradient-text {
                background: linear-gradient(135deg, #93c5fd 0%, #86efac 50%, #fde68a 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Card hover effect */
            .card-hover {
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .card-hover:hover {
                transform: translateY(-8px);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
            }

            /* Nav scroll effect */
            .nav-scrolled {
                background: rgba(255, 255, 255, 0.97) !important;
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08) !important;
            }

            /* Stagger children animation */
            .stagger-children > * {
                opacity: 0;
                transform: translateY(20px);
                transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .stagger-children.visible > *:nth-child(1) { transition-delay: 0s; }
            .stagger-children.visible > *:nth-child(2) { transition-delay: 0.1s; }
            .stagger-children.visible > *:nth-child(3) { transition-delay: 0.2s; }
            .stagger-children.visible > *:nth-child(4) { transition-delay: 0.3s; }
            .stagger-children.visible > *:nth-child(5) { transition-delay: 0.4s; }
            .stagger-children.visible > *:nth-child(6) { transition-delay: 0.5s; }
            .stagger-children.visible > * {
                opacity: 1;
                transform: translateY(0);
            }
        </style>

        @livewireStyles
    </head>
    <body class="bg-white min-h-screen text-gray-900 font-sans antialiased flex flex-col overflow-x-hidden">
        
        <main class="flex-grow">
            {{ $slot }}
        </main>
        
        @livewireScripts

        <!-- Scroll-triggered animation script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Intersection Observer for scroll reveals
                const observerOptions = {
                    root: null,
                    rootMargin: '0px 0px -80px 0px',
                    threshold: 0.1
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .stagger-children').forEach(el => {
                    observer.observe(el);
                });

                // Navbar scroll effect
                const nav = document.getElementById('main-nav');
                if (nav) {
                    window.addEventListener('scroll', () => {
                        if (window.scrollY > 50) {
                            nav.classList.add('nav-scrolled');
                        } else {
                            nav.classList.remove('nav-scrolled');
                        }
                    });
                }

                // Close mobile menu on anchor click (smooth scroll handled by CSS scroll-smooth)
                document.addEventListener('click', function(e) {
                    const anchor = e.target.closest('a[href^="#"]');
                    if (anchor) {
                        const mobileMenu = document.getElementById('mobile-menu');
                        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('hidden');
                        }
                    }
                });

                // Counter animation
                function animateCounter(el) {
                    const target = el.getAttribute('data-count');
                    const suffix = el.getAttribute('data-suffix') || '';
                    const prefix = el.getAttribute('data-prefix') || '';
                    const duration = 2000;
                    const start = 0;
                    const end = parseInt(target);
                    const startTime = performance.now();

                    function update(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const easeOut = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(easeOut * (end - start) + start);
                        el.textContent = prefix + current + suffix;
                        if (progress < 1) {
                            requestAnimationFrame(update);
                        } else {
                            el.textContent = prefix + end + suffix;
                        }
                    }
                    requestAnimationFrame(update);
                }

                const counterObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });

                document.querySelectorAll('[data-count]').forEach(el => {
                    counterObserver.observe(el);
                });
            });
        </script>
    </body>
</html>
