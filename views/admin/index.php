<?php
use App\Connection;
use App\Model\Student;

// --- LOGIQUE PHP CONSERVEE (RIEN NE CHANGE ICI) ---
Connection::sessionStarted();

$id = $_SESSION['admin'] ?? null;
if($id === null){
  header('Location: /admin');
  exit;
}

$pdo = Connection::getPDO();
$pdo->query("SET NAMES UTF8");
$layout = '../layout/';

// Traitement Upload Bulletin
if(isset($_POST['ajouter'])){
    $nameSem = $_POST['semestre'];
    $numberSemestre =  explode('-',$nameSem)[0];
    $studentId = explode('-',$nameSem)[1];
    if(isset($_FILES['bulletin']) && $_FILES['bulletin']['error'] == 0){
        $pathBull =  dirname(__DIR__).'/data/bulletin/';
        $tempName = $_FILES['bulletin']['tmp_name'];
        if(is_uploaded_file($tempName)){
            if($_FILES['bulletin']['size']  < 2000000){
                $fileName =  $_FILES['bulletin']['name'];
                $fileInfo = pathinfo($fileName);
                $extensionFile = $fileInfo['extension'];
                $extensionFile = strtolower($extensionFile);
                $autorizeExtension = 'pdf';
                
                if($extensionFile == $autorizeExtension){
                    $bullName = "bull-".$nameSem;
                    $bullExits = "SELECT COUNT(id) FROM bulletin WHERE student_id = {$studentId}";
                    $queryVerify = $pdo->query($bullExits)->fetch();
                    if( $queryVerify['COUNT(id)'] !==0){
                        if(move_uploaded_file($tempName, $pathBull.$bullName.'.pdf') and $pdo->query("UPDATE bulletin SET bulletin{$numberSemestre} = '{$bullName}' WHERE student_id = $studentId;")){
                            $SuccessUpload = 'Bulletin enregistre avec succes';
                        }else{ $errorUpload = 'Erreur lors de l\'enregistrement'; }
                    }else{
                        if(move_uploaded_file($tempName, $pathBull.$bullName.'.pdf') and $pdo->query("INSERT INTO bulletin(bulletin{$numberSemestre},student_id) VALUES('{$bullName}',{$studentId})")){
                            $SuccessUpload = 'Bulletin enregistre avec succes';
                        }else{ $errorUpload = 'Erreur lors de l\'enregistrement'; }
                    }
                }else{ $errorUpload = 'Le format utilise doit etre PDF'; }
            }else{ $errorUpload = 'Fichier trop volumineux'; }
        }else{ $errorUpload = 'Fichier introuvable, reessayez'; }
    }else{ $errorUpload = 'Erreur upload (fichier trop lourd ?)'; }
}

// Traitement Suppression
if(isset($_POST['delete'])){
    $nameSem = $_POST['semestre'];
    $numberSemestre =  explode('-',$nameSem)[0];
    $studentId = explode('-',$nameSem)[1];
    $bullName = "bull-".$nameSem;
    $bullExits = "SELECT COUNT(id) FROM bulletin WHERE  bulletin{$numberSemestre} = '{$bullName}'";
    $queryVerify = $pdo->query($bullExits)->fetch();

    if($queryVerify['COUNT(id)']!==0){
        $fileName = dirname(__DIR__).DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'bulletin'.DIRECTORY_SEPARATOR.'bull-'.$numberSemestre.'-'.$studentId.'.pdf';
        $queryDelete = $pdo->query("UPDATE bulletin SET bulletin{$numberSemestre} = NULL WHERE student_id = $studentId");
        if($queryDelete and unlink($fileName)){
            $DeleteSuccess = "Bulletin semestre {$numberSemestre} supprime";
        }else{ $errorDelete = "Erreur suppression"; }
    }else{ $errorDelete = "Aucun bulletin a supprimer"; }
}

// Recuperation des donnees pour l'affichage
$Queryclasses = $pdo->query("SELECT * FROM  classe");
$Queryclasses->setFetchMode(PDO::FETCH_ASSOC);
$Classes = $Queryclasses->fetchAll();

$nmrstudent = $pdo->query("SELECT COUNT(id) FROM students")->fetch(); 
$nmbrsClasse = $pdo->query("SELECT COUNT(id) FROM classe")->fetch(); 
$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();

$pageTitle = 'Dashboard Admin | ISI';
$showSearch = true;
$showAdminNameText = true;
$activeMain = 'dashboard';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8';
$showLoader = true;

ob_start();
?>
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Vue d'ensemble</h1>
    <p class="text-slate-500 mt-1">Bienvenue sur votre espace de gestion.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
    
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-blue-50 text-blue-600 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Etudiants</p>
            <h4 class="text-2xl font-bold text-slate-800 mt-1"><?= $nmrstudent['COUNT(id)'] ?></h4>
            <span class="text-xs text-green-500 flex items-center gap-1 mt-1">
                <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span> Inscrits sur le site
            </span>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-purple-50 text-purple-600 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Classes</p>
            <h4 class="text-2xl font-bold text-slate-800 mt-1"><?= $nmbrsClasse['COUNT(id)'] ?></h4>
            <span class="text-xs text-purple-500 flex items-center gap-1 mt-1">
                <span class="w-2 h-2 rounded-full bg-purple-500 inline-block"></span> Sections actives
            </span>
        </div>
    </div>

</div>

<div class="mt-8 bg-gradient-to-r from-primary to-primaryDark rounded-xl p-8 text-white shadow-lg">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold mb-2">Gestion Rapide</h2>
            <p class="text-yellow-100 mb-6 max-w-lg">Gerez les etudiants, ajoutez des bulletins ou configurez les nouvelles classes directement depuis le menu.</p>
            <a href="/admin/addUser" class="bg-white text-primary font-semibold py-2 px-6 rounded-lg shadow-sm hover:bg-gray-100 transition">Ajouter un etudiant</a>
        </div>
        <div class="hidden md:block opacity-80">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';

