<?php
use App\Connection;
use App\FormHelper;
use App\PasswordHelper;

Connection::sessionStarted();

$id = $_SESSION['admin'] ?? null;
if($id === null){
  header('Location: /admin');
  exit;
}

$layout = '../layout/';

$pdo = Connection::getPDO();

function recupe(string $dbname, $pdo):array{
    $queryrecupe = $pdo->query("SELECT * FROM {$dbname}");
    $queryrecupe->setFetchMode(PDO::FETCH_ASSOC);
    $recupe = $queryrecupe->fetchAll();
    return $recupe;
}

$Series = recupe('series',$pdo);
$Levels = recupe('levels',$pdo);
$Classes = recupe('classe',$pdo);
$Filieres = recupe('fields',$pdo);
$etablissements = recupe('school',$pdo);

// --- LOGIQUE TRAITEMENT FORMULAIRE (INCHANGE) ---
if(!empty($_POST)){
    
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $date = $_POST['date'];
        $place = $_POST['place'];
        $serie =(int) $_POST['serie'];
        $field =(int) $_POST['field'];
        $level_id = (int)$_POST['level'];
        $classe = (int)$_POST['classe'];
        $mail = $_POST['mail'];
        $profile = 'inconnue.png';
        $admin_id = $id;
        $school =(int) $_POST['school'];
    
        $chaineAleatoire = PasswordHelper::StrGenerate(10);
        $motDePasse = htmlentities($chaineAleatoire);
        $password = PasswordHelper::passwordHash($chaineAleatoire);
        $formHelper = new FormHelper($fname,$lname,$date,$place,$serie,$field,$level_id,$classe,$mail,$password,$admin_id,$school);
        $errorAdd =$formHelper->StudentValid();
        if(empty($errorAdd)){
            $emailIsNotdb = $pdo->query("SELECT COUNT(id) FROM students WHERE mail='{$mail}'");
            $emailCount = $emailIsNotdb->fetch();
            if($emailCount['COUNT(id)'] === 0){

                $date = date_create($_POST['date']);
                $date = date_format($date,"Y-m-d H:i:s");
                    $query = $pdo->prepare("INSERT INTO students (firstname, lastname, dateOfBirth, placeOfBirth,field_id, mail, password, profile,classe_id, serie_id, admin_id, level_id,school_id,MotDePasse) 
                                            VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)");
                                    $satement = $query->execute([
                                        $fname,
                                        $lname,
                                        $date,
                                        $place,
                                        $field,
                                        $mail,
                                        $password,
                                        $profile,
                                        $classe,
                                        $serie,
                                        $admin_id,
                                        $level_id,
                                        $school,
                                        $motDePasse
                                        ]);
                    if($satement === true){
                        $AddSuccess = "L'etudiant a ete ajoute dans la base de donnees.";
                        // Logique mail commentee conservee...
                    }else{
                        $noAdd = "Erreur : Etudiant non ajoute. Veuillez reessayer.";
                    }
            }else{
                $errorAdd['exitmail'] = "E-mail deja utilise. Utilisez une autre adresse mail !";
            }
        }else{
            if(empty($errorAdd['vide'])) {
                 // Si errorAdd n'est pas vide mais ne contient pas 'vide', on garde les erreurs specifiques
            } else {
                 $errorAdd['vide'] = "Veuillez completer tous les champs.";
            }
        }
}

// Recuperation admin name pour l'header
$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();

// Re-fetch classes pour etre sur (comme dans votre code original)
$Queryclasses = $pdo->query("SELECT * FROM  classe");
$Queryclasses->setFetchMode(PDO::FETCH_ASSOC);
$Classes = $Queryclasses->fetchAll();

$pageTitle = 'Ajouter un Etudiant | Admin';
$headerTitle = 'Ajouter un etudiant';
$activeMain = 'students';
$activeSub = 'students-add';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$extraHead = <<<HTML
<style>
    .form-input {
        width: 100%;
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
        padding: 0.625rem;
        background-color: #fff;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .form-input:focus {
        outline: none;
        border-color: #4F46E5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }
    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }
</style>
HTML;

