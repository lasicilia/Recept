<!-- Connexion Utilisateur -->
<!DOCTYPE html>
<html lang="fr" data-theme-scope="app"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Connexion | Recept</title>
<script>
    const savedTheme = localStorage.getItem('recept-theme');
    document.documentElement.classList.toggle('dark', savedTheme === 'dark');
</script>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#7C3AED", // Vibrant Purple
                        "background-light": "#F9FAFB",
                        "background-dark": "#111827",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('recept-theme', isDark ? 'dark' : 'light');
            document.getElementById('theme-toggle').setAttribute(
                'aria-label',
                isDark ? 'Passer en mode clair' : 'Passer en mode sombre'
            );
        }
    </script>
<style>body {
    font-family: "Inter", sans-serif
    }
.bg-login-image {
    background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url(https://lh3.googleusercontent.com/aida-public/AB6AXuBdhwYO4WLH4AXkiF3jcEpTRRU7mDmQcC466XkQbjwpUPJzi07SqC2IRt9KWBWbAIby_BJbnkyerGPd9Ogy-3PsiuIv795XZRUXgQImUT-HwI-qXxWa_KA616u5vUvpSt6gQO4FHFt9BI8cELN2mtvAvCBSevvIz15F3gaZh1Fa1gn6eUYVOZ1sdnbjl5Woa0Heim49d9z92PIKXr7Q5SPnMe4hdfHoBbWLdc29TDtg2zoI_vRTTRLIge9NRx57yDQi1dZ0JXCKSG0);
    background-size: cover;
    background-position: center
    }
.fade-in {
    animation: fadeIn 0.8s ease-out
    }
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
        } to {
        opacity: 1;
        transform: translateY(0);
        }
    }</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-0 md:p-4 transition-colors duration-300">
<div class="w-full max-w-6xl h-full md:h-[85vh] bg-white dark:bg-slate-900 rounded-none md:rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
<div class="hidden md:flex md:w-1/2 relative bg-login-image text-white p-12 flex-col justify-between overflow-hidden">
<div class="relative z-10">
<div class="flex items-center gap-2 mb-8">
<span class="material-icons text-primary text-3xl">celebration</span>
<span class="text-2xl font-bold tracking-tight">Recept</span>
</div>
<div class="fade-in">
<h1 class="text-4xl lg:text-5xl font-extrabold leading-tight mb-6">
                        Créez des souvenirs inoubliables.
                    </h1>
<p class="text-lg text-slate-200 max-w-md">
                        Trouvez la salle parfaite pour vos mariages, conférences et événements privés en quelques clics.
                    </p>
</div>
</div>
<div class="relative z-10">
<div class="flex gap-2 mb-4">
<div class="h-1 w-12 bg-primary rounded-full"></div>
<div class="h-1 w-4 bg-white/30 rounded-full"></div>
<div class="h-1 w-4 bg-white/30 rounded-full"></div>
</div>
<p class="text-sm text-slate-300 italic">
                    "Une expérience de réservation fluide qui a transformé notre planification de mariage." 
                    <span class="block mt-1 font-semibold not-italic text-white">— Sophie &amp; Marc</span>
</p>
</div>
<div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-3xl -mr-32 -mt-32"></div>
</div>
<div class="w-full md:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-20 bg-white dark:bg-slate-900">
<div class="absolute top-6 right-6 flex items-center gap-4">
<button id="theme-toggle" aria-label="Changer le thème" class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" onclick="toggleDarkMode()">
<span class="material-icons dark:hidden text-slate-600">dark_mode</span>
<span class="material-icons hidden dark:block text-slate-300">light_mode</span>
</button>
</div>
<div class="md:hidden flex items-center gap-2 mb-8 justify-center">
<span class="material-icons text-primary text-3xl">celebration</span>
<span class="text-2xl font-bold tracking-tight dark:text-white">Recept</span>
</div>
<div class="max-w-md w-full mx-auto space-y-8">
<div>
<h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Connexion</h2>
<p class="mt-2 text-slate-500 dark:text-slate-400">
                        Heureux de vous revoir ! Veuillez entrer vos informations.
                    </p>
</div>
@if (session('success'))
    <div class="rounded-lg bg-green-100 dark:bg-green-900/30 px-4 py-3 text-sm text-green-700 dark:text-green-300">
        {{ session('success') }}
    </div>
@endif
<form action="{{ route('login') }}" class="space-y-6" method="POST">
    @csrf
<div class="space-y-2">
<label class="text-sm font-medium text-slate-700 dark:text-slate-300" for="email">Adresse e-mail</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
<span class="material-icons text-[20px]">mail_outline</span>
</span>
<input autocomplete="email" class="block w-full pl-10 pr-3 py-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all sm:text-sm" id="email" name="email" placeholder="nom@exemple.com" required="" type="email"/>
</div>
@error('email')
    <span class="text-red-500 text-sm">{{ $message }}</span>
