<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ISI bulletin - Consultez vos résultats académiques.">
    <title>ISI-Bulletin | Accueil</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            gold: '#d0ac34',
                            dark: '#0f172a', // Slate 900
                            light: '#f8fafc', // Slate 50
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Animation de chargement */
        .loader-container {
            transition: opacity 0.6s ease-out, visibility 0.6s;
        }
        .loader-hidden {
            opacity: 0;
            visibility: hidden;
        }
        
        /* Effet de gradient mesh subtil pour le fond */
        .bg-mesh {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
        }
    </style>
</head>

<body class="font-sans text-slate-800 bg-slate-50 antialiased selection:bg-brand-gold selection:text-white">

    <div class="loader-container fixed inset-0 z-50 flex items-center justify-center bg-white" id="loader">
        <div class="flex flex-col items-center">
            <img src="layout/load-gif.gif" alt="Chargement" class="w-16 h-16 mb-4">
            <p class="text-sm text-slate-400 animate-pulse">Chargement...</p>
        </div>
    </div>

    <header class="fixed w-full top-0 z-40 transition-all duration-300 backdrop-blur-md bg-white/70 border-b border-slate-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <img class="h-12 w-auto" src="layout/images/accueil/ISI.png" alt="Logo ISI">
                    <span class="font-bold text-xl tracking-tight text-slate-900 hidden sm:block">ISI Bulletin</span>
                </div>
                
                <div>
                    <a href="/login" class="group relative inline-flex items-center justify-center px-6 py-2 text-sm font-semibold text-white transition-all duration-200 bg-brand-gold rounded-full hover:bg-yellow-600 hover:shadow-lg hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-gold">
                        Se connecter
                        <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(45rem_50rem_at_top,theme(colors.slate.100),white)]"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    
                    <div class="text-center lg:text-left">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 mb-6">
                            Votre parcours <br>
                            <span class="text-brand-gold">académique en un clic.</span>
                        </h1>
                        <p class="mt-4 text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Bienvenue sur ISI Bulletin. Consultez vos notes, téléchargez vos relevés et suivez votre progression sans vous déplacer. Simple, rapide et accessible partout.
                        </p>
                        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="/login" class="px-8 py-3.5 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800 transition shadow-lg hover:shadow-xl">
                                Consulter mes notes
                            </a>
                            <a href="#features" class="px-8 py-3.5 rounded-lg bg-white text-slate-700 border border-slate-200 font-semibold hover:bg-slate-50 transition">
                                En savoir plus
                            </a>
                        </div>
                    </div>

                    <div class="relative lg:block">
                        <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-gold/30 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
                        <div class="absolute top-0 -right-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
                        
                        <img class="relative rounded-2xl shadow-2xl transform rotate-2 hover:rotate-0 transition duration-500 border-4 border-white" 
                             src="layout/images/accueil/img-20181201-wa0005-removebg-preview.png" 
                             alt="Étudiant ISI">
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-slate-900">Pourquoi choisir ISI Bulletin ?</h2>
                    <p class="mt-4 text-slate-600">Une plateforme conçue pour simplifier la vie étudiante.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-lg transition duration-300 group">
                        <div class="w-12 h-12 bg-brand-gold/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-brand-gold group-hover:text-white transition">
                            <svg class="w-6 h-6 text-brand-gold group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Rapidité</h3>
                        <p class="text-slate-600">Obtenez vos résultats en quelques secondes. Fini les files d'attente devant l'administration.</p>
                    </div>

                    <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-lg transition duration-300 group">
                        <div class="w-12 h-12 bg-brand-gold/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-brand-gold group-hover:text-white transition">
                            <svg class="w-6 h-6 text-brand-gold group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Accessibilité</h3>
                        <p class="text-slate-600">Compatible sur tous vos appareils. Consultez vos notes sur smartphone, tablette ou ordinateur.</p>
                    </div>

                    <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-lg transition duration-300 group">
                        <div class="w-12 h-12 bg-brand-gold/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-brand-gold group-hover:text-white transition">
                            <svg class="w-6 h-6 text-brand-gold group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">Notifications</h3>
                        <p class="text-slate-600">Restez informé en temps réel dès que vos nouveaux bulletins sont disponibles en ligne.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-slate-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold">L'équipe de développement</h2>
                    <p class="mt-4 text-slate-400">Les esprits créatifs derrière la plateforme.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-10 text-center">
                    <div class="group">
                        <div class="relative w-40 h-40 mx-auto mb-6">
                            <div class="absolute inset-0 bg-brand-gold rounded-full blur opacity-20 group-hover:opacity-40 transition"></div>
                            <img class="relative w-full h-full object-cover rounded-full border-4 border-slate-700 group-hover:border-brand-gold transition duration-300" src="layout/images/accueil/M.Y.E.png" alt="Ephraïm">
                        </div>
                        <h3 class="text-xl font-bold">MBOUMBA Y. Ephraïm</h3>
                        <p class="text-brand-gold text-sm font-medium mb-2">Développeur Front End</p>
                        <a href="tel:+24162630708" class="text-slate-400 hover:text-white text-sm transition">062 63 07 08</a>
                    </div>

                    <div class="group">
                        <div class="relative w-40 h-40 mx-auto mb-6">
                            <div class="absolute inset-0 bg-brand-gold rounded-full blur opacity-20 group-hover:opacity-40 transition"></div>
                            <img class="relative w-full h-full object-cover rounded-full border-4 border-slate-700 group-hover:border-brand-gold transition duration-300" src="layout/images/accueil/G.B.O..jpeg" alt="Owen">
                        </div>
                        <h3 class="text-xl font-bold">NGALOUBI B. Owen</h3>
                        <p class="text-brand-gold text-sm font-medium mb-2">Chef de Projet & Designer</p>
                        <a href="tel:+24162937194" class="text-slate-400 hover:text-white text-sm transition">062 93 71 94</a>
                    </div>

                    <div class="group">
                        <div class="relative w-40 h-40 mx-auto mb-6">
                            <div class="absolute inset-0 bg-brand-gold rounded-full blur opacity-20 group-hover:opacity-40 transition"></div>
                            <img class="relative w-full h-full object-cover rounded-full border-4 border-slate-700 group-hover:border-brand-gold transition duration-300" src="layout/images/accueil/saliou.png" alt="Saliou">
                        </div>
                        <h3 class="text-xl font-bold">SALIOU Baninou</h3>
                        <p class="text-brand-gold text-sm font-medium mb-2">Full Stack Dev</p>
                        <a href="tel:+24176375597" class="text-slate-400 hover:text-white text-sm transition">076 37 55 97</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">Localisation</h3>
                    <p>Libreville, Gabon<br>Quartier Batterie-IV (Pavillon)</p>
                </div>
                <div class="text-center">
                    <p class="text-sm">Copyright &copy; 2026 | ISI Gabon</p>
                    <p class="text-xs mt-2">Design et site fait par SMN</p>
                </div>
                <div class="md:text-right">
                    <h3 class="text-white font-bold text-lg mb-4">Contact</h3>
                    <div class="flex flex-col gap-2">
                        <a href="tel:+24174034444" class="hover:text-brand-gold transition">074 03 44 44</a>
                        <a href="https://www.isi-gabon.com/" class="hover:text-brand-gold transition">Site Officiel</a>
                        <a href="/admin" class="hover:text-brand-gold transition">Espace Admin</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // JS simple pour supprimer le loader proprement
        window.addEventListener("load", function() {
            const loader = document.getElementById("loader");
            loader.classList.add("loader-hidden");
            // Supprimer du DOM après l'animation pour libérer la mémoire
            setTimeout(() => {
                loader.style.display = "none";
            }, 600);
        });
    </script>
</body>
</html>
