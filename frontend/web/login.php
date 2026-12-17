<!DOCTYPE html>
<html lang="pt" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>

    <!-- ═══ FAVICON: logo Carpool em SVG (data URI) ═══ -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20120%20120'%3E%3Cpath%20d='M93%2038A44%2044%200%201%200%2093%2082'%20fill='none'%20stroke='%231e3a8a'%20stroke-width='14'%20stroke-linecap='round'/%3E%3Cpath%20d='M30%2070L30%2063Q30%2057%2037%2054L50%2049Q58%2047%2066%2049L78%2053Q88%2057%2093%2062L94%2066L94%2070L86%2070A10%2010%200%200%200%2066%2070L50%2070A10%2010%200%200%200%2030%2070Z'%20fill='%231e3a8a'%20fill-rule='evenodd'/%3E%3Ccircle%20cx='40'%20cy='66'%20r='5.5'%20fill='%23ffaa44'/%3E%3C/svg%3E">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="<?= url_asset("css/register.css") ?>">

    <style>
        /* ═══ LOGO CARPOOL — cores ligadas às variáveis do tema ═══ */
        .cp-logo .cp-c     { stroke: var(--blue); }
        .cp-logo .cp-car   { fill: var(--blue); }
        .cp-logo .cp-hub   { fill: var(--accent); }
        .cp-logo .cp-hub-2 { fill: var(--blue); }

        /* Flutuação suave do logo no card */
        @keyframes cp-float {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-6px); }
        }
        .cp-logo-float { animation: cp-float 4s ease-in-out infinite; }

        /* Brilho no hover */
        .cp-logo-wrap { transition: transform .35s cubic-bezier(.4,0,.2,1), filter .35s; }
        .cp-logo-wrap:hover { transform: scale(1.06); filter: drop-shadow(0 10px 24px rgba(30,58,138,.35)); }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-6 relative">

    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="bg-shape w-64 h-64 top-10 left-10" style="animation-delay: 0s;"></div>
        <div class="bg-shape w-40 h-40 top-40 right-20" style="animation-delay: 4s;"></div>
        <div class="bg-shape w-72 h-72 bottom-20 left-1/4" style="animation-delay: 9s;"></div>
        <div class="bg-shape w-52 h-52 bottom-40 right-1/3" style="animation-delay: 14s;"></div>
    </div>

    <!-- PRELOADER -->
    <div id="preloader" class="fixed inset-0 bg-[var(--bg)] flex items-center justify-center z-[9999]">
        <div class="text-center">
            <!-- Logo no preloader -->
            <svg class="cp-logo w-16 h-16 mx-auto mb-4" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path class="cp-c" d="M93 38A44 44 0 1 0 93 82" fill="none" stroke-width="14" stroke-linecap="round"/>
                <path class="cp-car" fill-rule="evenodd" d="M30 70L30 63Q30 57 37 54L50 49Q58 47 66 49L78 53Q88 57 93 62L94 66L94 70L86 70A10 10 0 0 0 66 70L50 70A10 10 0 0 0 30 70ZM39 61L48 55L57 55L57 61ZM61 55L69 57L76 61L61 61Z"/>
                <circle class="cp-hub" cx="40" cy="66" r="5.5"/>
                <circle class="cp-hub-2" cx="76" cy="66" r="3"/>
            </svg>
            <div class="text-4xl font-bold mb-6 tracking-tighter">CAR<span class="text-[var(--accent)]">POOL</span></div>
            <div class="w-52 h-1 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden mx-auto">
                <div class="h-full bg-[var(--accent)] w-0 animate-[loading_1.4s_linear_forwards]"></div>
            </div>
        </div>
    </div>

    <!-- Theme Toggle Button -->
    <button onclick="toggleTheme()"
        id="theme-toggle"
        class="fixed top-6 right-6 z-50 w-11 h-11 neumorph rounded-2xl flex items-center justify-center text-xl hover:scale-110 transition-all shadow-lg">
        <i id="theme-icon" class="fa-solid fa-moon"></i>
    </button>

    <div class="w-full max-w-md relative z-10">
        <div class="neumorph p-9 register-card">

            <div class="text-center mb-8">
                <!-- ═══ LOGO CARPOOL (Opção 1: Monograma C + Carro) ═══ -->
                <div class="flex justify-center mb-5">
                    <a href="<?= url('/') ?>" class="cp-logo-wrap inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-[var(--surface)] neumorph" aria-label="Carpool — Página inicial">
                        <svg class="cp-logo cp-logo-float w-14 h-14" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo Carpool">
                            <!-- Arco "C" -->
                            <path class="cp-c" d="M93 38A44 44 0 1 0 93 82"
                                  fill="none" stroke-width="14" stroke-linecap="round"/>
                            <!-- Carro com janelas vazadas (fill-rule evenodd) -->
                            <path class="cp-car" fill-rule="evenodd"
                                  d="M30 70L30 63Q30 57 37 54L50 49Q58 47 66 49L78 53Q88 57 93 62L94 66L94 70L86 70A10 10 0 0 0 66 70L50 70A10 10 0 0 0 30 70ZM39 61L48 55L57 55L57 61ZM61 55L69 57L76 61L61 61Z"/>
                            <!-- Ponto laranja: passageiro / hub da roda traseira -->
                            <circle class="cp-hub" cx="40" cy="66" r="5.5"/>
                            <!-- Hub dianteiro -->
                            <circle class="cp-hub-2" cx="76" cy="66" r="3"/>
                        </svg>
                    </a>
                </div>
                <h1 class="text-3xl font-bold mb-1" data-i18n="register-title">Entrar na Conta</h1>
                <p class="text-[var(--muted)]" data-i18n="register-subtitle">Junte-se à comunidade CARPOOL</p>
            </div>

            <form id="registerForm" method="post" action="<?= url("login/") ?>" class="space-y-5">
                <input type="email" name="email" id="email" placeholder="Email" required class="neu-input">
                <input type="password" id="password" name="password" placeholder="Palavra-passe" required class="neu-input">
                <a href="<?= url("/forget") ?>"
                    class="text-xs hover:underline inline-block"
                    style="color:var(--accent)" data-i18n="login.forgot">
                    <i class="fa-solid fa-key fa-xs"></i> Esqueci a senha
                </a>
                <button type="submit" name="register-button" class="btn-primary w-full text-base">
                    <span data-i18n="register-button">Entrar</span>
                </button>
            </form>

            <div class="text-center mt-6 text-sm">
                <span class="text-[var(--muted)]">Já não tem conta?</span>
                <a href="<?= url("/#book") ?>" class="ml-1 font-semibold text-[var(--accent)]">Criar a Conta</a>
            </div>
        </div>
    </div>

    <script>
        let currentLang = 'pt';

        const translations = {
            pt: {
                "register-title": "Entrar na Conta",
                "register-subtitle": "Junte-se à comunidade CARPOOL",
                "role-passenger": "Passageiro",
                "role-driver": "Condutor",
                "register-button": "Entrar"
            },
            en: {
                "register-title": "Login Account",
                "register-subtitle": "Join the CARPOOL community",
                "role-passenger": "Passenger",
                "role-driver": "Driver",
                "register-button": "Login"
            }
        };

        function toggleLanguage() {
            currentLang = currentLang === 'pt' ? 'en' : 'pt';
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[currentLang][key]) el.textContent = translations[currentLang][key];
            });
        }

        // ==================== FUNÇÃO DE TEMA (DARK / LIGHT) ====================
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            const icon = document.getElementById('theme-icon');

            if (isDark) {
                icon.classList.replace('fa-moon', 'fa-sun');
            } else {
                icon.classList.replace('fa-sun', 'fa-moon');
            }

            localStorage.theme = isDark ? 'dark' : 'light';
        }

        // ==================== INICIALIZAÇÃO AUTOMÁTICA ====================
        function initTheme() {
            if (localStorage.theme === 'dark' ||
                (!localStorage.theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.getElementById('theme-icon').classList.replace('fa-moon', 'fa-sun');
            }
        }

        $(document).ready(() => {
            initTheme();
            $('#preloader').fadeOut(900);
        });
    </script>
</body>

</html>