@enderror
</div>
<div class="space-y-2">
<div class="flex items-center justify-between">
<label class="text-sm font-medium text-slate-700 dark:text-slate-300" for="password">Mot de passe</label>
<a class="text-sm font-medium text-primary hover:text-purple-700 transition-colors" href="#">
                                Mot de passe oublié ?
                            </a>
</div>
<div class="relative">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
<span class="material-icons text-[20px]">lock_outline</span>
</span>
<input autocomplete="current-password" class="block w-full pl-10 pr-12 py-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all sm:text-sm" id="password" name="password" placeholder="••••••••" required="" type="password"/>
<button aria-label="Afficher le mot de passe" aria-pressed="false" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 focus:outline-none focus:ring-2 focus:ring-primary rounded-r-lg" id="toggle-password" type="button">
<span aria-hidden="true" class="material-icons text-[20px]" id="password-visibility-icon">visibility_off</span>
</button>
</div>
</div>
<div class="flex items-center">
<input class="h-4 w-4 text-primary focus:ring-primary border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-slate-800" id="remember-me" name="remember-me" type="checkbox"/>
<label class="ml-2 block text-sm text-slate-700 dark:text-slate-300" for="remember-me">
                            Se souvenir de moi
                        </label>
</div>
<button class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-primary hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transform active:scale-[0.98] transition-all" type="submit">
                        Se connecter
                    </button>
</form>
<div class="relative py-4">
<div aria-hidden="true" class="absolute inset-0 flex items-center">
<div class="w-full border-t border-slate-200 dark:border-slate-800"></div>
</div>
<div class="relative flex justify-center text-sm">
<span class="px-2 bg-white dark:bg-slate-900 text-slate-500">Ou continuer avec</span>
</div>
</div>
<div class="grid grid-cols-2 gap-4">
<button class="flex items-center justify-center gap-2 py-2.5 px-4 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
<img alt="Google" class="h-5 w-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAp4x7imHUds9W_oI7-VSZQdlWRkHn8nKI0L7IpHNEqQ_gwdaIRVonatFNFKeQ7iUW9NPc6dF-h97Rjj2vowajy9yLWI1M5nq0hvKXN-h0DEsUfHLkWOB_i2XSoKK3felaNNY_YiXreCgpTdVpuqkj27NjfPoVNgwd-Sg_U3-TtrORx2NIaqe8oh4dF6IQW0BzDXeCWh3rYrjxQLwh4MFfqdjv9TeQNDuJQp75v50inxcKaTy5tlLHI4vnOyQxIGZSnMw42uBSjvm8"/>
                        Google
                    </button>
<button class="flex items-center justify-center gap-2 py-2.5 px-4 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
<img alt="Facebook" class="h-5 w-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAmgTRwnUKfnLLuAU8q0PXwL-Mi_X0xKQxrWqSHXLzbZ5HrofqXKB0ETi3u3Ie-PkFe1vFHhW3mYXUgXlsq1SoJNES6-atWqTvByeN_sk9B1OZEW7LuSuTz_izunegtuaS5CqTPX7ZfinSo7pkQ5fhIRUn-RpwK2ax8UryZ4sN0icMvDT_ujKtAq7k9XEq08E9TbBlDWMq9rQdSsphFQPDJ3zh40o1Ep4Z2BtmczriI6lXPetArcVXInTx3sjMf2I-0p5rgM3UgU2k"/>
                        Facebook
                    </button>
</div>
<p class="text-center text-sm text-slate-600 dark:text-slate-400">
                    Pas encore de compte ? 
                    <a class="font-semibold text-primary hover:text-purple-700 transition-colors" href="{{ route('register') }}">
                        Créer un compte gratuitement
                    </a>
</p>
</div>
<div class="mt-auto pt-10 text-center text-xs text-slate-400">
                © 2024 Recept. Tous droits réservés.
                <div class="mt-2 space-x-4">
<a class="hover:underline" href="#">Conditions d'utilisation</a>
<a class="hover:underline" href="#">Politique de confidentialité</a>
</div>
</div>
</div>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('toggle-password');
    const passwordVisibilityIcon = document.getElementById('password-visibility-icon');

    togglePasswordButton.addEventListener('click', () => {
        const shouldShowPassword = passwordInput.type === 'password';

        passwordInput.type = shouldShowPassword ? 'text' : 'password';
        passwordVisibilityIcon.textContent = shouldShowPassword ? 'visibility' : 'visibility_off';
        togglePasswordButton.setAttribute(
            'aria-label',
            shouldShowPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
        );
        togglePasswordButton.setAttribute('aria-pressed', String(shouldShowPassword));
    });
</script>

</body></html>
