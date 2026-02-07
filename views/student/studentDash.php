<?php
use App\Connection;
use App\Model\Student;
use App\PasswordHelper;

Connection::sessionStarted();

$id = $_SESSION['student'] ?? null;
if($id === null){
  header('Location: /');
  exit;
}
$pdo = Connection::getPDO();

$query = $pdo->prepare("SELECT stdt.id, stdt.firstname, stdt.lastname, stdt.dateOfBirth, stdt.placeOfBirth,
                        stdt.mail, stdt.password, stdt.profile, cls.name as classe_id ,
                        fds.name as field_id, srs.name as serie_id, scl.name as school_id, lvl.name as level_id
                        FROM  students stdt  
                        JOIN classe cls ON stdt.classe_id = cls.id
                        JOIN fields fds ON stdt.field_id = fds.id
                        JOIN series srs ON stdt.serie_id = srs.id
                        JOIN school scl ON stdt.school_id = scl.id
                        JOIN levels lvl ON stdt.level_id = lvl.id
                        WHERE stdt.id =:id");
$query->execute(['id'=>$id]);
$query->setFetchMode(PDO::FETCH_CLASS, Student::class);
/** @var Student|null */
$student = $query->fetch();

$queryBull = $pdo->query("SELECT * FROM bulletin WHERE student_id ={$student->getID()}");
$queryBull->setFetchMode(PDO::FETCH_ASSOC);
$bulletin = $queryBull->fetch();

$title = 'Mon Espace | ISI';

// Traitements PHP (Idem précédent)
if(isset($_POST['PasswordModify'])){
    $userId = htmlentities($_POST['studentID']);
    $newPassword = PasswordHelper::passwordHash(htmlentities($_POST['newPassword']));
    $newNoHash = htmlentities($_POST['newPassword']);
    if(!empty($newPassword)){
        $pdo->prepare("UPDATE students SET password = ?, motDePasse=? WHERE id = ?")->execute([$newPassword, $newNoHash, $userId]);
        $success = "Mot de passe mis à jour !";
    }
}

if(isset($_POST['ProfileModify']) && isset($_FILES['newProfile']) && $_FILES['newProfile']['error'] == 0){
    $path = dirname(__DIR__,2).'/public/layout/images/profiles/';
    $ext = strtolower(pathinfo($_FILES['newProfile']['name'], PATHINFO_EXTENSION));
    if(in_array($ext, ['png','jpg','jpeg'])){
        $name = "profile-".$student->getID().'.'.$ext;
        if(move_uploaded_file($_FILES['newProfile']['tmp_name'], $path.$name)){
            $pdo->query("UPDATE students SET profile = '{$name}' WHERE id ={$student->getID()}");
            header("Location: /student/".$student->getID());
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

    <nav class="glass sticky top-0 z-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="../layout/images/ISI.png" class="h-10 w-auto" alt="Logo">
                    <span class="font-bold text-xl hidden sm:block tracking-tight">ISI <span class="text-[#d0ac34]">BULLETIN</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-600 hidden md:block">Session : <?=date('Y')?>/<?=date('Y')+1?></span>
                    <a href="/student/logout" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 hover:text-white transition-all">
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        
        <?php if(isset($success)): ?>
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm rounded-r-lg flex justify-between items-center">
                <span><?=$success?></span>
                <button onclick="this.parentElement.remove()" class="text-xl">&times;</button>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="h-24 bg-gradient-to-r from-[#d0ac34] to-[#b89628]"></div>
                    <div class="px-6 pb-6">
                        <div class="relative -mt-12 mb-4 flex justify-center">
                            <img src="<?='../layout/images/profiles/'.($student->profile() ?? 'inconnue.png')?>" 
                                 class="w-24 h-24 rounded-full border-4 border-white object-cover shadow-md bg-white">
                            <button onclick="toggleModal('modal-photo')" class="absolute bottom-0 right-1/2 translate-x-12 bg-white p-2 rounded-full shadow-lg border border-slate-100 hover:text-[#d0ac34]">
                                📷
                            </button>
                        </div>
                        <div class="text-center mb-6">
                            <h2 class="text-xl font-bold text-slate-800"><?=$student->getFirstName()?> <?=$student->getLastName()?></h2>
                            <p class="text-sm text-slate-500"><?=$student->getIdentifiant()?></p>
                        </div>
                        
                        <div class="space-y-3 border-t border-slate-100 pt-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">École</span>
                                <span class="font-semibold"><?=$student->getSchool()?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Niveau</span>
                                <span class="font-semibold"><?=$student->getLevel()?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Filière</span>
                                <span class="font-semibold text-right"><?=$student->getfield()?></span>
                            </div>
                        </div>

                        <button onclick="toggleModal('modal-pass')" class="w-full mt-6 py-3 px-4 border border-slate-200 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-colors flex items-center justify-center gap-2">
                            <span>🔑</span> Modifier le mot de passe
                        </button>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-slate-800">Mes Bulletins</h3>
                            <p class="text-slate-500 text-sm">Accédez à vos relevés de notes par semestre</p>
                        </div>
                        <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Académique</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php 
                        $semestres = [1,2,3,4,5,6,7,8,9,10];
                        foreach($semestres as $s): 
                            $key = 'bulletin'.$s;
                            $exists = !empty($bulletin[$key]);
                        ?>
                        <div class="group relative p-4 rounded-xl border <?= $exists ? 'border-slate-200 hover:border-[#d0ac34] bg-white' : 'border-dashed border-slate-200 bg-slate-50/50' ?> transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-lg flex items-center justify-center text-xl <?= $exists ? 'bg-amber-50 text-[#d0ac34]' : 'bg-slate-100 text-slate-400' ?>">
                                    <?= $exists ? '📄' : '🔒' ?>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-800 text-sm">Semestre <?=$s?></h4>
                                    <p class="text-xs text-slate-500"><?= $exists ? 'Disponible au téléchargement' : 'Indisponible' ?></p>
                                </div>
                                <?php if($exists): ?>
                                    <a href="<?=$bulletin[$key]?>" target="_blank" class="absolute inset-0 z-10"></a>
                                    <div class="text-slate-400 group-hover:text-[#d0ac34] transition-colors">
                                        →
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="modal-photo" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <h3 class="text-xl font-bold mb-4">Changer ma photo</h3>
            <form action="" method="post" enctype="multipart/form-data">
                <input type="file" name="newProfile" class="w-full border p-2 rounded-lg mb-4 text-sm" required>
                <input type="hidden" name="studentID" value="<?=$student->getID()?>">
                <div class="flex gap-3">
                    <button type="button" onclick="toggleModal('modal-photo')" class="flex-1 py-2 bg-slate-100 rounded-lg font-semibold">Annuler</button>
                    <button type="submit" name="ProfileModify" class="flex-1 py-2 bg-[#d0ac34] text-white rounded-lg font-semibold shadow-md">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-pass" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <h3 class="text-xl font-bold mb-4">Nouveau mot de passe</h3>
            <form action="" method="post">
                <input type="password" name="newPassword" placeholder="Entrez le nouveau mot de passe" class="w-full border p-3 rounded-xl mb-4 focus:ring-2 focus:ring-[#d0ac34] outline-none transition-all" required>
                <input type="hidden" name="studentID" value="<?=$student->getID()?>">
                <div class="flex gap-3">
                    <button type="button" onclick="toggleModal('modal-pass')" class="flex-1 py-2 bg-slate-100 rounded-lg font-semibold">Fermer</button>
                    <button type="submit" name="PasswordModify" class="flex-1 py-2 bg-[#d0ac34] text-white rounded-lg font-semibold shadow-md">Modifier</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden');
        }
    </script>
</body>
</html>
