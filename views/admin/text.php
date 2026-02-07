<?php
use App\Connection;
use App\Model\Student;

Connection::sessionStarted();

$id = $_SESSION['admin'] ?? null;
if($id === null){
  header('Location: /admin');
  exit;
}

$pdo = Connection::getPDO();

// --- LOGIQUE PHP (Conservee de l'original) ---

$classeID = null;
$classeC = ['name' => ''];

if(!empty($_GET['classeID'])){
    $classeID = htmlentities((int)$_GET['classeID']);
    $queryC = $pdo->prepare("SELECT name FROM classe WHERE id= ?");
    $queryC->execute([$classeID]);
    $queryC->setFetchMode(PDO::FETCH_ASSOC);
    $classeC = $queryC->fetch();
}

$query = $pdo->prepare("SELECT * FROM students WHERE classe_id = ?");
$query->execute([$classeID]);
$query->setFetchMode(PDO::FETCH_CLASS, Student::class);
$students = $query->fetchAll();

// Traitement Upload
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
                $extensionFile = strtolower($fileInfo['extension']);
                $autorizeExtension = 'pdf';
                
                if($extensionFile == $autorizeExtension){
                    $bullName = "bull-".$nameSem;
                    $bullExits = "SELECT COUNT(id) FROM bulletin WHERE student_id = {$studentId}";
                    $queryVerify = $pdo->query($bullExits)->fetch();
                    
                    if( $queryVerify['COUNT(id)'] !== 0){
                        if(move_uploaded_file($tempName, $pathBull.$bullName.'.pdf') and $pdo->query("UPDATE bulletin SET bulletin{$numberSemestre} = '{$bullName}' WHERE student_id = $studentId;")){
                            $SuccessUpload = 'Bulletin enregistre avec succes.';
                        }else{
                            $errorUpload = 'Erreur lors de l\'enregistrement.';
                        }
                    }else{
                        if(move_uploaded_file($tempName, $pathBull.$bullName.'.pdf') and $pdo->query("INSERT INTO bulletin(bulletin{$numberSemestre},student_id) VALUES('{$bullName}',{$studentId})")){
                            $SuccessUpload = 'Bulletin enregistre avec succes.';
                        }else{
                            $errorUpload = 'Erreur lors de l\'enregistrement.';
                        }
                    }
                }else{
                    $errorUpload = 'Le format doit etre PDF.';
                }
            }else{
                $errorUpload = 'Fichier trop volumineux (Max 2Mo).';
            }
        }else{
            $errorUpload = 'Fichier introuvable.';
        }
    }else{
        $errorUpload = 'Erreur upload ou fichier trop lourd.';
    }
}

// Traitement Delete
if(isset($_POST['delete'])){
    $nameSem = $_POST['semestre'];
    $numberSemestre =  explode('-',$nameSem)[0];
    $studentId = explode('-',$nameSem)[1];
    $bullName = "bull-".$nameSem;
    
    $bullExits = "SELECT COUNT(id) FROM bulletin WHERE  bulletin{$numberSemestre} = '{$bullName}'";
    $queryVerify = $pdo->query($bullExits)->fetch();

    if($queryVerify['COUNT(id)'] !== 0){
        $fileName = dirname(__DIR__).DIRECTORY_SEPARATOR.'data'.DIRECTORY_SEPARATOR.'bulletin'.DIRECTORY_SEPARATOR.'bull-'.$numberSemestre.'-'.$studentId.'.pdf';
        $queryDelete = $pdo->query("UPDATE bulletin SET bulletin{$numberSemestre} = NULL WHERE student_id = $studentId");
        
        if($queryDelete){
            if(file_exists($fileName)) unlink($fileName);
            $DeleteSuccess = "Le Bulletin du semestre {$numberSemestre} a ete supprime.";
        }else{
            $errorDelete = "Une erreur s'est produite lors de la suppression.";
        }
    }else{
        $errorDelete = "Il n'y a pas de bulletin a supprimer pour ce semestre.";
    }
}

// Donnees Admin & Sidebar
$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();
$Classes = $pdo->query("SELECT * FROM classe")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Gestion des Etudiants | Admin';
$headerTitle = !empty($classeC['name'])
    ? 'Etudiants <span class="text-primary font-normal">/ ' . htmlspecialchars($classeC['name']) . '</span>'
    : 'Liste des Etudiants';
$activeMain = $classeID ? 'classes' : 'students';
$activeSub = $classeID ? ('classe-' . $classeID) : 'students-list';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$showLoader = true;