ob_start();
?>
<div class="space-y-4 mb-6 max-w-5xl mx-auto">
    <?php if(!empty($AddSuccess)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm flex justify-between items-center" x-data="{show: true}" x-show="show">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <p class="text-green-700 font-medium"><?= $AddSuccess ?></p>
            </div>
            <button @click="show = false" class="text-green-500 hover:text-green-700">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(!empty($noAdd)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm flex justify-between items-center" x-data="{show: true}" x-show="show">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-red-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-red-700 font-medium"><?= $noAdd ?></p>
            </div>
            <button @click="show = false" class="text-red-500 hover:text-red-700">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(!empty($errorAdd)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm" x-data="{show: true}" x-show="show">
            <div class="flex justify-between items-start">
                <div class="flex">
                    <svg class="h-6 w-6 text-red-500 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <div>
                        <h3 class="text-red-800 font-medium">Erreurs lors de l'envoi :</h3>
                        <ul class="list-disc list-inside text-red-700 mt-1">
                            <?php foreach($errorAdd as $err): ?>
                                <li><?= $err ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <button @click="show = false" class="text-red-500 hover:text-red-700">&times;</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="max-w-5xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 lg:p-8 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900">Information du nouvel etudiant</h3>
        <p class="text-slate-500 text-sm mt-1">Remplissez le formulaire ci-dessous pour inscrire un eleve.</p>
    </div>

    <form action="" method="post" class="p-6 lg:p-8 space-y-8">
        
        <div>
            <h4 class="text-primary font-medium border-b pb-2 mb-6 uppercase text-xs tracking-wider">Informations Personnelles</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label for="fname" class="form-label">Prenom</label>
                    <input type="text" name="fname" id="fname" placeholder="Ex: Jean" class="form-input" value="<?= $_POST['fname'] ?? '' ?>" required>
                </div>

                <div>
                    <label for="lname" class="form-label">Nom</label>
                    <input type="text" name="lname" id="lname" placeholder="Ex: Dupont" class="form-input" value="<?= $_POST['lname'] ?? '' ?>" required>
                </div>

                <div>
                    <label for="date" class="form-label">Date de Naissance</label>
                    <input type="date" name="date" id="date" class="form-input" value="<?= $_POST['date'] ?? '' ?>" required>
                </div>

                <div>
                    <label for="place" class="form-label">Lieu de Naissance</label>
                    <input type="text" name="place" id="place" placeholder="Ex: Libreville" class="form-input" value="<?= $_POST['place'] ?? '' ?>" required>
                </div>

                <div class="md:col-span-2">
                    <label for="mail" class="form-label">Adresse E-mail</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" /><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" /></svg>
                        </div>
                        <input type="email" name="mail" id="mail" placeholder="etudiant@ecole.com" class="form-input pl-10" value="<?= $_POST['mail'] ?? '' ?>" required>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Le mot de passe sera genere et envoye a cette adresse.</p>
                </div>
            </div>
        </div>

        <div>
            <h4 class="text-primary font-medium border-b pb-2 mb-6 uppercase text-xs tracking-wider">Informations Academiques</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="school" class="form-label">Etablissement</label>
                    <select name="school" id="school" class="form-input">
                        <option value="">Selectionner...</option>
                        <?php foreach($etablissements as $school): ?>
                            <option value="<?= $school['id'] ?>" <?= (isset($_POST['school']) && $_POST['school'] == $school['id']) ? 'selected' : '' ?>>
                                <?= $school['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="level" class="form-label">Niveau</label>
                    <select name="level" id="level" class="form-input">
                        <option value="">Selectionner...</option>
                        <?php foreach($Levels as $level): ?>
                            <option value="<?= $level['id'] ?>" <?= (isset($_POST['level']) && $_POST['level'] == $level['id']) ? 'selected' : '' ?>>
                                <?= $level['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="serie" class="form-label">Serie</label>
                    <select name="serie" id="serie" class="form-input">
                        <option value="">Selectionner...</option>
                        <?php foreach($Series as $serie): ?>
                            <option value="<?= $serie['id'] ?>" <?= (isset($_POST['serie']) && $_POST['serie'] == $serie['id']) ? 'selected' : '' ?>>
                                <?= $serie['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="field" class="form-label">Filiere</label>
                    <select name="field" id="field" class="form-input">
                        <option value="">Selectionner...</option>
                        <?php foreach($Filieres as $field): ?>
                            <option value="<?= $field['id'] ?>" <?= (isset($_POST['field']) && $_POST['field'] == $field['id']) ? 'selected' : '' ?>>
                                <?= $field['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="classe" class="form-label">Classe Affectee</label>
                    <select name="classe" id="classe" class="form-input bg-primary/10 border-primary/30">
                        <option value="">Choisir la classe...</option>
                        <?php foreach($Classes as $classe): ?>
                            <option value="<?= $classe['id'] ?>" <?= (isset($_POST['classe']) && $_POST['classe'] == $classe['id']) ? 'selected' : '' ?>>
                                <?= $classe['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
        </div>

        <div class="pt-4 flex items-center justify-end gap-4 border-t border-gray-100">
            <button type="reset" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                Reinitialiser
            </button>
            <button type="submit" class="bg-primary hover:bg-primaryDark text-white px-8 py-2.5 rounded-lg shadow-md hover:shadow-lg transition-all font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                Enregistrer l'etudiant
            </button>
        </div>

    </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';

