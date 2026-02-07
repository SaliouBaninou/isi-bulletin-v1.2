<?php
$pageTitle = $pageTitle ?? 'Administration';
$headerTitle = $headerTitle ?? '';
$showSearch = $showSearch ?? false;
$showLoader = $showLoader ?? false;
$showAdminNameText = $showAdminNameText ?? false;
$activeMain = $activeMain ?? '';
$activeSub = $activeSub ?? '';
$mainClass = $mainClass ?? 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$extraHead = $extraHead ?? '';
$searchAction = $searchAction ?? ('admin-' . ($id ?? '') . '/search');

$adminDisplayName = $adminName['name'] ?? '';
$adminInitial = substr($adminDisplayName !== '' ? $adminDisplayName : 'A', 0, 1);

$Classes = $Classes ?? [];

$navBase = 'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors';
$navActive = 'bg-primary text-white shadow-lg shadow-yellow-500/30';
$navInactive = 'text-slate-400 hover:text-white hover:bg-slate-800';
$submenuBase = 'block py-2 text-sm transition-colors';
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#d0ac34',
                        primaryDark: '#b89628',
                        dark: '#0f172a',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        <?php if ($showLoader): ?>
        .loader-container { position: fixed; inset: 0; z-index: 50; background: white; display: flex; justify-content: center; align-items: center; transition: opacity 0.5s ease, visibility 0.5s; }
        .loader-hidden { opacity: 0; visibility: hidden; }
        .spinner { width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #4F46E5; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        <?php endif; ?>
    </style>
    <?= $extraHead ?>
</head>
<body class="bg-gray-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <?php if ($showLoader): ?>
    <div class="loader-container" id="loader">
        <div class="spinner"></div>
    </div>
    <?php endif; ?>

    <div class="flex h-screen overflow-hidden">

        <aside class="absolute inset-y-0 left-0 z-30 w-64 bg-slate-950 text-white transform transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 border-r border-primary/20"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex items-center justify-center h-20 border-b border-slate-800">
                <div class="flex items-center gap-2 font-bold text-xl tracking-wide">
                    <span class="text-primary">ISI</span> ADMIN
                </div>
            </div>

            <nav class="mt-8 px-4 space-y-2">
                <a href="/admin-<?= $_SESSION['admin'] ?? '' ?>" class="<?= $navBase ?> <?= $activeMain === 'dashboard' ? $navActive : $navInactive ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span>Tableau de bord</span>
                </a>

                <a href="/admin/addUser" class="<?= $navBase ?> <?= $activeMain === 'students' ? $navActive : $navInactive ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span>Gestion Etudiants</span>
                </a>

                <div x-data="{ open: <?= $activeMain === 'classes' ? 'true' : 'false' ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 <?= $activeMain === 'classes' ? $navActive : $navInactive ?> rounded-lg transition-colors">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span>Classes</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" class="pl-12 space-y-1 mt-1">
                        <?php if (!empty($Classes)): ?>
                            <?php foreach ($Classes as $classe): ?>
                                <?php $classeKey = 'classe-' . $classe['id']; ?>
                                <a href="/admin/classe?classeID=<?= $classe['id'] ?>" class="<?= $submenuBase ?> <?= $activeSub === $classeKey ? 'text-white font-medium' : 'text-slate-500 hover:text-white' ?>"><?= $classe['name'] ?></a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="block py-2 text-sm text-slate-600">Aucune classe</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div x-data="{ open: <?= $activeMain === 'settings' ? 'true' : 'false' ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 <?= $activeMain === 'settings' ? $navActive : $navInactive ?> rounded-lg transition-colors">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.370-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span>Parametres</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" class="pl-12 space-y-1 mt-1">
                        <a href="/admin/addClasse" class="<?= $submenuBase ?> <?= $activeSub === 'settings-classe' ? 'text-white font-medium' : 'text-slate-500 hover:text-white' ?>">Ajouter Classe</a>
                        <a href="/admin/addLevel" class="<?= $submenuBase ?> <?= $activeSub === 'settings-level' ? 'text-white font-medium' : 'text-slate-500 hover:text-white' ?>">Ajouter Niveau</a>
                        <a href="/admin/addSerie" class="<?= $submenuBase ?> <?= $activeSub === 'settings-serie' ? 'text-white font-medium' : 'text-slate-500 hover:text-white' ?>">Ajouter Serie</a>
                        <a href="/admin/addField" class="<?= $submenuBase ?> <?= $activeSub === 'settings-field' ? 'text-white font-medium' : 'text-slate-500 hover:text-white' ?>">Ajouter Filiere</a>
                    </div>
                </div>
            </nav>

            <div class="absolute bottom-0 w-full p-4 backdrop-blur border-t border-primary/10">
                <a href="/admin/logout" class="group flex items-center justify-between gap-3 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-200 hover:text-white hover:bg-red-500/20 hover:border-red-400 transition-all shadow-sm">
                    <span class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-300 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span class="font-semibold">Deconnexion</span>
                    </span>
                    <span class="text-xs text-red-300/80 group-hover:text-white/80">Quitter</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8">
                <button @click="sidebarOpen = true" class="text-slate-500 focus:outline-none lg:hidden">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>

                <?php if ($showSearch): ?>
                    <form method="post" action="<?= $searchAction ?>" class="hidden md:flex relative w-96">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </span>
                        <input type="text" name="qname" placeholder="Rechercher un etudiant..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                    </form>
                <?php else: ?>
                    <h2 class="text-xl font-bold text-slate-800"><?= $headerTitle ?></h2>
                <?php endif; ?>

                <div class="flex items-center gap-4">
                    <?php if ($showAdminNameText && $adminDisplayName !== ''): ?>
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-slate-800"><?= $adminDisplayName ?></p>
                            <p class="text-xs text-slate-500">Administrateur</p>
                        </div>
                    <?php endif; ?>
                    <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center text-primary font-bold">
                        <?= $adminInitial ?>
                    </div>
                </div>
            </header>

            <main class="<?= $mainClass ?>">
                <?= $content ?? '' ?>
            </main>
        </div>

        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"></div>
    </div>

    <?php if ($showLoader): ?>
    <script>
        window.addEventListener("load", function() {
            const loader = document.getElementById("loader");
            loader.classList.add("loader-hidden");
            setTimeout(() => loader.style.display = "none", 500);
        });
    </script>
    <?php endif; ?>
</body>
</html>
