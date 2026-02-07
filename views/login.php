<?php
use App\Connection;
use App\Model\Student;
use App\PasswordHelper;

Connection::sessionStarted();
$id = $_SESSION['student'] ?? null;
if($id !== null){
  header('Location: /student/'.$id);
  exit;
}

$title = 'Connexion | ISI Bulletin';
$error = null;
$vide = 'Complétez tous les champs';

if(!empty($_POST)){
    $identifiant = $_POST['mail'];
    $password = htmlentities($_POST['password']);

    if(!empty($identifiant) && !empty($password)){
        if(filter_var($identifiant, FILTER_VALIDATE_EMAIL)){
            $pdo = Connection::getPDO();
            $query = $pdo->prepare("SELECT * FROM students WHERE mail=:mail");
            $query->execute(['mail'=>$identifiant]);
            $query->setFetchMode(PDO::FETCH_CLASS, Student::class);
            $student = $query->fetch();
            
            if($student && password_verify($password, $student->getPassword())){
                $_SESSION['student'] = $student->getID();
                header('Location: /student/'.$student->getID());
                exit;
            } else {
                $error = 'Identifiants incorrects';
            }
        } else {
            $error = 'Format d\'email invalide';
        }
    } else {
        $error = $vide;
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>

    <link rel="shortcut icon" href="layout/images/favicon/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: { gold: '#d0ac34' }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-slate-900 text-white selection:bg-brand-gold selection:text-black">

<!-- Loader -->
<div id="loader" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950">
    <div class="flex flex-col items-center">
        <img src="layout/load-gif.gif" class="w-16 h-16 mb-4" alt="loading">
        <p class="text-slate-400 animate-pulse text-sm">Chargement...</p>
    </div>
</div>

<!-- Background -->
<div class="min-h-screen flex items-center justify-center px-4 relative overflow-hidden">
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-brand-gold/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>

    <!-- Card -->
    <div class="relative w-full max-w-md bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <img src="layout/images/ISI.png" class="h-16 mx-auto mb-4" alt="ISI">
            <h1 class="text-2xl font-bold">Espace Étudiant</h1>
            <p class="text-slate-300 text-sm mt-1">Connexion sécurisée</p>
        </div>

        <?php if($error): ?>
            <div class="mb-6 text-sm text-red-400 bg-red-500/10 border border-red-500/20 rounded-lg p-3 text-center">
                <?=$error?>
            </div>
        <?php endif; ?>

        <form action="" method="post" class="space-y-5">
            <div>
                <label for="mail" class="text-sm text-slate-300">Identifiant (Email)</label>
                <input type="email" name="mail" id="mail"
                       value="<?= isset($identifiant) ? htmlentities($identifiant) : '' ?>"
                       placeholder="nom@exemple.com"
                       class="mt-1 w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-brand-gold">
            </div>

            <div>
                <label for="password" class="text-sm text-slate-300">Mot de passe</label>
                <input type="password" name="password" id="password"
                       placeholder="••••••••"
                       class="mt-1 w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-brand-gold">
            </div>

            <button type="submit"
                    class="w-full py-3 mt-2 bg-brand-gold text-black font-semibold rounded-lg hover:bg-yellow-500 transition shadow-lg">
                Se connecter
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between text-xs text-slate-400">
            <a href="/" class="hover:text-brand-gold transition">Retour à l'accueil</a>
            <span>© <?=date('Y')?> ISI Gabon – Accès réservé</span>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", () => {
        const loader = document.getElementById("loader");
        loader.classList.add("opacity-0");
        setTimeout(() => loader.remove(), 600);
    });
</script>

</body>
</html>