ob_start();
?>
<div class="space-y-4 mb-6">
    <?php if(!empty($SuccessUpload) || !empty($DeleteSuccess)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm flex justify-between items-center" x-data="{show: true}" x-show="show">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <p class="text-green-700 font-medium"><?= $SuccessUpload ?? $DeleteSuccess ?></p>
            </div>
            <button @click="show = false" class="text-green-500 hover:text-green-700">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(!empty($errorUpload) || !empty($errorDelete)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm flex justify-between items-center" x-data="{show: true}" x-show="show">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-red-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-red-700 font-medium"><?= $errorUpload ?? $errorDelete ?></p>
            </div>
            <button @click="show = false" class="text-red-500 hover:text-red-700">&times;</button>
        </div>
    <?php endif; ?>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-slate-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold text-center w-16">ID</th>
                    <th class="px-6 py-4 font-semibold">Nom & Prenom</th>
                    <th class="px-6 py-4 font-semibold text-center">Naissance</th>
                    <th class="px-6 py-4 font-semibold text-center">Filiere</th>
                    <th class="px-6 py-4 font-semibold text-center">Mot de passe</th>
                    <th class="px-6 py-4 font-semibold text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-slate-700">
                <?php if(empty($students)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400 italic">Aucun etudiant trouve dans cette classe.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($students as $student): ?>
                    
                        <?php 
                            $idfield = (int)$student->getField();
                            $fieldQuery = $pdo->query("SELECT name FROM fields WHERE id ={$idfield}");
                            $fieldname = $fieldQuery->fetch(PDO::FETCH_ASSOC);
                            $nomFiliere = $fieldname['name'] ?? '-';
                        ?>
                        
                        <tr class="hover:bg-slate-50 transition-colors" x-data="{ modalAdd: false, modalDelete: false }">
                            <td class="px-6 py-4 text-center text-slate-500 font-mono"><?= $student->getID() ?></td>
                            <td class="px-6 py-4 font-medium text-slate-900">
                                <?= $student->getFirstname() ?> <span class="uppercase"><?= $student->getLastname() ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div><?= $student->getDateOfBirth() ?></div>
                                <div class="text-xs text-slate-400"><?= $student->getplaceOfBirth() ?></div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/20 text-primaryDark">
                                    <?= $nomFiliere ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-xs text-slate-500">
                                <?= $student->getMotdepasse() ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center gap-2">
                                    <button @click="modalAdd = true" class="p-2 text-primary hover:bg-primary/10 rounded-full transition-colors" title="Ajouter Bulletin">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </button>
                                    
                                    <button @click="modalDelete = true" class="p-2 text-red-500 hover:bg-red-50 rounded-full transition-colors" title="Supprimer Bulletin">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <div x-show="modalAdd" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <div x-show="modalAdd" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="modalAdd = false" aria-hidden="true"></div>
                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                        <div x-show="modalAdd" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                                            <form action="" method="POST" enctype="multipart/form-data">
                                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                    <div class="sm:flex sm:items-start">
                                                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-primary/20 sm:mx-0 sm:h-10 sm:w-10">
                                                            <svg class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                                        </div>
                                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                            <h3 class="text-lg leading-6 font-medium text-gray-900">Ajouter un Bulletin</h3>
                                                            <p class="text-sm text-gray-500 mb-4">Pour <?= $student->getFirstname() ?> <?= $student->getLastname() ?></p>
                                                            
                                                            <div class="space-y-4">
                                                                <div>
                                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fichier (PDF)</label>
                                                                    <input type="file" name="bulletin" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors" required>
                                                                </div>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Semestre</label>
                                                                    <select name="semestre" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border p-2">
                                                                        <?php for($i=1; $i<=6; $i++): ?>
                                                                            <option value="<?= $i ?>-<?= $student->getID() ?>">Semestre <?= $i ?></option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                                                    <button type="submit" name="ajouter" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primaryDark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">Enregistrer</button>
                                                    <button type="button" @click="modalAdd = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Annuler</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div x-show="modalDelete" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <div x-show="modalDelete" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="modalDelete = false" aria-hidden="true"></div>
                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                        <div x-show="modalDelete" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                                            <form action="" method="POST" onsubmit="return confirm('Confirmer la suppression definitive ?')">
                                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                    <div class="sm:flex sm:items-start">
                                                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                        </div>
                                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                            <h3 class="text-lg leading-6 font-medium text-gray-900">Supprimer un Bulletin</h3>
                                                            <p class="text-sm text-gray-500 mb-4">Selectionnez le semestre pour <?= $student->getFirstname() ?>.</p>
                                                            
                                                            <div>
                                                                <select name="semestre" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 border p-2">
                                                                    <?php for($i=1; $i<=6; $i++): ?>
                                                                        <option value="<?= $i ?>-<?= $student->getID() ?>">Semestre <?= $i ?></option>
                                                                    <?php endfor; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                                                    <button type="submit" name="delete" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">Supprimer</button>
                                                    <button type="button" @click="modalDelete = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Annuler</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';

