<?php
use App\Connection;
use App\Model\Student;

Connection::sessionStarted();
$id = $_SESSION['admin'] ?? null;
if ($id === null) {
    header('Location: /admin');
    exit;
}

$pdo = Connection::getPDO();

// Initialisation
$students = [];
$errorMsg = null;
$successMsg = null;

function multipleExplode($separateurs, $chaine) {
    $leseparateur = end($separateurs);
    foreach ($separateurs as $separateur) {
        $chaine = str_replace($separateur, $leseparateur, $chaine);
    }
    return explode($leseparateur, $chaine);
}

// --- LOGIQUE PHP CONSERVEE ---

// Logique d'Upload
if (isset($_POST['ajouter'])) {
    $parts = explode('-', $_POST['semestre']);
    if (count($parts) === 2) {
        $numSem = (int)$parts[0];
        $studId = (int)$parts[1];
        if ($numSem >= 1 && $numSem <= 6 && isset($_FILES['bulletin']) && $_FILES['bulletin']['error'] == 0) {
            $path = dirname(__DIR__) . '/data/bulletin/';
            if (!is_dir($path)) mkdir($path, 0777, true);
            
            $ext = strtolower(pathinfo($_FILES['bulletin']['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf' && $_FILES['bulletin']['size'] < 2000000) {
                $bullName = "bull-{$numSem}-{$studId}";
                if (move_uploaded_file($_FILES['bulletin']['tmp_name'], $path . $bullName . '.pdf')) {
                    $col = "bulletin" . $numSem;
                    $exists = $pdo->prepare("SELECT COUNT(id) FROM bulletin WHERE student_id = ?");
                    $exists->execute([$studId]);
                    
                    if ($exists->fetchColumn() > 0) {
                        $sql = "UPDATE bulletin SET $col = ? WHERE student_id = ?";
                    } else {
                        $sql = "INSERT INTO bulletin ($col, student_id) VALUES (?, ?)";
                    }
                    $pdo->prepare($sql)->execute([$bullName, $studId]);
                    $successMsg = "Bulletin S$numSem enregistre avec succes.";
                }
            } else { $errorMsg = "Fichier invalide (PDF uniquement, < 2Mo)."; }
        }
    }
}

// Logique de Suppression
if (isset($_POST['delete'])) {
    $parts = explode('-', $_POST['semestre']);
    $numSem = (int)$parts[0];
    $studId = (int)$parts[1];
    $col = "bulletin" . $numSem;
    
    $stmt = $pdo->prepare("SELECT $col FROM bulletin WHERE student_id = ?");
    $stmt->execute([$studId]);
    $file = $stmt->fetchColumn();
    
    if ($file) {
        $pdo->prepare("UPDATE bulletin SET $col = NULL WHERE student_id = ?")->execute([$studId]);
        @unlink(dirname(__DIR__) . "/data/bulletin/$file.pdf");
        $successMsg = "Bulletin supprime avec succes.";
    }
}

// Recherche
if (!empty($_POST['qname']) && strlen($_POST['qname']) === 10) {
    $d = multipleExplode(['-', '.', '/', ' '], $_POST['qname']);
    if (count($d) === 3) {
        $searchDate = "{$d[2]}-{$d[1]}-{$d[0]} 00:00:00";
        $query = $pdo->prepare("SELECT * FROM students WHERE dateOfBirth = ?");
        $query->execute([$searchDate]);
        $students = $query->fetchAll(PDO::FETCH_CLASS, Student::class);
    }
}

$Classes = $pdo->query("SELECT * FROM classe")->fetchAll(PDO::FETCH_ASSOC);
$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();

$pageTitle = 'Admin ISI - Gestion Etudiants';
$headerTitle = 'Gestion des Bulletins';
$activeMain = 'students';
$activeSub = 'students-list';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$extraHead = <<<HTML
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    .modal { transition: opacity 0.25s ease; }
    .modal-active { overflow-x: hidden; overflow-y: visible !important; }
</style>
HTML;

ob_start();
?>
<?php if($successMsg): ?>
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 flex items-center gap-3 shadow-sm rounded-r-lg animate-fade-in-down">
        <i data-lucide="check-circle" class="w-5 h-5"></i> <?= $successMsg ?>
    </div>
<?php endif; ?>

<?php if($errorMsg): ?>
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 flex items-center gap-3 shadow-sm rounded-r-lg animate-fade-in-down">
        <i data-lucide="alert-circle" class="w-5 h-5"></i> <?= $errorMsg ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <div class="p-6 border-b border-gray-100 bg-gray-50/50 sm:flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Gestion des Bulletins</h1>
            <p class="text-sm text-gray-500 mt-1">Recherchez un etudiant par date de naissance pour gerer ses documents.</p>
        </div>
        
        <form action="" method="POST" class="flex gap-2 w-full sm:w-auto mt-4 sm:mt-0">
            <div class="relative w-full sm:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="qname" placeholder="Ne le (JJ/MM/AAAA)" required
                       value="<?= isset($_POST['qname']) ? htmlspecialchars($_POST['qname']) : '' ?>"
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-medium transition flex items-center gap-2 shadow-sm whitespace-nowrap">
                <i data-lucide="search" class="w-4 h-4"></i> Filtrer
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold tracking-wider">
                <tr>
                    <th class="px-6 py-4 border-b">Etudiant</th>
                    <th class="px-6 py-4 border-b text-center">Date Naissance</th>
                    <th class="px-6 py-4 border-b">Filiere</th>
                    <th class="px-6 py-4 border-b text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                <?php if(empty($students)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i data-lucide="users" class="w-12 h-12 mb-3 stroke-1"></i>
                                <p class="text-lg font-medium text-gray-500">Aucun resultat</p>
                                <p class="text-sm">Veuillez entrer une date de naissance valide (JJ/MM/AAAA).</p>
                            </div>
                        </td>
                    </tr>
                <?php else: foreach($students as $s): ?>
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm">
                                    <?= substr($s->getFirstname(), 0, 1) . substr($s->getLastname(), 0, 1) ?>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900"><?= $s->getFirstname() ?> <?= $s->getLastname() ?></div>
                                    <div class="text-xs text-gray-500">ID: #<?= $s->getID() ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                <i data-lucide="calendar-days" class="w-3 h-3 mr-1.5"></i>
                                <?= date('d/m/Y', strtotime($s->getDateOfBirth())) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php
                                $fQuery = $pdo->prepare("SELECT name FROM fields WHERE id = ?");
                                $fQuery->execute([(int)$s->getField()]);
                                echo $fQuery->fetchColumn() ?: '<span class="text-gray-400 italic">Non defini</span>';
                            ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button onclick="toggleModal('add-<?= $s->getID() ?>')" class="inline-flex items-center px-3 py-2 bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 hover:border-blue-200 rounded-lg transition text-sm font-medium shadow-sm" title="Ajouter un bulletin">
                                    <i data-lucide="upload" class="w-4 h-4 mr-2"></i> Ajouter
                                </button>
                                <button onclick="toggleModal('del-<?= $s->getID() ?>')" class="inline-flex items-center px-3 py-2 bg-white border border-gray-200 text-red-600 hover:bg-red-50 hover:border-red-200 rounded-lg transition text-sm font-medium shadow-sm" title="Supprimer un bulletin">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach($students as $s): ?>
    
    <div id="add-<?= $s->getID() ?>" class="modal opacity-0 pointer-events-none fixed inset-0 z-50 flex items-center justify-center">
        <div class="modal-overlay absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('add-<?= $s->getID() ?>')"></div>
        
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-xl shadow-2xl z-50 overflow-hidden transform transition-all scale-100">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Uploader un Bulletin</h3>
                <button onclick="toggleModal('add-<?= $s->getID() ?>')" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                <div class="mb-4">
                    <p class="text-sm text-gray-500">Etudiant concerne : <span class="font-semibold text-gray-900"><?= $s->getFirstname() ?> <?= $s->getLastname() ?></span></p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fichier PDF</label>
                        <input type="file" name="bulletin" required accept=".pdf" 
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer border border-gray-300 rounded-lg">
                        <p class="mt-1 text-xs text-gray-400">Max 2Mo, format PDF uniquement.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Semestre</label>
                        <div class="relative">
                            <select name="semestre" class="block w-full rounded-lg border-gray-300 bg-gray-50 p-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 border appearance-none">
                                <?php for($i=1; $i<=6; $i++): ?>
                                    <option value="<?=$i?>-<?=$s->getID()?>">Semestre <?=$i?></option>
                                <?php endfor; ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('add-<?= $s->getID() ?>')" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition shadow-sm">Annuler</button>
                    <button type="submit" name="ajouter" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition shadow-sm flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="del-<?= $s->getID() ?>" class="modal opacity-0 pointer-events-none fixed inset-0 z-50 flex items-center justify-center">
        <div class="modal-overlay absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('del-<?= $s->getID() ?>')"></div>
        
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-xl shadow-2xl z-50 overflow-hidden">
            <div class="bg-red-50 px-6 py-4 border-b border-red-100 flex items-center gap-3">
                <div class="p-2 bg-red-100 rounded-full text-red-600">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <h3 class="text-lg font-bold text-red-800">Supprimer un Bulletin</h3>
            </div>
            
            <form action="" method="POST" class="p-6">
                <p class="text-gray-600 mb-6 text-sm">
                    Selectionnez le bulletin que vous souhaitez supprimer pour <b><?= $s->getFirstname() ?></b>.<br>
                    <span class="text-red-500 text-xs mt-1 block">Cette action est irreversible. Le fichier sera efface du serveur.</span>
                </p>
                
                <div class="mb-6 relative">
                    <select name="semestre" class="block w-full rounded-lg border-gray-300 p-2.5 text-sm focus:border-red-500 focus:ring-red-500 border appearance-none">
                        <?php for($i=1; $i<=6; $i++): ?>
                            <option value="<?=$i?>-<?=$s->getID()?>">Semestre <?=$i?></option>
                        <?php endfor; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('del-<?= $s->getID() ?>')" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition shadow-sm">Fermer</button>
                    <button type="submit" name="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition shadow-sm flex items-center gap-2">
                        <i data-lucide="trash" class="w-4 h-4"></i> Confirmer suppression
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<script>
    lucide.createIcons();

    function toggleModal(id) {
        const modal = document.getElementById(id);
        if(modal) {
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
        }
    }
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';
